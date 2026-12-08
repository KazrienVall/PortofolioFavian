<?php

namespace App\Services;

use App\Models\Inquiry;
use Illuminate\Support\Str;
use RuntimeException;

class InquiryStorageService
{
    public function store(array $payload, ?string $ipAddress = null): array
    {
        $referenceCode = 'LKK-INQ-'.strtoupper(Str::random(6));
        $record = [
            'reference_code' => $referenceCode,
            'name' => $payload['name'],
            'email' => $payload['email'],
            'minecraft_ign' => $payload['minecraft_ign'] ?? null,
            'subject' => $payload['subject'],
            'message' => $payload['message'],
            'ip_address' => $ipAddress,
            'created_at' => now()->toIso8601String(),
        ];

        $driver = (string) config('portfolio.storage_driver', 'file');

        if ($driver === 'database') {
            $inquiry = Inquiry::query()->create([
                'reference_code' => $record['reference_code'],
                'name' => $record['name'],
                'email' => $record['email'],
                'minecraft_ign' => $record['minecraft_ign'],
                'subject' => $record['subject'],
                'message' => $record['message'],
                'ip_address' => $record['ip_address'],
            ]);

            $record['created_at'] = $inquiry->created_at?->toIso8601String() ?? $record['created_at'];

            return $record;
        }

        $this->appendToJsonFile($record);

        return $record;
    }

    public function storagePath(): string
    {
        $configured = (string) config('portfolio.inquiry_storage_path', '');
        if ($configured !== '') {
            return $configured;
        }

        return storage_path('app/private/inquiries.json');
    }

    public function allStoredFromFile(): array
    {
        $path = $this->storagePath();
        if (! is_file($path)) {
            return [];
        }

        $raw = file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function appendToJsonFile(array $record): void
    {
        $path = $this->storagePath();
        $directory = dirname($path);

        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException("Gagal membuat direktori penyimpanan pesan: {$directory}");
        }

        $handle = fopen($path, 'c+');
        if ($handle === false) {
            throw new RuntimeException("Gagal membuka berkas penyimpanan pesan: {$path}");
        }

        try {
            if (! flock($handle, LOCK_EX)) {
                throw new RuntimeException('Gagal mengunci berkas penyimpanan pesan.');
            }

            $contents = stream_get_contents($handle);
            $items = [];
            if (is_string($contents) && trim($contents) !== '') {
                $decoded = json_decode($contents, true);
                if (is_array($decoded)) {
                    $items = $decoded;
                }
            }

            $items[] = $record;

            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            fflush($handle);
            flock($handle, LOCK_UN);
        } finally {
            fclose($handle);
        }
    }
}
