<?php

namespace App\Http\Controllers;

use App\Models\Masjid;
use App\Models\Ustadz;
use App\Models\Jadwal;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class MasjidController extends Controller
{
    /**
     * Show masjid dashboard
     */
    public function dashboard()
    {
        $masjid = Auth::user()->masjid;

        // Auto-update konfirmasi pending yang sudah lewat menjadi ditolak
        Jadwal::autoUpdatePendingKonfirmasi();

        // Jika masjid belum ada (profil belum dibuat), set default values
        if (!$masjid) {
            $jadwalsMendatang = collect();
            $jadwalsSudahLewat = collect();
            $allMasjids = Masjid::whereHas('user', function($query) {
                    $query->where('is_verified', true);
                })
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->with('user')
                ->get();

            return view('masjid.dashboard', compact('masjid', 'jadwalsMendatang', 'jadwalsSudahLewat', 'allMasjids'));
        }

        // Ambil semua jadwal dengan status terjadwal
        $allJadwals = Jadwal::where('masjid_id', $masjid->id)
            ->where('status', 'terjadwal')
            ->with(['ustadz', 'kategori'])
            ->get();

        $now = Carbon::now();

        // Pisahkan jadwal mendatang dan sudah lewat berdasarkan tanggal + waktu
        $jadwalsMendatang = collect();
        $jadwalsSudahLewat = collect();

        foreach ($allJadwals as $jadwal) {
            // Ekstrak waktu
            $timeString = '';
            if ($jadwal->waktu instanceof \Carbon\Carbon) {
                $timeString = $jadwal->waktu->format('H:i:s');
            } elseif (is_string($jadwal->waktu)) {
                $timeString = $jadwal->waktu;
            } else {
                $timeString = date('H:i:s', strtotime($jadwal->waktu));
            }

            // Gabungkan tanggal dengan waktu untuk perbandingan yang akurat
            $jadwalDateTime = $jadwal->tanggal->copy()->setTimeFromTimeString($timeString);

            // Perbandingan: jika jadwalDateTime > sekarang, berarti masih mendatang
            if ($jadwalDateTime->gt($now)) {
                $jadwalsMendatang->push($jadwal);
            } else {
                // Jika jadwalDateTime <= sekarang, berarti sudah lewat
                $jadwalsSudahLewat->push($jadwal);
            }
        }

        // Sort jadwal mendatang dari terdekat ke terjauh, ambil 2 terdekat
        $jadwalsMendatang = $jadwalsMendatang->sortBy(function($jadwal) {
            $timeString = '';
            if ($jadwal->waktu instanceof \Carbon\Carbon) {
                $timeString = $jadwal->waktu->format('H:i:s');
            } elseif (is_string($jadwal->waktu)) {
                $timeString = $jadwal->waktu;
            } else {
                $timeString = date('H:i:s', strtotime($jadwal->waktu));
            }
            return $jadwal->tanggal->copy()->setTimeFromTimeString($timeString)->timestamp;
        })->take(2)->values();

        // Sort jadwal sudah lewat dari terbaru ke terlama, ambil 5 terbaru
        $jadwalsSudahLewat = $jadwalsSudahLewat->sortByDesc(function($jadwal) {
            $timeString = '';
            if ($jadwal->waktu instanceof \Carbon\Carbon) {
                $timeString = $jadwal->waktu->format('H:i:s');
            } elseif (is_string($jadwal->waktu)) {
                $timeString = $jadwal->waktu;
            } else {
                $timeString = date('H:i:s', strtotime($jadwal->waktu));
            }
            return $jadwal->tanggal->copy()->setTimeFromTimeString($timeString)->timestamp;
        })->take(5)->values();

        // Ambil semua masjid yang verified dan punya koordinat untuk ditampilkan di maps
        $allMasjids = Masjid::whereHas('user', function($query) {
                $query->where('is_verified', true);
            })
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with('user')
            ->get();

        return view('masjid.dashboard', compact('masjid', 'jadwalsMendatang', 'jadwalsSudahLewat', 'allMasjids'));
    }

    /**
     * Show list of ustadzs
     */
    public function ustadzs(Request $request)
    {
        $query = Ustadz::whereHas('user', function($query) {
                $query->where('is_verified', true);
            })
            ->with('user');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('spesialisasi_materi', 'like', "%{$search}%")
                  ->orWhere('pendidikan', 'like', "%{$search}%")
                  ->orWhere('bio', 'like', "%{$search}%");
            });
        }

        $ustadzs = $query->latest()->paginate(12)->withQueryString();

        return view('masjid.ustadzs', compact('ustadzs'));
    }

    /**
     * Show ustadz profile
     */
    public function showUstadz($id)
    {
        $ustadz = Ustadz::with('user')->findOrFail($id);

        if (!$ustadz->user->is_verified) {
            abort(404);
        }

        $galleries = \App\Models\Gallery::where('ustadz_id', $id)
            ->latest()
            ->limit(6)
            ->get();

        return view('masjid.ustadz-detail', compact('ustadz', 'galleries'));
    }

    /**
     * Show profile form
     */
    public function showProfile()
    {
        $masjid = Auth::user()->masjid;
        return view('masjid.profile', compact('masjid'));
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $masjid = Auth::user()->masjid;

        $validated = $request->validate([
            'nama_masjid' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'kota' => ['required', 'string', 'max:255'],
            'provinsi' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        if ($request->hasFile('foto')) {
            if ($masjid && $masjid->foto) {
                Storage::disk('public')->delete($masjid->foto);
            }
            $validated['foto'] = $request->file('foto')->store('masjids', 'public');
        }

        if ($masjid) {
            $masjid->update($validated);
        } else {
            $validated['user_id'] = Auth::id();
            Masjid::create($validated);
        }

        return redirect()->route('masjid.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Show public schedule
     */
    public function publicSchedule(Request $request)
    {
        $masjid = Auth::user()->masjid;

        if (!$masjid) {
            return redirect()->route('masjid.dashboard');
        }

        // Auto-update konfirmasi pending yang sudah lewat menjadi ditolak
        Jadwal::autoUpdatePendingKonfirmasi();

        // Ambil semua jadwal (termasuk yang sudah lewat dan akan datang)
        $query = Jadwal::where('masjid_id', $masjid->id)
            ->where('status', 'terjadwal')
            ->with(['ustadz', 'kategori']);

        // Filter by search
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

        // Filter by ustadz
        if ($request->filled('ustadz_id')) {
            $query->where('ustadz_id', $request->ustadz_id);
        }

        // Filter by tanggal dari
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        // Filter by tanggal sampai
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        // Ambil semua jadwal (tidak filter berdasarkan tanggal sekarang)
        $jadwals = $query->orderBy('tanggal', 'desc')
            ->orderBy('waktu', 'desc')
            ->get();

        // Ambil daftar ustadz untuk dropdown filter
        $ustadzs = Jadwal::where('masjid_id', $masjid->id)
            ->where('status', 'terjadwal')
            ->with('ustadz')
            ->get()
            ->pluck('ustadz')
            ->unique('id')
            ->values();

        return view('masjid.public-schedule', compact('masjid', 'jadwals', 'ustadzs'));
    }
}
