<?php

namespace Tests\RateLimit;

use RouterLichi\RateLimit\FileStorage;
use PHPUnit\Framework\TestCase;

class FileStorageTest extends TestCase
{
    private FileStorage $storage;
    private string $testIp = '127.0.0.1';
    private string $storagePath;

    protected function setUp(): void
    {
        $this->storagePath = sys_get_temp_dir() . '/rate_limit_test';
        $this->storage = new FileStorage($this->storagePath);

        // Очищаем тестовую директорию
        array_map('unlink', glob($this->storagePath . '/*'));
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->storagePath . '/*'));
        rmdir($this->storagePath);
    }

    public function testInitialCountIsZero()
    {
        $this->assertEquals(0, $this->storage->getCount($this->testIp, 60));
    }

    public function testIncrementCount()
    {
        $this->storage->increment($this->testIp, 60);
        $this->assertEquals(1, $this->storage->getCount($this->testIp, 60));
    }

    public function testWindowExpiration()
    {
        $this->storage->increment($this->testIp, 1);

        sleep(2);

        $this->assertEquals(0, $this->storage->getCount($this->testIp, 1));
    }

    public function testMultipleIncrements()
    {
        for ($i = 0; $i < 5; $i++) {
            $this->storage->increment($this->testIp, 60);
        }

        $this->assertEquals(5, $this->storage->getCount($this->testIp, 60));
    }
}