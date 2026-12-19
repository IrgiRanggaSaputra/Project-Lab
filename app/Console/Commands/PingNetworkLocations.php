<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Location;
use App\Models\NetworkLog;
use App\Models\AlertNotification;
use App\Services\TelegramAlertService;

class PingNetworkLocations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:ping-network-locations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Poll network locations using ICMP Ping to track latency, packet loss, and status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $locations = Location::where('is_monitored', true)
            ->whereNotNull('ip_address')
            ->where('ip_address', '!=', '')
            ->get();

        $this->info("Starting NMS ping poll for " . $locations->count() . " locations...");

        foreach ($locations as $loc) {
            $ip = $loc->ip_address;
            $this->info("Pinging {$loc->nama_lokasi} ($ip)...");

            $latency = $this->pingAddress($ip);

            if ($latency === null) {
                // RTO (Request Time Out)
                $status = 'Bad';
                $pingMs = null;
                $packetLoss = 100.0;
                $keterangan = 'Connection Timeout (RTO)';
                $this->error("-> {$loc->nama_lokasi} is DOWN (RTO)");
            } else {
                // Connection OK
                $pingMs = (int) round($latency);
                $packetLoss = 0.0;
                $keterangan = '';

                // Threshold classification
                if ($pingMs <= 40) {
                    $status = 'Excellent';
                } elseif ($pingMs <= 65) {
                    $status = 'Good';
                } else {
                    $status = 'Bad';
                    $keterangan = 'High Latency';
                }
                $this->info("-> {$loc->nama_lokasi} is UP ({$pingMs}ms, status: $status)");
            }

            // Save log entry (populating both NMS and legacy fields)
            $log = NetworkLog::create([
                'lokasi_id' => $loc->id,
                'ping_ms' => $pingMs,
                'download_speed' => $latency !== null ? rand(50, 100) : null, // mock download if up
                'upload_speed' => $latency !== null ? rand(10, 30) : null,   // mock upload if up
                'jitter' => $latency !== null ? (rand(10, 50) / 10) : 0,     // mock jitter
                'packet_loss' => $packetLoss,
                'status' => $status,
                'source' => 'Auto-Ping',
                'keterangan' => $keterangan,

                // Legacy fields
                'hari_group' => 'SENIN',
                'tanggal' => now()->format('Y-m-d'),
                'hari' => 'Senin',
                'ping' => $pingMs,
                'download' => $latency !== null ? rand(50, 100) : null,
                'upload' => $latency !== null ? rand(10, 30) : null,
            ]);

            // Check for failures and trigger alerts
            if ($latency === null) {
                $this->handleFailure($loc, $log);
            } else {
                $this->handleRecovery($loc);
            }
        }

        $this->info("NMS ping poll complete!");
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

        // Return a default low latency if ping succeeded but output regex failed to capture
        return 15.0;
    }

    /**
     * Handle RTO failure and check for 3 consecutive failures.
     */
    private function handleFailure($loc, $currentLog)
    {
        // Fetch the last 2 logs for this location before the current one
        $lastLogs = NetworkLog::where('lokasi_id', $loc->id)
            ->where('id', '!=', $currentLog->id)
            ->latest('id')
            ->take(2)
            ->get();

        // Count how many consecutive failures we have (current is already a failure)
        $failCount = 1;
        foreach ($lastLogs as $log) {
            if ($log->status === 'Bad' && ($log->ping_ms === null || $log->packet_loss >= 100.0)) {
                $failCount++;
            } else {
                break; // Sequence broken
            }
        }

        $this->warn("-> {$loc->nama_lokasi} consecutive failure count: $failCount/3");

        if ($failCount >= 3) {
            // Check if there is already an active unresolved alert
            $activeAlert = AlertNotification::where('lokasi_id', $loc->id)
                ->where('is_resolved', false)
                ->first();

            if (!$activeAlert) {
                // Trigger critical alert
                $pesan = "Koneksi terputus (RTO 3x berturut-turut)";
                $alert = AlertNotification::create([
                    'lokasi_id' => $loc->id,
                    'level' => 'Critical',
                    'pesan' => $pesan,
                    'is_resolved' => false
                ]);

                $this->error("!!! CRITICAL ALERT TRIGGERED for {$loc->nama_lokasi} !!!");

                // Send Telegram Notification (Phase 3 service helper)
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
