<?php
require __DIR__ . '/../vendor/autoload.php';

use RouterLichi\Router\Router;
use RouterLichi\RateLimit\FileStorage;
use RouterLichi\RateLimit\Middleware as RateLimitMiddleware;

// Вариант с файловым хранилищем
$storage = new FileStorage();

// Или вариант с Redis:
// $redis = new \Redis();
// $redis->connect('127.0.0.1');
// $storage = new RedisStorage($redis);

$rateLimiter = new RateLimitMiddleware($storage, 10, 60);

$router = new Router();

// Маршруты
$router->addRoute('GET', '/categories', function() {
    return ['categories' => ['Electronics', 'Books', 'Clothing']];
});

$router->addRoute('PUT', '/newsletter/subscribe', function() {
    $email = $_POST['email'] ?? 'unknown';
    return ['status' => 'subscribed', 'email' => $email];
}, [$rateLimiter]);

$router->addRoute('GET', '/categories/{category}/products', function($params) {
    return [
        'category' => $params['category'],
        'products' => [
            ['id' => 1, 'name' => 'Product 1'],
            ['id' => 2, 'name' => 'Product 2']
        ]
    ];
});

// Обработка запроса
try {
    $method = $_SERVER['REQUEST_METHOD'];
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $response = $router->dispatch($method, $uri);
    header('Content-Type: application/json');
    echo json_encode($response);
} catch (\Exception $e) {
    header('HTTP/1.1 ' . $e->getCode());
    echo json_encode(['error' => $e->getMessage()]);
}

