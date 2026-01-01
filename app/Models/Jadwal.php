<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    protected $fillable = [
        'masjid_id',
        'ustadz_id',
        'kategori_id',
        'tanggal',
        'waktu',
        'catatan',
        'status',
        'konfirmasi_ustadz',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu' => 'datetime',
    ];

    /**
     * Get the masjid that owns the jadwal
     */
    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class);
    }

    /**
     * Get the ustadz that owns the jadwal
     */
    public function ustadz(): BelongsTo
    {
        return $this->belongsTo(Ustadz::class);
    }

    /**
     * Get the kategori that owns the jadwal
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    /**
     * Hapus jadwal pending yang lewat lebih dari 1 jam
     * Dipanggil otomatis saat halaman dimuat
     */
    public static function autoUpdatePendingKonfirmasi()
    {
        $now = \Carbon\Carbon::now();

        self::where('konfirmasi_ustadz', 'pending')
            ->where('status', 'terjadwal')
            ->chunkById(100, function($pendingJadwals) use ($now) {
                foreach ($pendingJadwals as $jadwal) {
                    $timeString = self::extractTimeString($jadwal);
                    if (!$timeString) {
                        continue;
                    }

                    $jadwalDateTime = $jadwal->tanggal->copy()->setTimeFromTimeString($timeString);

                    // Hapus jika sudah lewat lebih dari 1 jam dari waktu mulai
                    if ($jadwalDateTime->copy()->addHour()->lte($now)) {
                        $jadwal->delete();
                    }
                }
            });
    }

    /**
     * Ambil string waktu (H:i:s) dari kolom waktu
     */
    protected static function extractTimeString(self $jadwal): ?string
    {
        $rawWaktu = $jadwal->getRawOriginal('waktu');

        if ($rawWaktu === null || $rawWaktu === '') {
            if ($jadwal->waktu instanceof \Carbon\Carbon) {
                $rawWaktu = $jadwal->waktu->format('H:i:s');
            } elseif (is_string($jadwal->waktu)) {
                $rawWaktu = $jadwal->waktu;
            } elseif ($jadwal->waktu) {
                $rawWaktu = date('H:i:s', strtotime($jadwal->waktu));
            }
        }

        if (!$rawWaktu) {
            return null;
        }

        // Normalisasi ke format H:i:s
        $timeParts = explode(':', trim($rawWaktu));
        if (count($timeParts) == 2) {
            $rawWaktu .= ':00';
        }

        if (strlen($rawWaktu) < 8) {
            $rawWaktu = str_pad($rawWaktu, 8, ':00', STR_PAD_RIGHT);
        }

        return $rawWaktu;
    }
}
