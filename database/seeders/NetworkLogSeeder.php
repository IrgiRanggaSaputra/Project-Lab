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
            // Monday (SENIN)
            [ 'hari_group' => 'SENIN', 'tanggal' => null, 'hari' => 'Jumat', 'lokasi' => 'Lantai 1 - Lobby', 'status' => 'Excellent', 'ping' => 19.6, 'download' => 80.2, 'upload' => 14.7, 'keterangan' => '' ],
            [ 'hari_group' => 'SENIN', 'tanggal' => null, 'hari' => 'Jumat', 'lokasi' => 'GD A Lantai 1 - Ruang Dosen', 'status' => 'Excellent', 'ping' => 19.1, 'download' => 101.2, 'upload' => 103.8, 'keterangan' => '' ],
            [ 'hari_group' => 'SENIN', 'tanggal' => null, 'hari' => 'Kamis', 'lokasi' => 'GD A Lantai 2 - mushola', 'status' => 'Excellent', 'ping' => 21.0, 'download' => 91.6, 'upload' => 98.7, 'keterangan' => '' ],
            [ 'hari_group' => 'SENIN', 'tanggal' => null, 'hari' => 'Kamis', 'lokasi' => 'GD A Lantai 3 - Ruang Rapat', 'status' => 'Excellent', 'ping' => 21.2, 'download' => 69.1, 'upload' => 61.4, 'keterangan' => '' ],
            [ 'hari_group' => 'SENIN', 'tanggal' => null, 'hari' => 'Kamis', 'lokasi' => 'GD A Lantai 4 - Area Kelas', 'status' => 'Excellent', 'ping' => 21.3, 'download' => 81.4, 'upload' => 101.8, 'keterangan' => '' ],
            [ 'hari_group' => 'SENIN', 'tanggal' => null, 'hari' => 'Kamis', 'lokasi' => 'GD B Lantai 1 - Lobby', 'status' => 'Excellent', 'ping' => 21.0, 'download' => 54.7, 'upload' => 83.3, 'keterangan' => '' ],
            [ 'hari_group' => 'SENIN', 'tanggal' => null, 'hari' => 'Kamis', 'lokasi' => 'GD B Lantai 2 - Perpus', 'status' => 'Excellent', 'ping' => 20.0, 'download' => 18.9, 'upload' => 64.1, 'keterangan' => '' ],
            [ 'hari_group' => 'SENIN', 'tanggal' => null, 'hari' => 'Kamis', 'lokasi' => 'GD B Lantai 2 - Dirdatin', 'status' => 'Excellent', 'ping' => 20.5, 'download' => 76.1, 'upload' => 74.3, 'keterangan' => '' ],
            [ 'hari_group' => 'SENIN', 'tanggal' => null, 'hari' => 'Kamis', 'lokasi' => 'GD B Lantai 3 - Ruang Tengah', 'status' => 'Excellent', 'ping' => 20.0, 'download' => 109.3, 'upload' => 104.3, 'keterangan' => '' ],

            // Tuesday (SELASA)
            [ 'hari_group' => 'SELASA', 'tanggal' => '2026-02-06', 'hari' => 'Jumat', 'lokasi' => 'Lantai 1 - Lobby', 'status' => 'Excellent', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => '' ],
            [ 'hari_group' => 'SELASA', 'tanggal' => '2026-02-06', 'hari' => 'Jumat', 'lokasi' => 'GD A Lantai 1 - Ruang Dosen', 'status' => 'Excellent', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => '' ],
            [ 'hari_group' => 'SELASA', 'tanggal' => '2026-02-06', 'hari' => 'Kamis', 'lokasi' => 'GD A Lantai 2 - mushola', 'status' => 'Excellent', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => '' ],
            [ 'hari_group' => 'SELASA', 'tanggal' => '2026-02-06', 'hari' => 'Kamis', 'lokasi' => 'GD A Lantai 3 - Ruang Rapat', 'status' => 'Bad', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => 'Koneksi Bermasalah' ],
            [ 'hari_group' => 'SELASA', 'tanggal' => '2026-02-06', 'hari' => 'Kamis', 'lokasi' => 'GD A Lantai 4 - Area Kelas', 'status' => 'Bad', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => 'Sinyal Lemah' ],
            [ 'hari_group' => 'SELASA', 'tanggal' => '2026-02-06', 'hari' => 'Kamis', 'lokasi' => 'GD B Lantai 1 - Lobby', 'status' => 'Excellent', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => '' ],
            [ 'hari_group' => 'SELASA', 'tanggal' => '2026-02-06', 'hari' => 'Kamis', 'lokasi' => 'GD B Lantai 2 - Perpus', 'status' => 'Bad', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => 'Kabel Lan Putus' ],
            [ 'hari_group' => 'SELASA', 'tanggal' => '2026-02-06', 'hari' => 'Kamis', 'lokasi' => 'GD B Lantai 2 - Dirdatin', 'status' => 'Excellent', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => '' ],
            [ 'hari_group' => 'SELASA', 'tanggal' => '2026-02-06', 'hari' => 'Kamis', 'lokasi' => 'GD B Lantai 3 - Ruang Tengah', 'status' => 'Bad', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => 'RTO' ],

            // Wednesday (RABU)
            [ 'hari_group' => 'RABU', 'tanggal' => '2026-02-06', 'hari' => 'Jumat', 'lokasi' => 'Lantai 1 - Lobby', 'status' => 'Excellent', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => '' ],
            [ 'hari_group' => 'RABU', 'tanggal' => '2026-02-06', 'hari' => 'Jumat', 'lokasi' => 'GD A Lantai 1 - Ruang Dosen', 'status' => 'Excellent', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => '' ],
            [ 'hari_group' => 'RABU', 'tanggal' => '2026-02-06', 'hari' => 'Kamis', 'lokasi' => 'GD A Lantai 2 - mushola', 'status' => 'Excellent', 'ping' => null, 'download' => null, 'upload' => null, 'keterangan' => '' ]
        ];

        foreach ($logs as $log) {
            $lokasi_id = $locMap[$log['lokasi']] ?? null;
            if ($lokasi_id) {
                \App\Models\NetworkLog::create([
                    'lokasi_id' => $lokasi_id,
                    'hari_group' => $log['hari_group'],
                    'tanggal' => $log['tanggal'],
                    'hari' => $log['hari'],
                    'status' => $log['status'],
                    'ping' => $log['ping'],
                    'download' => $log['download'],
                    'upload' => $log['upload'],
                    'keterangan' => $log['keterangan']
                ]);
            }
        }
    }
}
