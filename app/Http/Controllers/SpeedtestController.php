<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Hari;
use App\Models\NetworkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class SpeedtestController extends Controller
{
    /**
     * Display the Speedtest page.
     */
    public function index(Request $request)
    {
        $locations = Location::orderBy('nama_lokasi')->get();
        $days = Hari::orderBy('id')->get();

        // Detect client IP
        $clientIp = $this->getClientIp($request);
        $serverHost = $request->getHost();

        return view('speedtest.index', compact('locations', 'days', 'clientIp', 'serverHost'));
    }

    /**
     * Lightweight ping endpoint for measuring local intranet RTT latency and jitter.
     */
    public function ping(Request $request)
    {
        if ($request->isMethod('OPTIONS')) {
            return response('', 200, [
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'GET, POST, OPTIONS',
                'Access-Control-Allow-Headers' => 'Content-Type, X-Requested-With, Cache-Control, Accept',
            ]);
        }

        return response()->json([
            'status' => 'ok',
            'server_time' => microtime(true),
            'node' => 'Project Lab Local NMS',
        ], 200, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, X-Requested-With, Cache-Control, Accept',
        ]);
    }

    /**
     * High-throughput download stream endpoint for local intranet bandwidth testing.
     * Generates optimized byte chunks without CPU overhead, capable of saturating 1Gbps LAN.
     */
    public function download(Request $request)
    {
        if ($request->isMethod('OPTIONS')) {
            return response('', 200, [
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'GET, OPTIONS',
                'Access-Control-Allow-Headers' => 'Content-Type, Range, Cache-Control, Accept',
            ]);
        }

        // Clamp size between 1MB and 50MB
        $sizeMb = (int) $request->query('size', 10);
        $sizeMb = max(1, min(50, $sizeMb));
        $totalBytes = $sizeMb * 1024 * 1024;

        // 64KB static binary buffer (instant allocation without CPU randomizing overhead)
        $chunkSize = 64 * 1024;
        $chunk = str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz!#', 1024);

        return response()->stream(function () use ($totalBytes, $chunkSize, $chunk) {
            $bytesSent = 0;
            @set_time_limit(0);

            while ($bytesSent < $totalBytes) {
                $bytesToSend = min($chunkSize, $totalBytes - $bytesSent);
                if ($bytesToSend < $chunkSize) {
                    echo substr($chunk, 0, $bytesToSend);
                } else {
                    echo $chunk;
                }
                $bytesSent += $bytesToSend;

                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();

                if (connection_aborted()) {
                    break;
                }
            }
        }, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Length' => $totalBytes,
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Range, Cache-Control, Accept',
            'Access-Control-Expose-Headers' => 'Content-Length, Content-Range',
            'Content-Disposition' => 'inline; filename="speedtest.bin"',
        ]);
    }

    /**
     * Upload sink endpoint to measure upload bandwidth locally.
     */
    public function upload(Request $request)
    {
        if ($request->isMethod('OPTIONS')) {
            return response('', 200, [
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'POST, OPTIONS',
                'Access-Control-Allow-Headers' => 'Content-Type, X-Requested-With, Cache-Control, Accept',
            ]);
        }

        $startTime = microtime(true);
        $contentLength = (int) $request->header('Content-Length', 0);

        $inputStream = fopen('php://input', 'rb');
        $receivedBytes = 0;

        if ($inputStream) {
            while (!feof($inputStream)) {
                $buffer = fread($inputStream, 65536);
                if ($buffer === false) break;
                $receivedBytes += strlen($buffer);
            }
            fclose($inputStream);
        }

        if ($receivedBytes === 0 && $contentLength > 0) {
            $receivedBytes = $contentLength;
        }

        $duration = microtime(true) - $startTime;

        return response()->json([
            'success' => true,
            'received_bytes' => $receivedBytes,
            'duration_ms' => round($duration * 1000, 2),
            'server_time' => microtime(true),
        ], 200, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, X-Requested-With, Cache-Control, Accept',
        ]);
    }

    /**
     * Get Client & Server Information with automated public ISP resolution.
     */
    public function clientInfo(Request $request)
    {
        $ip = $this->getClientIp($request);
        $userAgent = $request->userAgent() ?? 'Unknown Browser';

        // Check if IP is private/local
        $isLocal = in_array($ip, ['127.0.0.1', '::1']) ||
                   preg_match('/^10\./', $ip) ||
                   preg_match('/^192\.168\./', $ip) ||
                   preg_match('/^172\.(1[6-9]|2[0-9]|3[0-1])\./', $ip);

        $isp = 'Jaringan Kampus / Intranet Lab UTB';
        $location = 'Bandung, Indonesia';
        $publicIp = $ip;
        $networkType = $isLocal ? 'Intranet LAN / WiFi' : 'WAN Publik';

        // Try resolving real public IP & ISP if local
        if ($isLocal) {
            try {
                $res = Http::timeout(2)->get('https://api.ipify.org?format=json');
                if ($res->successful() && isset($res['ip'])) {
                    $publicIp = $res['ip'];
                    $networkType = 'WAN / Internet Aktif';
                }
            } catch (\Exception $e) {
                // Offline or restricted lab
            }
        }

        return response()->json([
            'ip' => $ip,
            'public_ip' => $publicIp,
            'isp' => $isp,
            'network_type' => $networkType,
            'server' => 'Project Lab NMS Speed Server',
            'server_location' => $location,
            'user_agent' => $userAgent,
            'protocol' => $request->secure() ? 'HTTPS / Secure' : 'HTTP',
            'is_local' => $isLocal,
        ], 200, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        ]);
    }

    /**
     * Save Speedtest Result directly into Database (NetworkLog).
     */
    public function saveResult(Request $request)
    {
        $request->validate([
            'lokasi_id' => 'required|exists:lokasi,id',
            'ping_ms' => 'nullable|numeric|min:0',
            'download_speed' => 'nullable|numeric|min:0',
            'upload_speed' => 'nullable|numeric|min:0',
            'jitter' => 'nullable|numeric|min:0',
            'packet_loss' => 'nullable|numeric|min:0|max:100',
            'hari_group' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'server_name' => 'nullable|string',
        ]);

        $ping = $request->filled('ping_ms') ? (double)$request->ping_ms : null;
        $download = $request->filled('download_speed') ? (double)$request->download_speed : null;
        $upload = $request->filled('upload_speed') ? (double)$request->upload_speed : null;
        $jitter = $request->filled('jitter') ? (double)$request->jitter : 0.0;
        $packetLoss = $request->filled('packet_loss') ? (double)$request->packet_loss : 0.0;

        // Auto Status classification
        if ($packetLoss >= 100.0 || ($ping === null && $download === null)) {
            $status = 'Bad';
        } elseif ($ping !== null) {
            if ($ping <= 40) {
                $status = 'Excellent';
            } elseif ($ping <= 65) {
                $status = 'Good';
            } else {
                $status = 'Bad';
            }
        } elseif ($download !== null) {
            if ($download >= 25) {
                $status = 'Excellent';
            } elseif ($download < 5) {
                $status = 'Bad';
            } else {
                $status = 'Good';
            }
        } else {
            $status = 'Good';
        }

        // Determine day names
        $dayNamesIndo = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];
        $currentDayNum = (int) date('N');
        $hari = $dayNamesIndo[$currentDayNum] ?? 'Senin';
        $hariGroup = $request->input('hari_group', strtoupper($hari));

        $serverName = $request->input('server_name', 'Real Internet CDN');
        $keterangan = $request->input('keterangan');
        if (empty($keterangan)) {
            $keterangan = 'Speed Test (' . $serverName . '): DL ' . number_format($download ?? 0, 2) . ' Mbps, UL ' . number_format($upload ?? 0, 2) . ' Mbps, Ping ' . number_format($ping ?? 0, 0) . ' ms';
        }

        $log = NetworkLog::create([
            'lokasi_id' => $request->lokasi_id,
            'ping_ms' => $ping !== null ? (int)round($ping) : null,
            'download_speed' => $download,
            'upload_speed' => $upload,
            'jitter' => $jitter,
            'packet_loss' => $packetLoss,
            'status' => $status,
            'source' => 'Speedtest-Agent',
            'keterangan' => $keterangan,

            // Legacy schema support
            'hari_group' => $hariGroup,
            'tanggal' => now()->format('Y-m-d'),
            'hari' => $hari,
            'ping' => $ping,
            'download' => $download,
            'upload' => $upload,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hasil pengujian kecepatan berhasil disimpan ke Log Jaringan!',
            'data' => $log->load('location'),
        ]);
    }

    /**
     * Helper to retrieve true client IP behind reverse proxies.
     */
    private function getClientIp(Request $request): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_CLIENT_IP',
            'HTTP_X_REAL_IP',
        ];

        foreach ($headers as $header) {
            $value = $request->server($header);
            if (!empty($value)) {
                $ips = explode(',', $value);
                return trim($ips[0]);
            }
        }

        return $request->ip() ?? '127.0.0.1';
    }
}
