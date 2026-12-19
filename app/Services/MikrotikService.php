<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class MikrotikService
{
    /**
     * Get a connected RouterosAPI instance.
     *
     * @return RouterosAPI|null Connected instance or null on failure
     */
    protected function getConnectedApi(): ?RouterosAPI
    {
        $host = config('mikrotik.host');
        $user = config('mikrotik.user');
        $pass = config('mikrotik.pass');
        $port = config('mikrotik.port', 8728);
        $timeout = config('mikrotik.timeout', 3);

        if (empty($host) || empty($user)) {
            Log::warning('MikroTik API configuration is incomplete.');
            return null;
        }

        try {
            $api = new RouterosAPI();
            $api->port = (int) $port;
            $api->timeout = (int) $timeout;
            // Limit connection attempts to 1 for real-time operations to avoid long blocking calls
            $api->attempts = 1;

            if ($api->connect($host, $user, $pass)) {
                return $api;
            }

            Log::error("Failed to connect to MikroTik Router at {$host}:{$port} - Connection Refused/Timeout");
        } catch (\Exception $e) {
            Log::error("MikroTik Connection Exception: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Get the count of active clients in the lease table matching a subnet or segment of IP.
     *
     * @param string $ipSubnet Segment to match (e.g. "172.16.121.30" or "172.16.121.")
     * @return int
     */
    public function getConnectedClientsPerSubnet(string $ipSubnet): int
    {
        $api = $this->getConnectedApi();
        if (!$api) {
            return 0;
        }

        try {
            // Normalize subnet prefix: extract first 3 octets.
            // E.g., "172.16.121.30" becomes "172.16.121."
            $octets = explode('.', $ipSubnet);
            if (count($octets) >= 3) {
                $prefix = $octets[0] . '.' . $octets[1] . '.' . $octets[2] . '.';
            } else {
                $prefix = $ipSubnet;
            }

            // Fetch bound leases
            $api->write('/ip/dhcp-server/lease/print', false);
            $api->write('?status=bound');
            $leases = $api->read();
            $api->disconnect();

            if (!is_array($leases)) {
                return 0;
            }

            $count = 0;
            foreach ($leases as $lease) {
                if (isset($lease['address']) && str_starts_with($lease['address'], $prefix)) {
                    $count++;
                }
            }

            return $count;
        } catch (\Exception $e) {
            Log::error("MikroTik lease fetch error: " . $e->getMessage());
        }

        return 0;
    }

    /**
     * Get router system resources (CPU, Memory, Uptime).
     *
     * @return array
     */
    public function getRouterResources(): array
    {
        $fallback = [
            'cpu_load' => 0,
            'total_memory' => 0,
            'free_memory' => 0,
            'memory_usage' => 0,
            'uptime' => 'Offline',
        ];

        $api = $this->getConnectedApi();
        if (!$api) {
            return $fallback;
        }

        try {
            $api->write('/system/resource/print');
            $resources = $api->read();
            $api->disconnect();

            if (is_array($resources) && isset($resources[0])) {
                $res = $resources[0];
                $cpuLoad = isset($res['cpu-load']) ? (int) $res['cpu-load'] : 0;
                $totalMem = isset($res['total-memory']) ? (int) $res['total-memory'] : 0;
                $freeMem = isset($res['free-memory']) ? (int) $res['free-memory'] : 0;
                $usedMem = $totalMem - $freeMem;

                $memUsage = $totalMem > 0 ? ($usedMem / $totalMem) * 100 : 0;
                $uptime = $res['uptime'] ?? 'Unknown';

                return [
                    'cpu_load' => $cpuLoad,
                    'total_memory' => $totalMem,
                    'free_memory' => $freeMem,
                    'memory_usage' => round($memUsage, 1),
                    'uptime' => $uptime,
                ];
            }
        } catch (\Exception $e) {
            Log::error("MikroTik system resource fetch error: " . $e->getMessage());
        }

        return $fallback;
    }

    /**
     * Get real-time traffic statistics for a specific interface.
     *
     * @param string $interfaceName
     * @return array [rx_rate_bps, tx_rate_bps] or [0, 0] on failure
     */
    public function getInterfaceTraffic(string $interfaceName): array
    {
        $fallback = [
            'rx_rate_bps' => 0,
            'tx_rate_bps' => 0,
        ];

        $api = $this->getConnectedApi();
        if (!$api) {
            return $fallback;
        }

        try {
            $api->write('/interface/monitor-traffic', false);
            $api->write('=interface=' . $interfaceName, false);
            $api->write('=once=');
            $response = $api->read();
            $api->disconnect();

            if (is_array($response) && isset($response[0])) {
                $stats = $response[0];
                // rx-bits-per-second and tx-bits-per-second are returned by monitor-traffic
                $rx = isset($stats['rx-bits-per-second']) ? (int) $stats['rx-bits-per-second'] : 0;
                $tx = isset($stats['tx-bits-per-second']) ? (int) $stats['tx-bits-per-second'] : 0;

                return [
                    'rx_rate_bps' => $rx,
                    'tx_rate_bps' => $tx,
                ];
            }
        } catch (\Exception $e) {
            Log::error("MikroTik interface traffic fetch error: " . $e->getMessage());
        }

        return $fallback;
    }

    /**
     * Get all VLAN interfaces, their traffic rates, and active client count (via ARP table).
     *
     * @return array
     */
    public function getVlanResources(): array
    {
        $api = $this->getConnectedApi();
        if (!$api) {
            return [];
        }

        try {
            // 1. Fetch all VLANs configurations
            $vlans = $api->comm('/interface/vlan/print');
            if (!is_array($vlans) || empty($vlans)) {
                $api->disconnect();
                return [];
            }

            // 2. Fetch ARP list to count active clients per interface
            // We only count entries with a MAC Address (meaning a physical client is connected and active)
            $arpList = $api->comm('/ip/arp/print');
            $clientCounts = [];
            if (is_array($arpList)) {
                foreach ($arpList as $arp) {
                    if (isset($arp['interface']) && isset($arp['mac-address']) && !empty($arp['mac-address'])) {
                        $iface = $arp['interface'];
                        $clientCounts[$iface] = ($clientCounts[$iface] ?? 0) + 1;
                    }
                }
            }

            // 3. Monitor traffic for all VLANs in one query
            $vlanNames = [];
            foreach ($vlans as $v) {
                if (isset($v['name'])) {
                    $vlanNames[] = $v['name'];
                }
            }

            $trafficData = [];
            if (!empty($vlanNames)) {
                $interfaceList = implode(',', $vlanNames);
                $trafficResponse = $api->comm('/interface/monitor-traffic', [
                    'interface' => $interfaceList,
                    'once' => 'true'
                ]);

                if (is_array($trafficResponse)) {
                    foreach ($trafficResponse as $t) {
                        if (isset($t['name'])) {
                            $trafficData[$t['name']] = [
                                'rx' => isset($t['rx-bits-per-second']) ? (int) $t['rx-bits-per-second'] : 0,
                                'tx' => isset($t['tx-bits-per-second']) ? (int) $t['tx-bits-per-second'] : 0,
                            ];
                        }
                    }
                }
            }

            $api->disconnect();

            // 4. Map the collected metrics
            $result = [];
            foreach ($vlans as $v) {
                $name = $v['name'];
                $vlanId = $v['vlan-id'] ?? '-';
                $parentInterface = $v['interface'] ?? '-';
                $activeClients = $clientCounts[$name] ?? 0;
                $rx = $trafficData[$name]['rx'] ?? 0;
                $tx = $trafficData[$name]['tx'] ?? 0;

                $result[] = [
                    'name' => $name,
                    'vlan_id' => $vlanId,
                    'parent' => $parentInterface,
                    'active_clients' => $activeClients,
                    'rx' => $rx,
                    'tx' => $tx,
                    'formatted_rx' => $this->formatBitsPerSecond($rx),
                    'formatted_tx' => $this->formatBitsPerSecond($tx),
                ];
            }

            // Sort VLANs by name or VLAN ID numerically if possible
            usort($result, function ($a, $b) {
                return strnatcasecmp($a['name'], $b['name']);
            });

            return $result;
        } catch (\Exception $e) {
            Log::error("MikroTik VLAN resources fetch error: " . $e->getMessage());
        }

        return [];
    }

    /**
     * Format bits per second to human readable string.
     */
    protected function formatBitsPerSecond(int $bps): string
    {
        if ($bps >= 1000000) {
            return round($bps / 1000000, 2) . ' Mbps';
        } elseif ($bps >= 1000) {
            return round($bps / 1000, 1) . ' Kbps';
        } else {
            return $bps . ' bps';
        }
    }
}

