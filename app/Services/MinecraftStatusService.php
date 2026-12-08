<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class MinecraftStatusService
{
    public function getStatus(bool $useCache = true): array
    {
        $owner = config('portfolio.owner', []);
        $serverIp = (string) ($owner['server_ip'] ?? 'lokakalanetwork.my.id');
        $bedrockPort = (string) ($owner['bedrock_port'] ?? '19132');

        $fetcher = fn (): array => $this->queryEndpoints($serverIp, $bedrockPort);

        if (! $useCache) {
            return $fetcher();
        }

        return Cache::remember('lokakala_mc_status', 20, $fetcher);
    }

    private function queryEndpoints(string $serverIp, string $bedrockPort): array
    {
        $storeStatus = $this->fetchFromStoreApi($serverIp, $bedrockPort);
        if ($storeStatus !== null) {
            return $storeStatus;
        }

        $publicStatus = $this->fetchFromMcSrvStat($serverIp, $bedrockPort);
        if ($publicStatus !== null) {
            return $publicStatus;
        }

        return [
            'online' => false,
            'reachable' => false,
            'ip' => $serverIp,
            'bedrock_port' => $bedrockPort,
            'players' => [
                'online' => null,
                'max' => null,
                'list' => [],
            ],
            'motd' => 'LokaKala Network (Java & Bedrock 1.20 - 1.21.x)',
            'status_label' => 'Status server sedang tidak dapat dijangkau',
            'source' => 'unavailable',
        ];
    }

    private function fetchFromStoreApi(string $serverIp, string $bedrockPort): ?array
    {
        try {
            $endpoint = (string) config('portfolio.local_status_url', '');
            if ($endpoint === '') {
                $endpoint = "https://{$serverIp}/api/server-status";
            }

            $response = Http::timeout(3)
                ->acceptJson()
                ->get($endpoint);

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();
            if (! is_array($data) || ! array_key_exists('online', $data)) {
                return null;
            }

            $online = (bool) $data['online'];
            $players = is_array($data['players'] ?? null) ? $data['players'] : [];

            return [
                'online' => $online,
                'reachable' => true,
                'ip' => $serverIp,
                'bedrock_port' => $bedrockPort,
                'players' => [
                    'online' => $online ? (int) ($players['online'] ?? 0) : null,
                    'max' => $online ? (int) ($players['max'] ?? 0) : null,
                    'list' => $online && is_array($players['list'] ?? null) ? array_values($players['list']) : [],
                ],
                'motd' => (string) ($data['motd'] ?? 'LokaKala Network - Survival & Multi-Mode'),
                'status_label' => $online ? 'Server Online' : 'Server sedang sinkronisasi',
                'source' => 'lokakala-store-api',
            ];
        } catch (Throwable) {
            return null;
        }
    }

    private function fetchFromMcSrvStat(string $serverIp, string $bedrockPort): ?array
    {
        try {
            $response = Http::timeout(3)
                ->acceptJson()
                ->get("https://api.mcsrvstat.us/3/{$serverIp}");

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();
            if (! is_array($data) || ! array_key_exists('online', $data)) {
                return null;
            }

            $online = (bool) $data['online'];
            $players = is_array($data['players'] ?? null) ? $data['players'] : [];
            $rawList = is_array($players['list'] ?? null) ? $players['list'] : [];
            $playerNames = array_values(array_filter(array_map(function ($entry): ?string {
                if (is_string($entry)) {
                    return $entry;
                }
                if (is_array($entry) && isset($entry['name'])) {
                    return (string) $entry['name'];
                }

                return null;
            }, $rawList)));

            $motdClean = $data['motd']['clean'][0] ?? 'LokaKala Network';

            return [
                'online' => $online,
                'reachable' => true,
                'ip' => $serverIp,
                'bedrock_port' => $bedrockPort,
                'players' => [
                    'online' => $online ? (int) ($players['online'] ?? 0) : null,
                    'max' => $online ? (int) ($players['max'] ?? 0) : null,
                    'list' => $online ? $playerNames : [],
                ],
                'motd' => (string) $motdClean,
                'status_label' => $online ? 'Server Online' : 'Server Offline',
                'source' => 'mcsrvstat',
            ];
        } catch (Throwable) {
            return null;
        }
    }
}
