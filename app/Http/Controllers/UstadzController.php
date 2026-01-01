<?php

namespace App\Http\Controllers;

use App\Models\Ustadz;
use App\Models\Jadwal;
use App\Models\Ketersediaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class UstadzController extends Controller
{
    /**
     * Show ustadz dashboard
     */
    public function dashboard()
    {
        $ustadz = Auth::user()->ustadz;

        // Auto-update konfirmasi pending yang sudah lewat menjadi ditolak
        Jadwal::autoUpdatePendingKonfirmasi();

        // Jika ustadz belum ada (profil belum dibuat), set default values
        if (!$ustadz) {
            $jadwals = collect();
            $upcomingJadwals = collect();
            return view('ustadz.dashboard', compact('ustadz', 'jadwals', 'upcomingJadwals'));
        }

        $jadwals = Jadwal::where('ustadz_id', $ustadz->id)
            ->with(['masjid', 'kategori'])
            ->latest('tanggal')
            ->paginate(10);

        // Tampilkan hanya 2 jadwal terbaru yang akan datang
        $upcomingJadwals = Jadwal::where('ustadz_id', $ustadz->id)
            ->where('status', 'terjadwal')
            ->whereDate('tanggal', '>=', now())
            ->with(['masjid', 'kategori'])
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->limit(2)
            ->get();

        return view('ustadz.dashboard', compact('ustadz', 'jadwals', 'upcomingJadwals'));
    }

    /**
     * Show profile form
     */
    public function showProfile()
    {
        $ustadz = Auth::user()->ustadz;
        return view('ustadz.profile', compact('ustadz'));
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $ustadz = Auth::user()->ustadz;

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'pendidikan' => ['nullable', 'string'],
            'spesialisasi_materi' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($ustadz && $ustadz->foto) {
                Storage::disk('public')->delete($ustadz->foto);
            }
            $validated['foto'] = $request->file('foto')->store('ustadzs', 'public');
        }

        if ($ustadz) {
            $ustadz->update($validated);
        } else {
            $validated['user_id'] = Auth::id();
            Ustadz::create($validated);
        }

        return redirect()->route('ustadz.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Show assigned schedules
     */
    public function jadwals(Request $request)
    {
        $ustadz = Auth::user()->ustadz;

        if (!$ustadz) {
            return redirect()->route('ustadz.profile');
        }

        // Auto-update konfirmasi pending yang sudah lewat menjadi ditolak
        Jadwal::autoUpdatePendingKonfirmasi();

        $query = Jadwal::where('ustadz_id', $ustadz->id)
            ->with(['masjid', 'kategori']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('masjid', function($q) use ($search) {
                    $q->where('nama_masjid', 'like', "%{$search}%");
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

        // Filter by konfirmasi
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

        $pending = Jadwal::where('ustadz_id', $ustadz->id)
            ->where('konfirmasi_ustadz', 'pending')
            ->with(['masjid', 'kategori'])
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->get();

        return view('ustadz.jadwals', compact('jadwals', 'pending'));
    }

    /**
     * Show detail jadwal
     */
    public function showJadwal($id)
    {
        $ustadz = Auth::user()->ustadz;

        if (!$ustadz) {
            return redirect()->route('ustadz.profile');
        }

        $jadwal = Jadwal::where('ustadz_id', $ustadz->id)
            ->with(['masjid', 'kategori'])
            ->findOrFail($id);

        return view('ustadz.jadwals.show', compact('jadwal'));
    }

    /**
     * Show availability management
     */
    public function ketersediaan()
    {
        $ustadz = Auth::user()->ustadz;

        if (!$ustadz) {
            return redirect()->route('ustadz.profile');
        }

        $ketersediaans = Ketersediaan::where('ustadz_id', $ustadz->id)
            ->whereDate('tanggal', '>=', Carbon::today())
            ->orderBy('tanggal')
            ->paginate(15);

        // Get statistics
        $allKetersediaans = Ketersediaan::where('ustadz_id', $ustadz->id)
            ->whereDate('tanggal', '>=', Carbon::today())
            ->get();

        $stats = [
            'tersedia' => $allKetersediaans->where('status', 'tersedia')->count(),
            'tidak_tersedia' => $allKetersediaans->where('status', 'tidak_tersedia')->count(),
            'total' => $allKetersediaans->count(),
        ];

        return view('ustadz.ketersediaan', compact('ketersediaans', 'stats'));
    }

    /**
     * Store availability
     */
    public function storeKetersediaan(Request $request)
    {
        $ustadz = Auth::user()->ustadz;

        if (!$ustadz) {
            return redirect()->route('ustadz.profile')
                ->with('warning', 'Silakan lengkapi profil ustadz terlebih dahulu.');
        }

        try {
            $validated = $request->validate([
                'tanggal' => ['required', 'date'],
                'status' => ['required', 'in:tersedia,tidak_tersedia'],
                'keterangan' => ['nullable', 'string', 'max:255'],
            ]);

            // Manual validation untuk tanggal tidak boleh di masa lalu
            $tanggalInput = Carbon::parse($validated['tanggal'])->startOfDay();
            $tanggalHariIni = Carbon::today()->startOfDay();

            if ($tanggalInput->lt($tanggalHariIni)) {
                return back()->withInput()->withErrors(['tanggal' => 'Tanggal tidak boleh di masa lalu.']);
            }

            // Check if already exists
            $existing = Ketersediaan::where('ustadz_id', $ustadz->id)
                ->where('tanggal', $validated['tanggal'])
                ->first();

            if ($existing) {
                $existing->update($validated);
                $message = 'Ketersediaan berhasil diperbarui.';
            } else {
                $validated['ustadz_id'] = $ustadz->id;
                Ketersediaan::create($validated);
                $message = 'Ketersediaan berhasil ditambahkan.';
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Update availability
     */
    public function updateKetersediaan(Request $request, $id)
    {
        $ketersediaan = Ketersediaan::findOrFail($id);

        if ($ketersediaan->ustadz_id !== Auth::user()->ustadz->id) {
            abort(403);
        }

        try {
            $validated = $request->validate([
                'tanggal' => ['required', 'date'],
                'status' => ['required', 'in:tersedia,tidak_tersedia'],
                'keterangan' => ['nullable', 'string', 'max:255'],
            ]);

            // Manual validation untuk tanggal tidak boleh di masa lalu
            $tanggalInput = Carbon::parse($validated['tanggal'])->startOfDay();
            $tanggalHariIni = Carbon::today()->startOfDay();

            if ($tanggalInput->lt($tanggalHariIni)) {
                return back()->withInput()->withErrors(['tanggal' => 'Tanggal tidak boleh di masa lalu.']);
            }

            // Check if tanggal sudah digunakan oleh ketersediaan lain (kecuali yang sedang diupdate)
            $existing = Ketersediaan::where('ustadz_id', $ketersediaan->ustadz_id)
                ->where('tanggal', $validated['tanggal'])
                ->where('id', '!=', $id)
                ->first();

            if ($existing) {
                return back()->withInput()->withErrors(['tanggal' => 'Ketersediaan pada tanggal ini sudah ada.']);
            }

            $ketersediaan->update($validated);

            return back()->with('success', 'Ketersediaan berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete availability
     */
    public function deleteKetersediaan($id)
    {
        $ketersediaan = Ketersediaan::findOrFail($id);

        if ($ketersediaan->ustadz_id !== Auth::user()->ustadz->id) {
            abort(403);
        }

        $ketersediaan->delete();

        return back()->with('success', 'Ketersediaan berhasil dihapus.');
    }

    /**
     * Ustadz konfirmasi jadwal
     */
    public function confirmJadwal(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        if ($jadwal->ustadz_id !== Auth::user()->ustadz->id) {
            abort(403);
        }

        $validated = $request->validate([
            'konfirmasi' => ['required', 'in:diterima,ditolak'],
        ]);

        $jadwal->konfirmasi_ustadz = $validated['konfirmasi'];
        $jadwal->save();

        return back()->with('success', 'Konfirmasi jadwal berhasil diperbarui.');
    }

    /**
     * Show masjid detail for ustadz
     */
    public function showMasjidDetail($id)
    {
        $masjid = \App\Models\Masjid::with('user')->findOrFail($id);

        // Check if masjid is verified
        if (!$masjid->user->is_verified) {
            abort(404);
        }

        // Ambil semua masjid yang verified dan punya koordinat untuk ditampilkan di maps
        $allMasjids = \App\Models\Masjid::whereHas('user', function($query) {
                $query->where('is_verified', true);
            })
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with('user')
            ->get();

        return view('ustadz.masjid-detail', compact('masjid', 'allMasjids'));
    }
}
