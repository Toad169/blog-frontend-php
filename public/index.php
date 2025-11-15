<?php
// public/index.php
require_once __DIR__ . '/../vendor/autoload.php';

session_start();

// Load configuration
$config = require __DIR__ . '/../config/app.php';

// Simple router
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Route definitions
$routes = [
    'GET' => [
        '/' => 'HomeController@index',
        '/login' => 'AuthController@showLogin',
        '/register' => 'AuthController@showRegister',
        '/logout' => 'AuthController@logout',
        '/profile' => 'AuthController@showProfile',
    ],
    'POST' => [
        '/login' => 'AuthController@login',
        '/register' => 'AuthController@register',
        '/profile' => 'AuthController@updateProfile',
    ]
];

// Route matching
if (isset($routes[$requestMethod][$requestUri])) {
    $route = $routes[$requestMethod][$requestUri];
    list($controller, $method) = explode('@', $route);
    
    $controllerClass = "BlogFrontend\\Controllers\\{$controller}";
    $controllerInstance = new $controllerClass($config);
    $controllerInstance->$method();
} else {
    http_response_code(404);
    echo "Page not found";
}
?>