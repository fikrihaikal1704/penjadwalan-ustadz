<?php

namespace App\Console\Commands;

use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Console\Command;

class PruneExpiredSchedules extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'prune:expired-schedules';

    /**
     * The console command description.
     */
    protected $description = 'Hapus jadwal ceramah yang sudah kedaluwarsa dari jadwal publik';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $now = Carbon::now();

        // Hapus jadwal yang sudah lewat dari waktu mulai (tanggal + waktu)
        // Gunakan CONCAT untuk menggabungkan tanggal + waktu kemudian bandingkan dengan now()
        $deleted = Jadwal::whereRaw(
            'CONCAT(tanggal, " ", waktu) <= ?',
            [$now->format('Y-m-d H:i:s')]
        )->delete();

        $this->info("✓ Expired schedules deleted: {$deleted}");

        return Command::SUCCESS;
    }
}
