<?php

namespace Database\Seeders;

use App\Models\LabDevice;
use App\Models\LabLog;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;

class LabLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Dummy data pengecekan rutinan:
     * 1. Pembersihan mingguan: setiap hari Sabtu dari 16 Juli 2026 s/d 17 Desember 2026.
     * 2. Pengecekan device bulanan: sebulan sekali dari Juli s/d Desember 2026.
     */
    public function run(): void
    {
        $users = User::pluck('id')->toArray();
        $defaultUserId = $users[0] ?? null;
        $supportUserId = User::where('role', 'it_support')->value('id') ?? $defaultUserId;
        $adminUserId = User::where('role', 'admin')->value('id') ?? $defaultUserId;

        $labs = $this->getLabDevicesMap();

        // 1. Pembersihan Mingguan (setiap Sabtu, 16 Juli 2026 - 17 Desember 2026)
        $period = CarbonPeriod::create('2026-07-16', '2026-12-17');
        $saturdayIndex = 0;

        foreach ($period as $date) {
            if (! $date->isSaturday()) {
                continue;
            }

            $tanggal = $date->format('Y-m-d');
            $checkerId = ($saturdayIndex % 2 === 0) ? $supportUserId : $adminUserId;

            foreach ($labs as $labName => $devices) {
                $keterangan = "[Pembersihan Mingguan] Pembersihan rutinan hari Sabtu {$labName} (meja, monitor, casing, keyboard & mouse).";

                LabLog::firstOrCreate(
                    [
                        'tanggal' => $tanggal,
                        'lab_name' => $labName,
                        'keterangan' => $keterangan,
                    ],
                    [
                        'pc_data' => $this->buildPcData($devices),
                        'user_id' => $checkerId,
                        'created_at' => Carbon::parse($tanggal . ' 09:00:00'),
                        'updated_at' => Carbon::parse($tanggal . ' 09:00:00'),
                    ]
                );
            }

            $saturdayIndex++;
        }

        // 2. Pengecekan Device Bulanan (sebulan sekali, Juli - Desember 2026)
        $monthlyChecks = [
            '2026-07-17' => [
                'Lab 1 (A101)' => ['AIO-04' => ['keyboard_mouse' => 'Broken']],
                'Lab 2 (B201)' => ['PC-08' => ['software' => 'Broken']],
            ],
            '2026-08-17' => [
                'Lab 1 (A101)' => ['MSI-12' => ['storage' => 'Broken']],
                'Lab 2 (B201)' => ['PC-05' => ['keyboard_mouse' => 'Broken']],
            ],
            '2026-09-17' => [
                'Lab 1 (A101)' => [],
                'Lab 2 (B201)' => ['PC-14' => ['software' => 'Broken']],
            ],
            '2026-10-17' => [
                'Lab 1 (A101)' => ['MSI-19' => ['software' => 'Broken']],
                'Lab 2 (B201)' => [],
            ],
            '2026-11-17' => [
                'Lab 1 (A101)' => ['AIO-07' => ['keyboard_mouse' => 'Broken']],
                'Lab 2 (B201)' => ['PC-11' => ['storage' => 'Broken']],
            ],
            '2026-12-17' => [
                'Lab 1 (A101)' => [],
                'Lab 2 (B201)' => [],
            ],
        ];

        foreach ($monthlyChecks as $tanggal => $labIssues) {
            foreach ($labs as $labName => $devices) {
                $brokenMap = $labIssues[$labName] ?? [];
                $keterangan = "[Pengecekan Device Bulanan] Pemeriksaan menyeluruh hardware & software {$labName} (Storage, Kebersihan, Keyboard & Mouse, Software).";

                if (! empty($brokenMap)) {
                    $notes = [];
                    foreach ($brokenMap as $pcName => $components) {
                        $issueList = implode(', ', array_keys($components));
                        $notes[] = "{$pcName} ({$issueList})";
                    }
                    $keterangan .= ' Kendala ditemukan: ' . implode('; ', $notes) . '.';
                } else {
                    $keterangan .= ' Seluruh device dalam kondisi Normal.';
                }

                LabLog::firstOrCreate(
                    [
                        'tanggal' => $tanggal,
                        'lab_name' => $labName,
                        'keterangan' => $keterangan,
                    ],
                    [
                        'pc_data' => $this->buildPcData($devices, $brokenMap),
                        'user_id' => $supportUserId,
                        'created_at' => Carbon::parse($tanggal . ' 13:30:00'),
                        'updated_at' => Carbon::parse($tanggal . ' 13:30:00'),
                    ]
                );
            }
        }
    }

    /**
     * Ambil daftar device per lab dari tabel lab_devices, atau fallback ke default.
     */
    private function getLabDevicesMap(): array
    {
        $grouped = LabDevice::orderBy('device_name')
            ->get()
            ->groupBy('lab_name')
            ->map(fn ($items) => $items->pluck('device_name')->toArray())
            ->toArray();

        if (! empty($grouped)) {
            return $grouped;
        }

        $result = [
            'Lab 1 (A101)' => [],
            'Lab 2 (B201)' => [],
        ];

        for ($i = 1; $i <= 12; $i++) {
            $result['Lab 1 (A101)'][] = sprintf('AIO-%02d', $i);
        }
        for ($i = 1; $i <= 24; $i++) {
            $result['Lab 1 (A101)'][] = sprintf('MSI-%02d', $i);
        }
        for ($i = 1; $i <= 30; $i++) {
            $result['Lab 2 (B201)'][] = sprintf('PC-%02d', $i);
        }

        return $result;
    }

    /**
     * Bangun struktur JSON pc_data sesuai format LabLogController.
     */
    private function buildPcData(array $devices, array $brokenMap = []): array
    {
        $data = [];

        foreach ($devices as $pcName) {
            $components = [
                'storage' => 'Normal',
                'kebersihan' => 'Normal',
                'keyboard_mouse' => 'Normal',
                'software' => 'Normal',
            ];

            if (isset($brokenMap[$pcName])) {
                foreach ($brokenMap[$pcName] as $component => $status) {
                    if (array_key_exists($component, $components)) {
                        $components[$component] = $status;
                    }
                }
            }

            $data[$pcName] = $components;
        }

        return $data;
    }
}
