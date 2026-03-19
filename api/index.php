<?php
require_once __DIR__ . '/config.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim(str_replace('/api', '', $uri), '/');
$method = $_SERVER['REQUEST_METHOD'];

// 라우팅
$routes = [
    'POST /auth/login'     => 'auth/login.php',
    'POST /auth/register'  => 'auth/register.php',
    'GET /books/search'    => 'books/search.php',
    'POST /books'          => 'books/create.php',
    'GET /readings'        => 'readings/index.php',
    'POST /readings'       => 'readings/create.php',
    'GET /readings/stats'  => 'readings/stats.php',
    'POST /upload/photo'   => 'upload/photo.php',
    'GET /children'        => 'auth/children.php',
    'POST /children'       => 'auth/children.php',
];

$key = "$method $uri";

if (isset($routes[$key])) {
    require __DIR__ . '/' . $routes[$key];
} else {
    jsonError('Not Found', 404);
}
