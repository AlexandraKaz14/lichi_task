<?php
namespace Tests\RateLimit;

use RouterLichi\RateLimit\Middleware;
use RouterLichi\RateLimit\FileStorage;
use PHPUnit\Framework\TestCase;

class MiddlewareTest extends TestCase
{
    private string $testIp = '127.0.0.1';

    public function testAllowsRequestsUnderLimit()
    {
        $storage = $this->createMock(FileStorage::class);
        $storage->method('getCount')->willReturn(5);

        $middleware = new Middleware($storage, 10, 60);
        $handler = $middleware(fn() => 'success');

        $this->assertEquals('success', $handler());
    }

    public function testBlocksRequestsOverLimit()
    {
        $storage = $this->createMock(FileStorage::class);
        $storage->method('getCount')->willReturn(10);

        $middleware = new Middleware($storage, 10, 60);
        $handler = $middleware(fn() => 'success');

        ob_start();
        $result = $handler();
        $output = ob_get_clean();

        $this->assertEquals('{"error":"Rate limit exceeded"}', $result);
    }

    public function testIncrementsCounter()
    {
        $storage = $this->createMock(FileStorage::class);
        $storage->expects($this->once())
            ->method('increment')
            ->with($this->testIp, 60);

        $_SERVER['REMOTE_ADDR'] = $this->testIp;

        $middleware = new Middleware($storage);
        $handler = $middleware(fn() => 'success');
        $handler();
    }
}