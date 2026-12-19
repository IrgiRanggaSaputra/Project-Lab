<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\NetworkLog;
use App\Models\AlertNotification;
use App\Services\RuijieCloudApiService;
use Illuminate\Http\Request;

class NetworkLogApiController extends Controller
{
    /**
     * Store a pushed network log from external agent.
     */
    public function store(Request $request)
    {
        $request->validate([
            'lokasi_id' => 'required|exists:lokasi,id',
            'ping' => 'nullable|numeric|min:0',
            'ping_ms' => 'nullable|integer|min:0',
            'download' => 'nullable|numeric|min:0',
            'download_speed' => 'nullable|numeric|min:0',
            'upload' => 'nullable|numeric|min:0',
            'upload_speed' => 'nullable|numeric|min:0',
            'jitter' => 'nullable|numeric|min:0',
            'packet_loss' => 'nullable|numeric|min:0|max:100',
            'keterangan' => 'nullable|string',
        ]);

        // Map inputs supporting both old/new format
        $pingMs = $request->input('ping_ms') ?? $request->input('ping');
        $downloadSpeed = $request->input('download_speed') ?? $request->input('download');
        $uploadSpeed = $request->input('upload_speed') ?? $request->input('upload');
        $jitter = $request->input('jitter') ?? 0.0;
        $packetLoss = $request->input('packet_loss') ?? 0.0;

        if ($pingMs !== null) {
            $pingMs = (int) round($pingMs);
        }

        // Automatic status categorization
        if ($packetLoss >= 100.0 || $pingMs === null) {
            $status = 'Bad';
            $keterangan = $request->input('keterangan') ?? 'Connection Timeout (RTO)';
        } else {
            if ($pingMs <= 40) {
                $status = 'Excellent';
            } elseif ($pingMs <= 65) {
                $status = 'Good';
            } else {
                $status = 'Bad';
            }
            $keterangan = $request->input('keterangan') ?? '';
        }

        $log = NetworkLog::create([
            'lokasi_id' => $request->lokasi_id,
            'ping_ms' => $pingMs,
            'download_speed' => $downloadSpeed,
            'upload_speed' => $uploadSpeed,
            'jitter' => $jitter,
            'packet_loss' => $packetLoss,
            'status' => $status,
            'source' => 'Speedtest-Agent',
            'keterangan' => $keterangan,

            // Legacy fields support
            'hari_group' => 'SENIN',
            'tanggal' => now()->format('Y-m-d'),
            'hari' => 'Senin',
            'ping' => $pingMs,
            'download' => $downloadSpeed,
            'upload' => $uploadSpeed,
        ]);

        // Check for outage alert triggers
        if ($status === 'Bad' && ($pingMs === null || $packetLoss >= 100.0)) {
            $loc = Location::find($request->lokasi_id);
            $lastLogs = NetworkLog::where('lokasi_id', $loc->id)
                ->where('id', '!=', $log->id)
                ->latest('id')
                ->take(2)
                ->get();

            $failCount = 1;
            foreach ($lastLogs as $l) {
                if ($l->status === 'Bad' && ($l->ping_ms === null || $l->packet_loss >= 100.0)) {
                    $failCount++;
                } else {
                    break;
                }
            }

            if ($failCount >= 3) {
                $activeAlert = AlertNotification::where('lokasi_id', $loc->id)
                    ->where('is_resolved', false)
                    ->first();

                if (!$activeAlert) {
                    $pesan = "Koneksi terputus (RTO 3x berturut-turut)";
                    AlertNotification::create([
                        'lokasi_id' => $loc->id,
                        'level' => 'Critical',
                        'pesan' => $pesan,
                        'is_resolved' => false
                    ]);

                    if (class_exists(\App\Services\TelegramAlertService::class)) {
                        \App\Services\TelegramAlertService::sendAlert($loc, $pesan, $log->created_at);
                    }
                }
            }
        } else {
            // Auto resolve alerts on recovery
            AlertNotification::where('lokasi_id', $request->lokasi_id)
                ->where('is_resolved', false)
                ->update(['is_resolved' => true]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Log recorded successfully',
            'data' => $log
        ]);
    }

    /**
     * Get real-time status of all monitored nodes.
     */
    public function liveStatus()
    {
        $locations = Location::where('is_monitored', true)->get();

        $data = $locations->map(function ($loc) {
            $latestLog = NetworkLog::where('lokasi_id', $loc->id)
                ->latest('id')
                ->first();

            $clientCount = 0;
            if (class_exists(RuijieCloudApiService::class)) {
                $clientCount = RuijieCloudApiService::getClientCount($loc);
            }

            $unresolvedAlertsCount = AlertNotification::where('lokasi_id', $loc->id)
                ->where('is_resolved', false)
                ->count();

            return [
                'id' => $loc->id,
                'nama_lokasi' => $loc->nama_lokasi,
                'gedung' => $loc->gedung,
                'lantai' => $loc->lantai,
                'ip_address' => $loc->ip_address,
                'mac_address' => $loc->mac_address,
                'is_online' => $latestLog ? ($latestLog->status !== 'Bad' || ($latestLog->ping_ms !== null && $latestLog->packet_loss < 100.0)) : true,
                'latest_ping' => $latestLog ? $latestLog->ping_ms : null,
                'latest_download' => $latestLog ? $latestLog->download_speed : null,
                'latest_upload' => $latestLog ? $latestLog->upload_speed : null,
                'latest_packet_loss' => $latestLog ? $latestLog->packet_loss : 0.0,
                'latest_jitter' => $latestLog ? $latestLog->jitter : 0.0,
                'latest_status' => $latestLog ? $latestLog->status : 'Excellent',
                'active_clients' => $clientCount,
                'active_alerts' => $unresolvedAlertsCount,
                'last_update' => $latestLog ? $latestLog->created_at->format('Y-m-d H:i:s') : '-',
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get real-time resources and bandwidth from MikroTik router.
     */
    public function mikrotikResources()
    {
        $mikrotikService = app(\App\Services\MikrotikService::class);
        $resources = $mikrotikService->getRouterResources();

        $interface = config('mikrotik.interface', 'ether1');
        $traffic = $mikrotikService->getInterfaceTraffic($interface);

        // Format bandwidth speed nicely
        $rx = $traffic['rx_rate_bps'];
        $tx = $traffic['tx_rate_bps'];

        $formatSpeed = function ($bps) {
            if ($bps >= 1000000) {
                return round($bps / 1000000, 2) . ' Mbps';
            } elseif ($bps >= 1000) {
                return round($bps / 1000, 1) . ' Kbps';
            } else {
                return $bps . ' bps';
            }
        };

        $resources['download_rate_bps'] = $rx;
        $resources['upload_rate_bps'] = $tx;
        $resources['formatted_download'] = $formatSpeed($rx);
        $resources['formatted_upload'] = $formatSpeed($tx);

        return response()->json([
            'success' => true,
            'data' => $resources
        ]);
    }

    /**
     * Get real-time resources and bandwidth for all VLANs.
     */
    public function mikrotikVlans()
    {
        $mikrotikService = app(\App\Services\MikrotikService::class);
        $vlanResources = $mikrotikService->getVlanResources();

        return response()->json([
            'success' => true,
            'data' => $vlanResources
        ]);
    }
}

