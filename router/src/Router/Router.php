<?php
namespace RouterLichi\Router;

class Router {
    private $routes = [];

    public function addRoute(string $method, string $pattern, callable $handler, array $middlewares = []): void {
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'parts' => explode('/', trim($pattern, '/')),
            'handler' => $handler,
            'middlewares' => $middlewares
        ];
    }

    public function dispatch(string $method, string $uri, array $params = []) {
        $uriParts = explode('/', trim($uri, '/'));

        foreach ($this->routes as $route) {
            if ($this->matchRoute($route, $method, $uriParts)) {
                return $this->executeHandler($route, $params, $uriParts);
            }
        }

        throw new \Exception('Route not found', 404);
    }

    private function matchRoute(array $route, string $method, array $uriParts): bool {
        if ($route['method'] !== $method) return false;
        if (count($route['parts']) !== count($uriParts)) return false;

        foreach ($route['parts'] as $i => $part) {
            if (!str_starts_with($part, '{') && $part !== $uriParts[$i]) {
                return false;
            }
        }

        return true;
    }

    private function executeHandler(array $route, array $params, array $uriParts) {
        foreach ($route['parts'] as $i => $part) {
            if (str_starts_with($part, '{')) {
                $paramName = substr($part, 1, -1);
                $params[$paramName] = $uriParts[$i];
            }
        }

        $handler = $route['handler'];
        foreach (array_reverse($route['middlewares']) as $middleware) {
            $handler = $middleware($handler);
        }

        $result = $handler($params);
        return is_array($result) ? json_encode($result) : $result;
    }
}