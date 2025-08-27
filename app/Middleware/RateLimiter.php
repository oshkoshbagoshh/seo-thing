<?php
namespace App\Middleware;

class RateLimiter
{
    private string $storageDir;
    private int $limit;
    private int $windowSeconds;

    public function __construct(int $limit = 60, int $windowSeconds = 60)
    {
        $this->limit = $limit;
        $this->windowSeconds = $windowSeconds;
        $this->storageDir = dirname(__DIR__, 2) . '/storage/ratelimiter';
        if (!is_dir($this->storageDir)) {
            @mkdir($this->storageDir, 0775, true);
        }
    }

    private function keyFile(string $key): string
    {
        $safe = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $key);
        return $this->storageDir . '/' . $safe . '.json';
    }

    public function allow(string $key): bool
    {
        $file = $this->keyFile($key);
        $now = time();
        $windowStart = $now - $this->windowSeconds;
        $data = ['hits' => []];
        if (is_file($file)) {
            $raw = @file_get_contents($file);
            if ($raw !== false) {
                $tmp = json_decode($raw, true);
                if (is_array($tmp) && isset($tmp['hits']) && is_array($tmp['hits'])) {
                    $data = $tmp;
                }
            }
        }
        // prune old
        $data['hits'] = array_values(array_filter($data['hits'], static fn($ts) => (int)$ts >= $windowStart));
        if (count($data['hits']) >= $this->limit) {
            return false;
        }
        $data['hits'][] = $now;
        @file_put_contents($file, json_encode($data));
        return true;
    }

    public static function clientKey(): string
    {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'ua';
        return sha1($ip . '|' . $ua);
    }
}
