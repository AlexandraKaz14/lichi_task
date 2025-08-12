<?php
namespace Tests\Router;

use RouterLichi\Router\Router;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    private Router $router;

    protected function setUp(): void
    {
        $this->router = new Router();
    }

    public function testBasicRouting()
    {
        $this->router->addRoute('GET', '/test', fn() => 'test response');

        $result = $this->router->dispatch('GET', '/test');
        $this->assertEquals('test response', $result);
    }

    public function testRouteNotFound()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionCode(404);

        $this->router->dispatch('GET', '/nonexistent');
    }

    public function testMethodNotAllowed()
    {
        $this->router->addRoute('POST', '/test', fn() => 'post response');

        $this->expectException(\Exception::class);
        $this->expectExceptionCode(404);

        $this->router->dispatch('GET', '/test');
    }

    public function testMiddlewareExecution()
    {
        $middleware = fn($next) => fn() => 'before-' . $next() . '-after';

        $this->router->addRoute(
            'GET',
            '/middleware',
            fn() => 'handler',
            [$middleware]
        );

        $result = $this->router->dispatch('GET', '/middleware');
        $this->assertEquals('before-handler-after', $result);
    }
}