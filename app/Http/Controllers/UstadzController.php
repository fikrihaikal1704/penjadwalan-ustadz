<?php

namespace App\Http\Controllers;

use App\Models\Ustadz;
use App\Models\Jadwal;
use App\Models\Ketersediaan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UstadzController extends Controller
{
    /**
     * Display a listing of all ustadzs (admin only)
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $ustadzs = Ustadz::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where('nama_lengkap', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.ustadzs.index', compact('ustadzs', 'search'));
    }

    /**
     * Show the form for creating a new ustadz (admin only)
     */
    public function create()
    {
        return view('admin.ustadzs.create');
    }

    /**
     * Store a newly created ustadz (admin only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'pendidikan' => ['nullable', 'string', 'max:500'],
            'spesialisasi_materi' => ['nullable', 'string', 'max:500'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $ustadzData = $validated;
            unset($ustadzData['email'], $ustadzData['password'], $ustadzData['password_confirmation']);

            if ($request->hasFile('foto')) {
                $ustadzData['foto'] = $request->file('foto')->store('ustadzs', 'public');
            }

            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'ustadz',
                'is_verified' => true,
            ]);

            $ustadzData['user_id'] = $user->id;
            Ustadz::create($ustadzData);
        });

        return redirect()->route('admin.ustadzs.index')
            ->with('success', 'Ustadz berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified ustadz (admin only)
     */
    public function edit(Ustadz $ustadz)
    {
        return view('admin.ustadzs.edit', compact('ustadz'));
    }

    /**
     * Update the specified ustadz (admin only)
     */
    public function update(Request $request, Ustadz $ustadz)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'pendidikan' => ['nullable', 'string', 'max:500'],
            'spesialisasi_materi' => ['nullable', 'string', 'max:500'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . optional($ustadz->user)->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated, $request, $ustadz) {
            $ustadzData = $validated;
            unset($ustadzData['email'], $ustadzData['password'], $ustadzData['password_confirmation']);

            if ($request->hasFile('foto')) {
                if ($ustadz->foto) {
                    Storage::disk('public')->delete($ustadz->foto);
                }
                $ustadzData['foto'] = $request->file('foto')->store('ustadzs', 'public');
            }

            $ustadz->update($ustadzData);

            $user = $ustadz->user;

            if (!$user) {
                $user = User::create([
                    'name' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password'] ?? Str::random(12)),
                    'role' => 'ustadz',
                    'is_verified' => true,
                ]);
                $ustadz->update(['user_id' => $user->id]);
            } else {
                $userData = [
                    'name' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                    'role' => 'ustadz',
                    'is_verified' => true,
                ];

                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }

                $user->update($userData);
            }
        });

        return redirect()->route('admin.ustadzs.index')
            ->with('success', 'Ustadz berhasil diperbarui.');
    }

    /**
     * Delete the specified ustadz (admin only)
     */
    public function destroy(Ustadz $ustadz)
    {
        if ($ustadz->foto) {
            Storage::disk('public')->delete($ustadz->foto);
        }

        // Hapus user terkait
        if ($ustadz->user) {
            $ustadz->user->forceDelete();
        }

        $ustadz->delete();

        return back()->with('success', 'Ustadz berhasil dihapus.');
    }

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
