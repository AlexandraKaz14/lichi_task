<?php
namespace RouterLichi\RateLimit;

class FileStorage implements StorageInterface
{
    private string $storagePath;

    public function __construct(?string $storagePath = null)
    {
        $this->storagePath = $storagePath ?? sys_get_temp_dir() . '/rate_limit';
        if (!file_exists($this->storagePath)) {
            mkdir($this->storagePath, 0777, true);
        }
    }

    public function getCount(string $ip, int $window): int
    {
        $file = $this->getFilePath($ip);
        if (!file_exists($file)) {
            return 0;
        }

        $data = json_decode(file_get_contents($file), true) ?? [];
        $now = time();
        $count = 0;

        foreach ($data as $timestamp) {
            if ($now - $timestamp <= $window) {
                $count++;
            }
        }

        return $count;
    }

    public function increment(string $ip, int $window): void
    {
        $file = $this->getFilePath($ip);
        $data = [];

        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true) ?? [];
        }

        $now = time();
        $data[] = $now;

        // Удаляем старые записи
        $data = array_filter($data, fn($t) => $now - $t <= $window);

        file_put_contents($file, json_encode($data));
    }

    private function getFilePath(string $ip): string
    {
        $safeIp = preg_replace('/[^a-zA-Z0-9\.]/', '_', $ip);
        return $this->storagePath . '/' . $safeIp . '.json';
    }
}