<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NetworkLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locMap = \App\Models\Location::all()->pluck('id', 'nama_lokasi');

        $logs = [
            [ 'lokasi' => 'AP-Kemahasiswaan', 'ping_ms' => 20, 'download_speed' => 80.2, 'upload_speed' => 14.7, 'jitter' => 1.2, 'packet_loss' => 0.0, 'status' => 'Excellent', 'source' => 'Manual', 'keterangan' => '' ],
            [ 'lokasi' => 'AP-PERPUS', 'ping_ms' => 19, 'download_speed' => 101.2, 'upload_speed' => 103.8, 'jitter' => 0.8, 'packet_loss' => 0.0, 'status' => 'Excellent', 'source' => 'Auto-Ping', 'keterangan' => '' ],
            [ 'lokasi' => 'AP-Mushola', 'ping_ms' => 21, 'download_speed' => 91.6, 'upload_speed' => 98.7, 'jitter' => 1.5, 'packet_loss' => 0.0, 'status' => 'Excellent', 'source' => 'Manual', 'keterangan' => '' ],
            [ 'lokasi' => 'RuangRapat', 'ping_ms' => 21, 'download_speed' => 69.1, 'upload_speed' => 61.4, 'jitter' => 1.1, 'packet_loss' => 0.0, 'status' => 'Excellent', 'source' => 'Auto-Ping', 'keterangan' => '' ],
            [ 'lokasi' => 'Ap-Sekretariat', 'ping_ms' => 21, 'download_speed' => 81.4, 'upload_speed' => 101.8, 'jitter' => 1.3, 'packet_loss' => 0.0, 'status' => 'Excellent', 'source' => 'Manual', 'keterangan' => '' ],
            [ 'lokasi' => 'B201', 'ping_ms' => 21, 'download_speed' => 54.7, 'upload_speed' => 83.3, 'jitter' => 1.4, 'packet_loss' => 0.0, 'status' => 'Excellent', 'source' => 'Auto-Ping', 'keterangan' => '' ],
            [ 'lokasi' => 'B101', 'ping_ms' => 20, 'download_speed' => 18.9, 'upload_speed' => 64.1, 'jitter' => 1.0, 'packet_loss' => 0.0, 'status' => 'Excellent', 'source' => 'Manual', 'keterangan' => '' ],
            [ 'lokasi' => 'B203', 'ping_ms' => 21, 'download_speed' => 76.1, 'upload_speed' => 74.3, 'jitter' => 1.2, 'packet_loss' => 0.0, 'status' => 'Excellent', 'source' => 'Auto-Ping', 'keterangan' => '' ],
            [ 'lokasi' => 'AP-Outdoor', 'ping_ms' => 20, 'download_speed' => 109.3, 'upload_speed' => 104.3, 'jitter' => 0.9, 'packet_loss' => 0.0, 'status' => 'Excellent', 'source' => 'Manual', 'keterangan' => '' ],

            // Bad quality logs
            [ 'lokasi' => 'RuangRapat', 'ping_ms' => null, 'download_speed' => null, 'upload_speed' => null, 'jitter' => 0.0, 'packet_loss' => 100.0, 'status' => 'Bad', 'source' => 'Auto-Ping', 'keterangan' => 'Connection Timeout (RTO)' ],
            [ 'lokasi' => 'AP-PERPUS', 'ping_ms' => 85, 'download_speed' => 2.1, 'upload_speed' => 0.5, 'jitter' => 12.4, 'packet_loss' => 5.5, 'status' => 'Bad', 'source' => 'Manual', 'keterangan' => 'Sinyal Lemah' ],
            [ 'lokasi' => 'B101', 'ping_ms' => null, 'download_speed' => null, 'upload_speed' => null, 'jitter' => 0.0, 'packet_loss' => 100.0, 'status' => 'Bad', 'source' => 'Auto-Ping', 'keterangan' => 'Kabel LAN Terputus' ],
            [ 'lokasi' => 'B203', 'ping_ms' => 72, 'download_speed' => 12.5, 'upload_speed' => 4.3, 'jitter' => 8.1, 'packet_loss' => 2.1, 'status' => 'Bad', 'source' => 'Auto-Ping', 'keterangan' => 'Jaringan Lambat' ]
        ];

        foreach ($logs as $log) {
            $lokasi_id = $locMap[$log['lokasi']] ?? null;
            if ($lokasi_id) {
                \App\Models\NetworkLog::create([
                    'lokasi_id' => $lokasi_id,
                    'ping_ms' => $log['ping_ms'],
                    'download_speed' => $log['download_speed'],
                    'upload_speed' => $log['upload_speed'],
                    'jitter' => $log['jitter'],
                    'packet_loss' => $log['packet_loss'],
                    'status' => $log['status'],
                    'source' => $log['source'],
                    'keterangan' => $log['keterangan'],
                    
                    // Seed legacy fields for dashboard / views compatibility
                    'hari_group' => 'SENIN',
                    'tanggal' => now()->format('Y-m-d'),
                    'hari' => 'Senin',
                    'ping' => $log['ping_ms'],
                    'download' => $log['download_speed'],
                    'upload' => $log['upload_speed'],
                ]);
            }
        }
    }
}
