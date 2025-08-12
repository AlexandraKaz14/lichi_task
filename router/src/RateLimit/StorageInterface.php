<?php
namespace RouterLichi\RateLimit;

interface StorageInterface
{
    public function getCount(string $ip, int $window): int;
    public function increment(string $ip, int $window): void;
}