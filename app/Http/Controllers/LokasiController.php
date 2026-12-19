<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\NetworkLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class LokasiController extends Controller
{
    public function index()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
        $locations = Location::withCount('networkLogs')->get();
        return view('locations.index', compact('locations'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
        $request->validate([
            'nama_lokasi' => 'required|string|max:255|unique:lokasi,nama_lokasi',
            'gedung' => 'nullable|string',
            'lantai' => 'nullable|integer',
            'ip_address' => 'nullable|string',
            'mac_address' => 'nullable|string',
        ], [
            'nama_lokasi.unique' => 'Nama lokasi sudah terdaftar.',
            'nama_lokasi.required' => 'Nama lokasi wajib diisi.',
        ]);

        Location::create([
            'nama_lokasi' => $request->nama_lokasi,
            'gedung' => $request->input('gedung', 'Gedung Utama'),
            'lantai' => $request->input('lantai', 1),
            'ip_address' => $request->input('ip_address', '172.16.121.1'),
            'mac_address' => $request->input('mac_address', ''),
            'is_monitored' => true,
        ]);

        return redirect()->back()->with('success', 'Lokasi baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
        $location = Location::findOrFail($id);
        $location->delete();

        return redirect()->back()->with('success', 'Lokasi berhasil dihapus!');
    }

    /**
     * Synchronize Ruijie AP table from raw copied text.
     */
    public function syncRuijiePaste(Request $request)
    {
        $text = $request->input('ruijie_data');
        if (empty($text)) {
            return redirect()->back()->with('error', 'Data tempel tidak boleh kosong.');
        }

        $lines = explode("\n", $text);
        $updatedCount = 0;

        foreach ($lines as $line) {
            $lineTrim = trim($line);
            if (empty($lineTrim)) continue;
            // Skip table header
            if (stripos($lineTrim, 'Config Status') !== false || stripos($lineTrim, 'MGMT IP') !== false) {
                continue;
            }

            // Match Management IP (172.16.x.x or 192.168.x.x or 10.x.x.x)
            if (preg_match('/(172\.16\.\d{1,3}\.\d{1,3}|192\.168\.\d{1,3}\.\d{1,3}|10\.\d{1,3}\.\d{1,3}\.\d{1,3})/', $lineTrim, $ipMatch)) {
                $mgmtIp = $ipMatch[1];
                
                // Match MAC Address (dot notation 9c2b.a671.5db4 or colon notation 9c:2b:a6:71:5d:b4)
                $macRaw = '';
                $macColon = '';
                if (preg_match('/([0-9a-fA-F]{4}\.[0-9a-fA-F]{4}\.[0-9a-fA-F]{4}|[0-9a-fA-F]{2}[:-][0-9a-fA-F]{2}[:-][0-9a-fA-F]{2}[:-][0-9a-fA-F]{2}[:-][0-9a-fA-F]{2}[:-][0-9a-fA-F]{2})/i', $lineTrim, $macMatch)) {
                    $macRaw = $macMatch[1];
                    // Normalize to standard colon notation
                    $cleanHex = preg_replace('/[^0-9a-fA-F]/', '', $macRaw);
                    if (strlen($cleanHex) === 12) {
                        $macColon = implode(':', str_split($cleanHex, 2));
                    } else {
                        $macColon = $macRaw;
                    }
                }

                // Extract tokens to find Alias, Status, and Clients
                $parts = preg_split('/\s+/', $lineTrim);
                $ipIndex = array_search($mgmtIp, $parts);

                $alias = '';
                $clients = 0;
                $isOnline = (stripos($lineTrim, 'Offline') === false);

                if ($ipIndex !== false) {
                    // Alias is usually the token right before MGMT IP
                    if ($ipIndex >= 1) {
                        $alias = $parts[$ipIndex - 1];
                    }

                    // Clients count is typically 2 tokens after MGMT IP (after Egress IP) or next token
                    for ($i = $ipIndex + 1; $i < count($parts); $i++) {
                        $token = trim($parts[$i]);
                        if ($token === '-') {
                            $clients = 0;
                            break;
                        } elseif (is_numeric($token)) {
                            $clients = (int) $token;
                            break;
                        }
                    }
                }

                if (empty($alias) && !empty($macColon)) {
                    $alias = 'AP-' . substr($cleanHex, -4);
                }

                if (!empty($alias)) {
                    // Find or create Location
                    $location = Location::where('nama_lokasi', $alias)
                        ->orWhere('ip_address', $mgmtIp)
                        ->orWhere('mac_address', $macColon)
                        ->orWhere('mac_address', $macRaw)
                        ->first();

                    // Infer Building & Floor from Alias
                    $gedung = 'Gedung Utama';
                    $lantai = 1;
                    if (preg_match('/^B(\d)(\d\d)/i', $alias, $bMatch)) {
                        $gedung = 'Gedung B';
                        $lantai = (int) $bMatch[1];
                    } elseif (preg_match('/Aula-B/i', $alias)) {
                        $gedung = 'Gedung B';
                        $lantai = 1;
                    } elseif (preg_match('/Lt(\d)/i', $alias, $ltMatch)) {
                        $lantai = (int) $ltMatch[1];
                    } elseif (preg_match('/PERPUS/i', $alias)) {
                        $gedung = 'Gedung Perpustakaan';
                        $lantai = 2;
                    } elseif (preg_match('/Outdoor/i', $alias)) {
                        $gedung = 'Luar Ruangan';
                        $lantai = 1;
                    } elseif (preg_match('/AKADEMIK/i', $alias)) {
                        $gedung = 'Gedung B';
                        $lantai = 2;
                    }

                    if (!$location) {
                        $location = Location::create([
                            'nama_lokasi' => $alias,
                            'gedung' => $gedung,
                            'lantai' => $lantai,
                            'ip_address' => $mgmtIp,
                            'mac_address' => $macColon ?: $macRaw,
                            'is_monitored' => true,
                        ]);
                    } else {
                        $location->update([
                            'nama_lokasi' => $alias,
                            'ip_address' => $mgmtIp,
                            'mac_address' => $macColon ?: $location->mac_address,
                            'is_monitored' => true,
                        ]);
                    }

                    $status = $isOnline ? 'Excellent' : 'Bad';

                    // Save to Cache & latest log
                    Cache::put("location_clients_{$location->id}", $clients, now()->addDays(7));
                    Cache::put("location_status_{$location->id}", $status, now()->addDays(7));

                    NetworkLog::create([
                        'lokasi_id' => $location->id,
                        'ping_ms' => $isOnline ? 2 : null,
                        'download_speed' => $isOnline ? 50.0 : null,
                        'upload_speed' => $isOnline ? 50.0 : null,
                        'jitter' => 0.5,
                        'packet_loss' => $isOnline ? 0.0 : 100.0,
                        'status' => $status,
                        'source' => 'Ruijie Sync',
                        'keterangan' => "Synchronized from Ruijie Cloud Portal (Clients: {$clients})",
                        'hari_group' => 'SENIN',
                        'tanggal' => now()->format('Y-m-d'),
                        'hari' => 'Senin',
                        'ping' => $isOnline ? 2 : null,
                        'download' => $isOnline ? 50.0 : null,
                        'upload' => $isOnline ? 50.0 : null,
                    ]);

                    $updatedCount++;
                }
            }
        }

        return redirect()->back()->with('success', "Berhasil menyinkronkan {$updatedCount} perangkat Access Point dari Ruijie Cloud!");
    }
}
