<?php
// public/index.php - Clean production version
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Basic autoloader
spl_autoload_register(function ($class) {
    $prefix = 'BlogFrontend\\';
    $base_dir = __DIR__ . '/../src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) require $file;
});

// Load config
$configPath = __DIR__ . '/../config/app.php';
$config = file_exists($configPath) ? require $configPath : ['name' => 'Blog', 'api_url' => 'http://localhost:3000/api'];

// Routing
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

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

$handler = $routes[$requestMethod][$requestUri] ?? null;

if ($handler) {
    list($controller, $method) = explode('@', $handler);
    $controllerClass = "BlogFrontend\\Controllers\\{$controller}";
    
    if (class_exists($controllerClass) && method_exists($controllerInstance = new $controllerClass($config), $method)) {
        $controllerInstance->$method();
    } else {
        http_response_code(404);
        echo "404 - Page Not Found";
    }
} else {
    http_response_code(404);
    echo "404 - Page Not Found";
}
?>