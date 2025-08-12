<?php
namespace RouterLichi\RateLimit;

class RedisStorage implements StorageInterface
{
    private \Redis $redis;
    private string $prefix;

    public function __construct(\Redis $redis, string $prefix = 'rate_limit:')
    {
        $this->redis = $redis;
        $this->prefix = $prefix;
    }
    public function increment(string $ip, int $window): void
    {
        $key = $this->prefix . $ip;
        $now = microtime(true);

        $this->redis->zAdd($key, $now, $now);
        $this->redis->expire($key, $window);
    }

    public function getCount(string $ip, int $window): int
    {
        $key = $this->prefix . $ip;
        $now = time();
        $cutoff = $now - $window;
        $this->redis->zRemRangeByScore($key, 0, $cutoff);

        return $this->redis->zCount($key, $cutoff, $now);
    }

}