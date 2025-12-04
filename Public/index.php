<?php
spl_autoload_register(function($c){
    $p = __DIR__ . '/../';  // Mengarah ke root project
    $c = str_replace('\\', '/', $c);
    $file = $p . $c . '.php';
    if(file_exists($file)) {
        require $file;
    }
});
$cfg = require __DIR__ .'/../Config/env.php';

use Src\Helpers\Response;
use Src\Middlewares\CorsMiddleware;

CorsMiddleware::handle($cfg);
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$uri = strtok($_SERVER['REQUEST_URI'], '?');
$base = trim(dirname($_SERVER['SCRIPT_NAME']), '/');
$path = '/' . trim(str_replace($base, '', $uri), '/');

// Support for method override (for PUT/DELETE via POST)
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'POST') {
    // Check for _method parameter in body
    $input = json_decode(file_get_contents('php://input'), true);
    if (isset($input['_method'])) {
        $method = strtoupper($input['_method']);
    }
    // Check for X-HTTP-Method-Override header
    if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
        $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
    }
}

// Debug endpoint - REMOVE IN PRODUCTION!
if ($path === '/api/v1/debug') {
    $rawInput = file_get_contents('php://input');
    Response::json([
        'success' => true,
        'debug' => [
            'method' => $method,
            'path' => $path,
            'raw_input' => $rawInput,
            'parsed_json' => json_decode($rawInput, true),
            'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'not set',
            'request_method' => $_SERVER['REQUEST_METHOD'],
            'headers' => getallheaders(),
            'post' => $_POST,
            'get' => $_GET
        ]
    ]);
}

$routes = [
    ['GET', '/api/v1/health', 'Src\Controllers\HealthController@show'],
    ['POST', '/api/v1/auth/login', 'Src\Controllers\AuthController@login'],
    ['GET', '/api/v1/users', 'Src\Controllers\UserController@index'],
    ['GET', '/api/v1/users/{id}', 'Src\Controllers\UserController@show'],
    ['POST', '/api/v1/users', 'Src\Controllers\UserController@store'],
    ['PUT', '/api/v1/users/{id}', 'Src\Controllers\UserController@update'],
    ['DELETE', '/api/v1/users/{id}', 'Src\Controllers\UserController@destroy'],
    ['POST', '/api/v1/upload', 'Src\Controllers\UploadController@store'],
    ['GET', '/api/v1/version', 'Src\Controllers\VersionController@show'],
];

function matchRoute($routes, $method, $path)
{
    foreach ($routes as $route) {
        [$routeMethod, $routePath, $handler] = $route;
        
        if ($routeMethod !== $method) {
            continue;
        }
        
        $regex = preg_replace('#\{[^/]+\}#', '([\\w-]+)', $routePath);
        if (preg_match('#^' . $regex . '$#', $path, $match)) {
            array_shift($match);
            return [$handler, $match];
        }
    }
    return [null, null];
}

[$handler, $params] = matchRoute($routes, $method, $path);
if (!$handler) {
    Response::jsonError(404, 'Route not found');
}

[$class, $action] = explode('@', $handler);
if (!method_exists($class, $action)) {
    Response::jsonError(405, 'Method not allowed');
}

$controller = new $class($cfg);
call_user_func_array([$controller, $action], $params);