<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pendaftar;
use App\Models\LogAktivitas;

class FinalizeSPMB extends Command
{
    protected $signature = 'spmb:finalize';
    protected $description = 'Finalisasi seleksi pendaftar (Lulus/Tidak Lulus)';

    public function handle()
    {
        $this->info('Memulai proses finalisasi SPMB...');

        // Ambil semua pendaftar yang sudah membayar
        $pendaftarPaid = Pendaftar::where('status', 'PAID')->get();

        $lulus = 0;
        $tidakLulus = 0;

        foreach ($pendaftarPaid as $pendaftar) {
            // Kriteria seleksi: nilai_rata >= 80
            if ($pendaftar->nilai_rata >= 80) {
                $oldStatus = $pendaftar->status;
                $pendaftar->update(['status' => 'LULUS']);
                
                // Log aktivitas
                LogAktivitas::create([
                    'user_id' => null, // System action
                    'action' => 'finalisasi_seleksi',
                    'target_type' => 'pendaftar',
                    'target_id' => $pendaftar->id,
                    'data_lama' => json_encode(['status' => $oldStatus]),
                    'data_baru' => json_encode(['status' => 'LULUS']),
                    'ip_address' => 'system',
                    'user_agent' => 'SPMB Finalization Command',
                ]);
                
                $lulus++;
            } else {
                $oldStatus = $pendaftar->status;
                $pendaftar->update(['status' => 'TIDAK_LULUS']);
                
                // Log aktivitas
                LogAktivitas::create([
                    'user_id' => null, // System action
                    'action' => 'finalisasi_seleksi',
                    'target_type' => 'pendaftar',
                    'target_id' => $pendaftar->id,
                    'data_lama' => json_encode(['status' => $oldStatus]),
                    'data_baru' => json_encode(['status' => 'TIDAK_LULUS']),
                    'ip_address' => 'system',
                    'user_agent' => 'SPMB Finalization Command',
                ]);
                
                $tidakLulus++;
            }
        }

        $this->info("Proses finalisasi selesai!");
        $this->info("Pendaftar Lulus: $lulus");
        $this->info("Pendaftar Tidak Lulus: $tidakLulus");
        $this->info("Total diproses: " . ($lulus + $tidakLulus));
    }
}