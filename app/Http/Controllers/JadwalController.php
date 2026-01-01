<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Ustadz;
use App\Models\Kategori;
use App\Models\Ketersediaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $masjid = Auth::user()->masjid;
        
        if (!$masjid) {
            return redirect()->route('masjid.profile')
                ->with('warning', 'Silakan lengkapi profil masjid terlebih dahulu.');
        }

        $query = Jadwal::where('masjid_id', $masjid->id)
            ->with(['ustadz', 'kategori']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('ustadz', function($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%");
                })
                ->orWhereHas('kategori', function($q) use ($search) {
                    $q->where('nama_kategori', 'like', "%{$search}%");
                })
                ->orWhere('catatan', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by konfirmasi ustadz
        if ($request->filled('konfirmasi')) {
            $query->where('konfirmasi_ustadz', $request->konfirmasi);
        }

        // Filter by tanggal
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $jadwals = $query->latest('tanggal')->paginate(15)->withQueryString();

        return view('masjid.jadwals.index', compact('jadwals'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Jadwal $jadwal)
    {
        // Check ownership
        if ($jadwal->masjid_id !== Auth::user()->masjid->id) {
            abort(403);
        }

        $jadwal->load(['masjid', 'ustadz', 'kategori']);

        return view('masjid.jadwals.show', compact('jadwal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $masjid = Auth::user()->masjid;
        
        if (!$masjid) {
            return redirect()->route('masjid.profile')
                ->with('warning', 'Silakan lengkapi profil masjid terlebih dahulu.');
        }

        $ustadzs = Ustadz::whereHas('user', function($query) {
                $query->where('is_verified', true);
            })
            ->with('user')
            ->get();

        $kategoris = Kategori::all();

        return view('masjid.jadwals.create', compact('ustadzs', 'kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\App\Http\Requests\StoreJadwalRequest $request)
    {
        $masjid = Auth::user()->masjid;
        $validated = $request->validated();

        // Validasi tambahan untuk tanggal
        $tanggalInput = Carbon::parse($validated['tanggal'])->startOfDay();
        $tanggalHariIni = Carbon::today()->startOfDay();
        
        if ($tanggalInput->lt($tanggalHariIni)) {
            return back()->withErrors(['tanggal' => 'Tanggal tidak boleh di masa lalu.'])->withInput();
        }

        // Check if ustadz is available
        $ketersediaan = Ketersediaan::where('ustadz_id', $validated['ustadz_id'])
            ->where('tanggal', $validated['tanggal'])
            ->first();

        if ($ketersediaan && $ketersediaan->status === 'tidak_tersedia') {
            return back()->withErrors(['tanggal' => 'Ustadz tidak tersedia pada tanggal tersebut.'])
                ->withInput();
        }

        // Check if ustadz already has schedule on that date and time
        $existingJadwal = Jadwal::where('ustadz_id', $validated['ustadz_id'])
            ->where('tanggal', $validated['tanggal'])
            ->where('waktu', $validated['waktu'])
            ->where('status', 'terjadwal')
            ->where('konfirmasi_ustadz', '!=', 'ditolak')
            ->first();

        $validated['masjid_id'] = $masjid->id;
        $validated['status'] = 'terjadwal';
        $validated['konfirmasi_ustadz'] = 'pending';

        $jadwal = Jadwal::create($validated);

        // Clear cache untuk public schedule
        Cache::forget('public_schedule_' . Carbon::today()->format('Y-m-d'));

        // Set warning message if there's a conflict
        if ($existingJadwal) {
            return redirect()->route('masjid.jadwals.index')
                ->with('warning', 'Jadwal berhasil ditambahkan. Catatan: Ustadz sudah memiliki jadwal di tanggal dan waktu yang sama. Menunggu konfirmasi ustadz.')
                ->with('info', 'Jadwal telah dikirim ke ustadz untuk konfirmasi.');
        }

        return redirect()->route('masjid.jadwals.index')
            ->with('success', 'Jadwal berhasil ditambahkan. Menunggu konfirmasi ustadz.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jadwal $jadwal)
    {
        // Check ownership
        if ($jadwal->masjid_id !== Auth::user()->masjid->id) {
            abort(403);
        }

        $ustadzs = Ustadz::whereHas('user', function($query) {
                $query->where('is_verified', true);
            })
            ->with('user')
            ->get();

        $kategoris = Kategori::all();

        return view('masjid.jadwals.edit', compact('jadwal', 'ustadzs', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jadwal $jadwal)
    {
        // Check ownership
        if ($jadwal->masjid_id !== Auth::user()->masjid->id) {
            abort(403);
        }

        $validated = $request->validate([
            'ustadz_id' => ['required', 'exists:ustadzs,id'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:terjadwal,selesai,dibatalkan'],
        ]);

        // Validasi tanggal untuk update (hanya jika status terjadwal)
        if ($validated['status'] == 'terjadwal') {
            $tanggalInput = Carbon::parse($validated['tanggal'])->startOfDay();
            $tanggalHariIni = Carbon::today()->startOfDay();
            
            if ($tanggalInput->lt($tanggalHariIni)) {
                return back()->withErrors(['tanggal' => 'Tanggal jadwal terjadwal tidak boleh di masa lalu.'])->withInput();
            }
        }

        // Check availability if ustadz or date changed
        if ($jadwal->ustadz_id != $validated['ustadz_id'] || $jadwal->tanggal != $validated['tanggal'] || $jadwal->waktu != $validated['waktu']) {
            $ketersediaan = Ketersediaan::where('ustadz_id', $validated['ustadz_id'])
                ->where('tanggal', $validated['tanggal'])
                ->first();

            if ($ketersediaan && $ketersediaan->status === 'tidak_tersedia') {
                return back()->withErrors(['tanggal' => 'Ustadz tidak tersedia pada tanggal tersebut.'])
                    ->withInput();
            }

            // Check if ustadz already has schedule on that date and time
            $existingJadwal = Jadwal::where('ustadz_id', $validated['ustadz_id'])
                ->where('tanggal', $validated['tanggal'])
                ->where('waktu', $validated['waktu'])
                ->where('id', '!=', $jadwal->id)
                ->where('status', 'terjadwal')
                ->where('konfirmasi_ustadz', '!=', 'ditolak')
                ->first();

            // Reset konfirmasi to pending if schedule changed
            $validated['konfirmasi_ustadz'] = 'pending';

            $jadwal->update($validated);

            if ($existingJadwal) {
                return redirect()->route('masjid.jadwals.index')
                    ->with('warning', 'Jadwal berhasil diperbarui. Catatan: Ustadz sudah memiliki jadwal di tanggal dan waktu yang sama. Menunggu konfirmasi ustadz.')
                    ->with('info', 'Jadwal telah dikirim ke ustadz untuk konfirmasi.');
            }

            return redirect()->route('masjid.jadwals.index')
                ->with('success', 'Jadwal berhasil diperbarui. Menunggu konfirmasi ustadz.');
        }

        $jadwal->update($validated);

        // Clear cache untuk public schedule
        Cache::forget('public_schedule_' . Carbon::today()->format('Y-m-d'));

        return redirect()->route('masjid.jadwals.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Check ustadz availability for a specific date (AJAX)
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'ustadz_id' => ['required', 'exists:ustadzs,id'],
            'tanggal' => ['required', 'date'],
        ]);

        $ketersediaan = Ketersediaan::where('ustadz_id', $request->ustadz_id)
            ->whereDate('tanggal', $request->tanggal)
            ->first();

        if ($ketersediaan) {
            return response()->json([
                'available' => $ketersediaan->status === 'tersedia',
                'status' => $ketersediaan->status,
                'message' => $ketersediaan->status === 'tersedia' 
                    ? 'Ustadz tersedia pada tanggal ini.' 
                    : 'Ustadz tidak tersedia pada tanggal ini.'
            ]);
        }

        // Jika tidak ada di ketersediaan, berarti tidak tersedia
        return response()->json([
            'available' => false,
            'status' => null,
            'message' => 'Tanggal ini tidak ada di jadwal tersedia ustadz.'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jadwal $jadwal)
    {
        // Check ownership
        if ($jadwal->masjid_id !== Auth::user()->masjid->id) {
            abort(403);
        }

        $jadwal->delete();

        // Clear cache untuk public schedule
        Cache::forget('public_schedule_' . Carbon::today()->format('Y-m-d'));

        return redirect()->route('masjid.jadwals.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}
