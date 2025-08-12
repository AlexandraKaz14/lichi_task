<?php
namespace RouterLichi\RateLimit;

class Middleware
{
    private StorageInterface $storage;
    private int $limit;
    private int $window;

    public function __construct(
        StorageInterface $storage,
        int $limit = 10,
        int $window = 60
    ) {
        $this->storage = $storage;
        $this->limit = $limit;
        $this->window = $window;
    }

    public function __invoke(callable $next): callable
    {
        return function () use ($next) {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            $count = $this->storage->getCount($ip, $this->window);

            if ($count >= $this->limit) {
                return json_encode(['error' => 'Rate limit exceeded']);
            }

            $this->storage->increment($ip, $this->window);
            return $next();
        };
    }
}