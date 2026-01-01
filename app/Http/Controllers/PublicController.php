<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Masjid;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class PublicController extends Controller
{
    /**
     * Show public schedule page
     */
    public function index()
    {
        // Auto-update konfirmasi pending yang sudah lewat menjadi ditolak
        Jadwal::autoUpdatePendingKonfirmasi();

        // Jadwal masjid (agenda masjid)
        // Hanya tampilkan jadwal yang belum lewat (mempertimbangkan tanggal + waktu)
        $now = Carbon::now();
        $today = Carbon::today();

        // Ambil semua jadwal dengan status terjadwal, kemudian filter berdasarkan tanggal + waktu
        $allJadwalsMasjid = Jadwal::where('status', 'terjadwal')
            ->where('konfirmasi_ustadz', '!=', 'ditolak')
            ->where(function($query) use ($today) {
                // Tanggal lebih besar dari hari ini, atau tanggal sama dengan hari ini
                $query->whereDate('tanggal', '>', $today)
                      ->orWhereDate('tanggal', '=', $today);
            })
            ->with(['masjid', 'ustadz', 'kategori'])
            ->get();

        // Filter jadwal yang benar-benar belum lewat (mempertimbangkan waktu)
        $jadwalsMasjidFiltered = $allJadwalsMasjid->filter(function($jadwal) use ($now) {
            // Ekstrak waktu
            $timeString = '';
            if ($jadwal->waktu instanceof \Carbon\Carbon) {
                $timeString = $jadwal->waktu->format('H:i:s');
            } elseif (is_string($jadwal->waktu)) {
                $timeString = $jadwal->waktu;
            } else {
                $timeString = date('H:i:s', strtotime($jadwal->waktu));
            }

            // Gabungkan tanggal dengan waktu
            $jadwalDateTime = $jadwal->tanggal->copy()->setTimeFromTimeString($timeString);

            // Hanya ambil jadwal yang masih mendatang
            return $jadwalDateTime->gt($now);
        });

        // Sort semua jadwal (tidak paginate, akan di-scroll di frontend)
        $jadwalsMasjid = $jadwalsMasjidFiltered->sortBy(function($jadwal) {
            $timeString = '';
            if ($jadwal->waktu instanceof \Carbon\Carbon) {
                $timeString = $jadwal->waktu->format('H:i:s');
            } elseif (is_string($jadwal->waktu)) {
                $timeString = $jadwal->waktu;
            } else {
                $timeString = date('H:i:s', strtotime($jadwal->waktu));
            }
            return $jadwal->tanggal->copy()->setTimeFromTimeString($timeString)->timestamp;
        })->values();

        // Ketersediaan ustadz (agenda ustadz yang tersedia)
        // Ambil ustadz yang memiliki ketersediaan dengan status tersedia
        // Hanya tampilkan tanggal hari ini dan ke depan (tidak termasuk tanggal yang sudah lewat)
        $ketersediaans = \App\Models\Ketersediaan::where('status', 'tersedia')
            ->whereDate('tanggal', '>=', Carbon::today())
            ->with(['ustadz.user'])
            ->whereHas('ustadz.user', function($query) {
                $query->where('is_verified', true);
            })
            ->orderBy('tanggal')
            ->get();

        // Kelompokkan ketersediaan per ustadz
        // Filter tanggal yang sudah lewat (hanya ambil tanggal >= hari ini)
        $today = Carbon::today();
        $ustadzsWithAvailability = [];
        foreach ($ketersediaans as $ketersediaan) {
            // Pastikan tanggal tidak lewat
            $tanggalKetersediaan = Carbon::parse($ketersediaan->tanggal)->startOfDay();
            if ($tanggalKetersediaan->lt($today)) {
                continue; // Skip tanggal yang sudah lewat
            }

            $ustadzId = $ketersediaan->ustadz_id;
            if (!isset($ustadzsWithAvailability[$ustadzId])) {
                $ustadzsWithAvailability[$ustadzId] = [
                    'ustadz' => $ketersediaan->ustadz,
                    'tanggal' => []
                ];
            }
            $ustadzsWithAvailability[$ustadzId]['tanggal'][] = $ketersediaan->tanggal;
        }

        // Sort tanggal untuk setiap ustadz dan filter ustadz yang masih punya tanggal valid
        foreach ($ustadzsWithAvailability as $key => &$item) {
            // Filter tanggal yang sudah lewat
            $item['tanggal'] = array_filter($item['tanggal'], function($tanggal) use ($today) {
                $tanggalObj = Carbon::parse($tanggal)->startOfDay();
                return $tanggalObj->gte($today);
            });

            // Jika tidak ada tanggal valid, hapus ustadz dari list
            if (empty($item['tanggal'])) {
                unset($ustadzsWithAvailability[$key]);
                continue;
            }

            // Sort tanggal
            usort($item['tanggal'], function($a, $b) {
                $dateA = is_string($a) ? strtotime($a) : $a->timestamp;
                $dateB = is_string($b) ? strtotime($b) : $b->timestamp;
                return $dateA - $dateB;
            });
        }

        // Convert to collection, sort by ustadz name (tidak paginate, akan di-scroll di frontend)
        $ustadzsPaginated = collect($ustadzsWithAvailability)->values()->sortBy(function($item) {
            return $item['ustadz']->nama_lengkap;
        })->values();

        // Cache data untuk 30 menit (refresh setiap 30 menit untuk data real-time)
        $cacheKey = 'public_schedule_' . Carbon::today()->format('Y-m-d');
        $data = compact('jadwalsMasjid', 'ustadzsPaginated');
        Cache::put($cacheKey, $data, now()->addMinutes(30));

        return view('public.schedule', $data);
    }

    /**
     * Show schedule by masjid
     */
    public function masjidSchedule($id)
    {
        $masjid = Masjid::with('user')->findOrFail($id);

        if (!$masjid->user->is_verified) {
            abort(404);
        }

        // Auto-update konfirmasi pending yang sudah lewat menjadi ditolak
        Jadwal::autoUpdatePendingKonfirmasi();

        // Ambil semua jadwal dengan status terjadwal (tidak hanya yang akan datang)
        $allJadwals = Jadwal::where('masjid_id', $id)
            ->where('status', 'terjadwal')
            ->with(['ustadz', 'kategori'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('waktu', 'desc')
            ->get();

        $now = Carbon::now();

        // Pisahkan jadwal mendatang dan sudah lewat berdasarkan tanggal + waktu
        $jadwalsMendatang = collect();
        $jadwalsSudahLewat = collect();

        foreach ($allJadwals as $jadwal) {
            // Ambil nilai asli waktu dari database (sebelum casting)
            // Ini akan mengembalikan string time seperti "16:00:00"
            try {
                $rawWaktu = $jadwal->getRawOriginal('waktu');
            } catch (\Exception $e) {
                // Jika getRawOriginal tidak tersedia, gunakan alternatif
                $rawWaktu = $jadwal->getAttributes()['waktu'] ?? null;
            }

            // Jika masih null, ekstrak dari waktu yang sudah di-cast
            if ($rawWaktu === null || $rawWaktu === '') {
                if ($jadwal->waktu instanceof \Carbon\Carbon) {
                    $rawWaktu = $jadwal->waktu->format('H:i:s');
                } elseif (is_string($jadwal->waktu)) {
                    // Jika string, ekstrak bagian waktu saja
                    if (strpos($jadwal->waktu, ' ') !== false) {
                        $parts = explode(' ', $jadwal->waktu);
                        $rawWaktu = end($parts);
                    } else {
                        $rawWaktu = $jadwal->waktu;
                    }
                } else {
                    $rawWaktu = date('H:i:s', strtotime($jadwal->waktu));
                }
            }

            // Pastikan format waktu benar (H:i:s)
            // Jika format tidak lengkap (misalnya "16:00"), tambahkan detik
            $timeParts = explode(':', trim($rawWaktu));
            if (count($timeParts) == 2) {
                $rawWaktu = $rawWaktu . ':00';
            }

            // Pastikan format lengkap
            if (strlen($rawWaktu) < 8) {
                $rawWaktu = str_pad($rawWaktu, 8, ':00', STR_PAD_RIGHT);
            }

            // Gabungkan tanggal dengan waktu untuk perbandingan yang akurat
            // Gunakan copy() untuk menghindari modifikasi tanggal asli
            // Pastikan format: Y-m-d H:i:s
            $dateString = $jadwal->tanggal->format('Y-m-d');
            $timeString = trim($rawWaktu);

            // Pastikan format waktu lengkap
            $timeParts = explode(':', $timeString);
            if (count($timeParts) < 3) {
                $timeString = $timeString . ':00';
            }

            // Gabungkan tanggal dan waktu
            $jadwalDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $dateString . ' ' . $timeString, $now->timezone);

            // Pastikan timezone sama dengan $now
            if ($jadwalDateTime->timezoneName !== $now->timezoneName) {
                $jadwalDateTime->setTimezone($now->timezone);
            }

            // Cek apakah tanggal jadwal ada di ketersediaan ustadz
            $ketersediaan = \App\Models\Ketersediaan::where('ustadz_id', $jadwal->ustadz_id)
                ->whereDate('tanggal', $jadwal->tanggal)
                ->first();

            $jadwal->is_tanggal_tersedia = $ketersediaan && $ketersediaan->status === 'tersedia';

            // Perbandingan: jika jadwalDateTime > sekarang, berarti masih mendatang
            // Gunakan gt() untuk "greater than" (lebih besar dari)
            // PASTIKAN: hanya jadwal yang BENAR-BENAR belum lewat yang masuk ke mendatang
            // Gunakan timestamp untuk perbandingan yang lebih akurat
            $jadwalTimestamp = $jadwalDateTime->timestamp;
            $nowTimestamp = $now->timestamp;

            if ($jadwalTimestamp > $nowTimestamp) {
                $jadwalsMendatang->push($jadwal);
            } else {
                // Jika jadwalTimestamp <= nowTimestamp, berarti sudah lewat
                $jadwalsSudahLewat->push($jadwal);
            }
        }

        // Sort jadwal mendatang dari terdekat ke terjauh
        $jadwalsMendatang = $jadwalsMendatang->sortBy(function($jadwal) {
            // Ekstrak waktu dengan cara yang sama seperti di atas
            $timeString = '';

            if ($jadwal->waktu instanceof \Carbon\Carbon) {
                $timeString = $jadwal->waktu->format('H:i:s');
            } elseif (is_string($jadwal->waktu)) {
                $timeString = $jadwal->waktu;
            } else {
                $timeString = date('H:i:s', strtotime($jadwal->waktu));
            }

            return $jadwal->tanggal->copy()->setTimeFromTimeString($timeString)->timestamp;
        })->values();

        // Sort jadwal sudah lewat dari terbaru ke terlama (descending)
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
        })->values();

        $galleries = \App\Models\Gallery::where('masjid_id', $id)
            ->latest()
            ->paginate(12);

        // Ambil semua masjid yang verified dan punya koordinat untuk ditampilkan di maps
        $allMasjids = Masjid::whereHas('user', function($query) {
                $query->where('is_verified', true);
            })
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with('user')
            ->get();

        return view('public.masjid-schedule', compact('masjid', 'jadwalsMendatang', 'jadwalsSudahLewat', 'galleries', 'allMasjids'));
    }

    /**
     * Show availability and upcoming schedules for an ustadz
     */
    public function ustadzAvailability($id)
    {
        $ustadz = \App\Models\Ustadz::with('user')->findOrFail($id);

        if (!$ustadz->user->is_verified) {
            abort(404);
        }

        // Ambil semua ketersediaan untuk pagination
        $allAvailabilities = \App\Models\Ketersediaan::where('ustadz_id', $id)
            ->whereDate('tanggal', '>=', Carbon::today())
            ->orderBy('tanggal')
            ->get();

        // Tampilkan 5 pertama, sisanya untuk scroll
        $availabilities = $allAvailabilities->take(5);
        $availabilitiesTotal = $allAvailabilities->count();
        $hasMoreAvailabilities = $availabilitiesTotal > 5;

        // Ambil semua jadwal terjadwal untuk pagination
        $allScheduled = Jadwal::where('ustadz_id', $id)
            ->whereDate('tanggal', '>=', Carbon::today())
            ->where('status', 'terjadwal')
            ->with(['masjid'])
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->get();

        // Tampilkan 5 pertama, sisanya untuk scroll
        $scheduled = $allScheduled->take(5);
        $scheduledTotal = $allScheduled->count();
        $hasMoreScheduled = $scheduledTotal > 5;

        $galleries = \App\Models\Gallery::where('ustadz_id', $id)
            ->latest()
            ->paginate(12);

        return view('public.ustadz-availability', compact('ustadz', 'availabilities', 'availabilitiesTotal', 'hasMoreAvailabilities', 'scheduled', 'scheduledTotal', 'hasMoreScheduled', 'galleries', 'id'));
    }

    /**
     * Load more scheduled jadwals (AJAX)
     */
    public function loadMoreScheduled($id, Request $request)
    {
        $ustadz = \App\Models\Ustadz::with('user')->findOrFail($id);

        if (!$ustadz->user->is_verified) {
            return response()->json(['success' => false, 'message' => 'Ustadz not found'], 404);
        }

        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 5);
        $offset = ($page - 1) * $perPage;

        $scheduled = Jadwal::where('ustadz_id', $id)
            ->whereDate('tanggal', '>=', Carbon::today())
            ->where('status', 'terjadwal')
            ->with(['masjid'])
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->skip($offset)
            ->take($perPage)
            ->get();

        $formattedJadwals = $scheduled->map(function($jadwal) {
            $konfirmasiClass = $jadwal->konfirmasi_ustadz == 'diterima' ? 'text-green-700' :
                              ($jadwal->konfirmasi_ustadz == 'ditolak' ? 'text-red-700' : 'text-yellow-700');
            $konfirmasiText = ucfirst($jadwal->konfirmasi_ustadz ?? 'pending');

            return [
                'tanggal' => $jadwal->tanggal->format('d M Y'),
                'waktu' => date('H:i', strtotime($jadwal->waktu)),
                'masjid_nama' => $jadwal->masjid->nama_masjid,
                'konfirmasi_class' => $konfirmasiClass,
                'konfirmasi_text' => $konfirmasiText,
            ];
        });

        return response()->json([
            'success' => true,
            'jadwals' => $formattedJadwals,
        ]);
    }

    /**
     * Load more availabilities (AJAX)
     */
    public function loadMoreAvailabilities($id, Request $request)
    {
        $ustadz = \App\Models\Ustadz::with('user')->findOrFail($id);

        if (!$ustadz->user->is_verified) {
            return response()->json(['success' => false, 'message' => 'Ustadz not found'], 404);
        }

        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 5);
        $offset = ($page - 1) * $perPage;

        $availabilities = \App\Models\Ketersediaan::where('ustadz_id', $id)
            ->whereDate('tanggal', '>=', Carbon::today())
            ->orderBy('tanggal')
            ->skip($offset)
            ->take($perPage)
            ->get();

        $formattedAvailabilities = $availabilities->map(function($item) {
            return [
                'tanggal' => $item->tanggal->format('d M Y'),
                'status' => $item->status,
                'status_text' => ucfirst(str_replace('_', ' ', $item->status)),
                'status_class' => $item->status == 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800',
                'keterangan' => $item->keterangan ?? '',
            ];
        });

        return response()->json([
            'success' => true,
            'availabilities' => $formattedAvailabilities,
        ]);
    }

    /**
     * Show list of all masjids
     */
    public function masjidList()
    {
        $masjids = Masjid::with(['user'])->paginate(12);
        return view('public.masjid-list', compact('masjids'));
    }

    /**
     * Show detail of a specific masjid
     */
    public function showMasjid($id)
    {
        $masjid = Masjid::findOrFail($id);
        $jadwals = Jadwal::where('masjid_id', $id)
            ->where('status', 'terjadwal')
            ->where('konfirmasi_ustadz', '!=', 'ditolak')
            ->where('tanggal', '>=', Carbon::today())
            ->with(['ustadz', 'kategori'])
            ->orderBy('tanggal')
            ->get();

        return view('public.masjid-detail', compact('masjid', 'jadwals'));
    }

    /**
     * Show list of all ustadzs
     */
    public function ustadzList()
    {
        // Only show verified ustadz
        $ustadzs = Ustadz::with(['user'])
            ->whereHas('user', function($query) {
                $query->where('is_verified', true);
            })
            ->paginate(12);
        return view('public.ustadz-list', compact('ustadzs'));
    }

    /**
     * Show detail of a specific ustadz
     */
    public function showUstadz($id)
    {
        $ustadz = Ustadz::findOrFail($id);
        $jadwals = Jadwal::where('ustadz_id', $id)
            ->where('status', 'terjadwal')
            ->where('konfirmasi_ustadz', '!=', 'ditolak')
            ->where('tanggal', '>=', Carbon::today())
            ->with(['masjid', 'kategori'])
            ->orderBy('tanggal')
            ->get();

        return view('public.ustadz-detail', compact('ustadz', 'jadwals'));
    }
}
