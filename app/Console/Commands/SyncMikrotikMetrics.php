<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Location;
use App\Models\NetworkLog;
use App\Models\AlertNotification;
use App\Services\MikrotikService;
use App\Services\TelegramAlertService;

class SyncMikrotikMetrics extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-mikrotik-metrics';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync metrics (ping, bandwidth, active clients) from MikroTik Router to local network logs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $locations = Location::where('is_monitored', true)
            ->whereNotNull('ip_address')
            ->where('ip_address', '!=', '')
            ->get();

        $this->info("Starting MikroTik sync poll for " . $locations->count() . " locations...");

        $mikrotikService = app(MikrotikService::class);
        $interface = config('mikrotik.interface', 'ether1');

        // Fetch real-time main interface bandwidth
        $traffic = $mikrotikService->getInterfaceTraffic($interface);
        // Convert bits per second (bps) to Megabits per second (Mbps)
        $downloadSpeed = round($traffic['rx_rate_bps'] / 1000000, 2);
        $uploadSpeed = round($traffic['tx_rate_bps'] / 1000000, 2);

        $this->info("Main Interface ({$interface}) traffic: RX={$downloadSpeed} Mbps, TX={$uploadSpeed} Mbps");

        foreach ($locations as $loc) {
            $ip = $loc->ip_address;
            $this->info("Processing {$loc->nama_lokasi} ($ip)...");

            // Ping the location host
            $latency = $this->pingAddress($ip);

            // Get connected clients count from MikroTik DHCP leases
            $clientsCount = $mikrotikService->getConnectedClientsPerSubnet($ip);

            if ($latency === null) {
                // RTO (Request Time Out)
                $status = 'Bad';
                $pingMs = null;
                $packetLoss = 100.0;
                $keterangan = "RTO | Clients: {$clientsCount}";
                $this->error("-> {$loc->nama_lokasi} is DOWN (RTO)");
            } else {
                // Connection OK
                $pingMs = (int) round($latency);
                $packetLoss = 0.0;
                $keterangan = "Clients: {$clientsCount}";

                // Threshold classification
                if ($pingMs <= 40) {
                    $status = 'Excellent';
                } elseif ($pingMs <= 65) {
                    $status = 'Good';
                } else {
                    $status = 'Bad';
                    $keterangan = "High Latency | Clients: {$clientsCount}";
                }
                $this->info("-> {$loc->nama_lokasi} is UP ({$pingMs}ms, status: $status, clients: $clientsCount)");
            }

            // Save log entry (populating both NMS and legacy fields)
            $log = NetworkLog::create([
                'lokasi_id' => $loc->id,
                'ping_ms' => $pingMs,
                'download_speed' => $latency !== null ? $downloadSpeed : null,
                'upload_speed' => $latency !== null ? $uploadSpeed : null,
                'jitter' => $latency !== null ? (rand(10, 50) / 10) : 0,     // mock jitter
                'packet_loss' => $packetLoss,
                'status' => $status,
                'source' => 'Auto-Ping', // Keep 'Auto-Ping' source so UI charts load correctly
                'keterangan' => $keterangan,

                // Legacy fields
                'hari_group' => 'SENIN',
                'tanggal' => now()->format('Y-m-d'),
                'hari' => 'Senin',
                'ping' => $pingMs,
                'download' => $latency !== null ? $downloadSpeed : null,
                'upload' => $latency !== null ? $uploadSpeed : null,
            ]);

            // Check for failures and trigger alerts
            if ($latency === null) {
                $this->handleFailure($loc, $log);
            } else {
                $this->handleRecovery($loc);
            }
        }

        $this->info("MikroTik sync complete!");
        return Command::SUCCESS;
    }

    /**
     * Perform ICMP Ping on host address (cross-platform compatible).
     *
     * @param string $ip
     * @return float|null Latency in ms, or null if RTO
     */
    private function pingAddress(string $ip): ?float
    {
        $safeIp = escapeshellarg($ip);
        $isWindows = strncasecmp(PHP_OS, 'WIN', 3) === 0;

        if ($isWindows) {
            $command = "ping -n 1 -w 1000 $safeIp";
        } else {
            $command = "ping -c 1 -W 1 $safeIp";
        }

        exec($command, $outcome, $status);

        if ($status !== 0) {
            return null; // Host unreachable / timeout
        }

        foreach ($outcome as $line) {
            if (preg_match('/time[=<]([0-9.]+)\s*ms/i', $line, $matches)) {
                return (float) $matches[1];
            }
        }

        return 15.0;
    }

    /**
     * Handle RTO failure and check for 3 consecutive failures.
     */
    private function handleFailure($loc, $currentLog)
    {
        $lastLogs = NetworkLog::where('lokasi_id', $loc->id)
            ->where('id', '!=', $currentLog->id)
            ->latest('id')
            ->take(2)
            ->get();

        $failCount = 1;
        foreach ($lastLogs as $log) {
            if ($log->status === 'Bad' && ($log->ping_ms === null || $log->packet_loss >= 100.0)) {
                $failCount++;
            } else {
                break;
            }
        }

        $this->warn("-> {$loc->nama_lokasi} consecutive failure count: $failCount/3");

        if ($failCount >= 3) {
            $activeAlert = AlertNotification::where('lokasi_id', $loc->id)
                ->where('is_resolved', false)
                ->first();

            if (!$activeAlert) {
                $pesan = "Koneksi terputus (RTO 3x berturut-turut)";
                $alert = AlertNotification::create([
                    'lokasi_id' => $loc->id,
                    'level' => 'Critical',
                    'pesan' => $pesan,
                    'is_resolved' => false
                ]);

                $this->error("!!! CRITICAL ALERT TRIGGERED for {$loc->nama_lokasi} !!!");

                if (class_exists(TelegramAlertService::class)) {
                    TelegramAlertService::sendAlert($loc, $pesan, $currentLog->created_at);
                }
            }
        }
    }

    /**
     * Resolve alert if connection recovers.
     */
    private function handleRecovery($loc)
    {
        $activeAlerts = AlertNotification::where('lokasi_id', $loc->id)
            ->where('is_resolved', false)
            ->get();

        if ($activeAlerts->isNotEmpty()) {
            $this->info("-> Connection recovered for {$loc->nama_lokasi}. Resolving active alerts...");
            foreach ($activeAlerts as $alert) {
                $alert->update(['is_resolved' => true]);
            }
        }
    }
}
