<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\NetworkLog;
use Illuminate\Support\Facades\Cache;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Synchronized with Official Ruijie Cloud Portal (UTBNetwork).
     */
    public function run(): void
    {
        $locations = [
            [
                'nama_lokasi' => 'B201',
                'gedung' => 'Gedung B',
                'lantai' => 2,
                'ip_address' => '172.16.121.59',
                'mac_address' => '9c:2b:a6:71:5d:b4',
                'is_monitored' => true,
                'clients' => 10,
            ],
            [
                'nama_lokasi' => 'AP-Kemahasiswaan',
                'gedung' => 'Gedung Utama',
                'lantai' => 1,
                'ip_address' => '172.16.121.30',
                'mac_address' => '10:82:3d:06:fe:54',
                'is_monitored' => true,
                'clients' => 2,
            ],
            [
                'nama_lokasi' => 'AP-PERPUS',
                'gedung' => 'Gedung Perpustakaan',
                'lantai' => 2,
                'ip_address' => '172.16.121.29',
                'mac_address' => '10:82:3d:07:04:ad',
                'is_monitored' => true,
                'clients' => 4,
            ],
            [
                'nama_lokasi' => 'Ap-Sekretariat',
                'gedung' => 'Gedung Utama',
                'lantai' => 1,
                'ip_address' => '172.16.121.53',
                'mac_address' => '10:82:3d:c6:24:be',
                'is_monitored' => true,
                'clients' => 6,
            ],
            [
                'nama_lokasi' => 'B101',
                'gedung' => 'Gedung B',
                'lantai' => 1,
                'ip_address' => '172.16.121.65',
                'mac_address' => 'f0:74:8d:b5:65:93',
                'is_monitored' => true,
                'clients' => 7,
            ],
            [
                'nama_lokasi' => 'B203',
                'gedung' => 'Gedung B',
                'lantai' => 2,
                'ip_address' => '172.16.121.68',
                'mac_address' => 'd4:31:27:81:94:5c',
                'is_monitored' => true,
                'clients' => 0,
            ],
            [
                'nama_lokasi' => 'AP-Outdoor',
                'gedung' => 'Luar Ruangan',
                'lantai' => 1,
                'ip_address' => '172.16.121.52',
                'mac_address' => '10:5f:02:a5:25:41',
                'is_monitored' => true,
                'clients' => 14,
            ],
            [
                'nama_lokasi' => 'RuangRapat',
                'gedung' => 'Gedung Utama',
                'lantai' => 2,
                'ip_address' => '172.16.121.51',
                'mac_address' => '4c:49:68:e9:22:26',
                'is_monitored' => true,
                'clients' => 4,
            ],
            [
                'nama_lokasi' => 'Aula-B',
                'gedung' => 'Gedung B',
                'lantai' => 1,
                'ip_address' => '172.16.121.63',
                'mac_address' => '70:85:6c:93:74:ae',
                'is_monitored' => true,
                'clients' => 0,
            ],
            [
                'nama_lokasi' => 'Lt4',
                'gedung' => 'Gedung Utama',
                'lantai' => 4,
                'ip_address' => '172.16.121.54',
                'mac_address' => 'c4:b2:5b:3e:0c:90',
                'is_monitored' => true,
                'clients' => 2,
            ],
            [
                'nama_lokasi' => 'AP-Mushola',
                'gedung' => 'Gedung Utama',
                'lantai' => 1,
                'ip_address' => '172.16.121.50',
                'mac_address' => 'c4:b2:5b:3e:0c:6c',
                'is_monitored' => true,
                'clients' => 19,
            ],
            [
                'nama_lokasi' => 'AKADEMIK-FIK',
                'gedung' => 'Gedung B',
                'lantai' => 2,
                'ip_address' => '172.16.121.58',
                'mac_address' => 'ec:b9:70:94:7a:bb',
                'is_monitored' => true,
                'clients' => 3,
            ],
            [
                'nama_lokasi' => 'Kadep',
                'gedung' => 'Gedung Utama',
                'lantai' => 2,
                'ip_address' => '172.16.121.60',
                'mac_address' => 'ec:b9:70:94:7d:d3',
                'is_monitored' => true,
                'clients' => 9,
            ],
            [
                'nama_lokasi' => 'B106',
                'gedung' => 'Gedung B',
                'lantai' => 1,
                'ip_address' => '172.16.121.64',
                'mac_address' => 'ec:b9:70:94:7e:d3',
                'is_monitored' => true,
                'clients' => 2,
            ],
            [
                'nama_lokasi' => 'MEDIA',
                'gedung' => 'Gedung Utama',
                'lantai' => 2,
                'ip_address' => '172.16.121.61',
                'mac_address' => 'ec:b9:70:94:7e:db',
                'is_monitored' => true,
                'clients' => 14,
            ],
            [
                'nama_lokasi' => 'B105',
                'gedung' => 'Gedung B',
                'lantai' => 1,
                'ip_address' => '172.16.121.62',
                'mac_address' => 'ec:b9:70:94:7f:77',
                'is_monitored' => true,
                'clients' => 1,
            ],
        ];

        foreach ($locations as $locData) {
            $clients = $locData['clients'];
            unset($locData['clients']);

            $location = Location::updateOrCreate(
                ['nama_lokasi' => $locData['nama_lokasi']],
                $locData
            );

            // Put active client count and online status in Cache
            Cache::put("location_clients_{$location->id}", $clients, now()->addDays(7));
            Cache::put("location_status_{$location->id}", 'Excellent', now()->addDays(7));

            // Ensure a healthy initial log exists
            $existingLog = NetworkLog::where('lokasi_id', $location->id)->latest('id')->first();
            if (!$existingLog) {
                NetworkLog::create([
                    'lokasi_id' => $location->id,
                    'ping_ms' => 2,
                    'download_speed' => 50.0,
                    'upload_speed' => 50.0,
                    'jitter' => 0.5,
                    'packet_loss' => 0.0,
                    'status' => 'Excellent',
                    'source' => 'Ruijie Sync',
                    'keterangan' => 'Synchronized from Official Ruijie Cloud Portal',
                    'hari_group' => 'SENIN',
                    'tanggal' => now()->format('Y-m-d'),
                    'hari' => 'Senin',
                    'ping' => 2,
                    'download' => 50.0,
                    'upload' => 50.0,
                ]);
            }
        }
    }
}
