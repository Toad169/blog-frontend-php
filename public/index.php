<?php
// public/index.php - Updated routing system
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

// Get request info
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Simple routing with dynamic parameter support
$routes = [
    'GET' => [
        '/' => ['controller' => 'HomeController', 'method' => 'index'],
        '/login' => ['controller' => 'AuthController', 'method' => 'showLogin'],
        '/register' => ['controller' => 'AuthController', 'method' => 'showRegister'],
        '/logout' => ['controller' => 'AuthController', 'method' => 'logout'],
        '/profile' => ['controller' => 'AuthController', 'method' => 'showProfile'],
        '/posts' => ['controller' => 'PostController', 'method' => 'index'],
        '/posts/create' => ['controller' => 'PostController', 'method' => 'create'],
        '/categories' => ['controller' => 'CategoryController', 'method' => 'index'],
        '/tags' => ['controller' => 'TagController', 'method' => 'index'],

        '/posts/{slug}/edit' => ['controller' => 'PostController', 'method' => 'edit'],
        '/comments/{id}/edit' => ['controller' => 'CommentController', 'method' => 'edit'],

        '/votes/counts/{targetId}/{targetType}' => ['controller' => 'VoteController', 'method' => 'getCounts'],
        '/votes/{targetId}/{targetType}' => ['controller' => 'VoteController', 'method' => 'getUserVote'],
    ],
    'POST' => [
        '/login' => ['controller' => 'AuthController', 'method' => 'login'],
        '/register' => ['controller' => 'AuthController', 'method' => 'register'],
        '/profile' => ['controller' => 'AuthController', 'method' => 'updateProfile'],
        '/posts' => ['controller' => 'PostController', 'method' => 'store'],
        '/comments' => ['controller' => 'CommentController', 'method' => 'store'],
        '/votes' => ['controller' => 'VoteController', 'method' => 'store'],

        '/posts/{slug}' => ['controller' => 'PostController', 'method' => 'update'],
        '/posts/{slug}/delete' => ['controller' => 'PostController', 'method' => 'destroy'],
        '/comments/{id}' => ['controller' => 'CommentController', 'method' => 'update'],
        '/comments/{id}/delete' => ['controller' => 'CommentController', 'method' => 'destroy'],

        '/votes' => ['controller' => 'VoteController', 'method' => 'store'],
    ]
];

// Handle dynamic routes
$handler = $routes[$requestMethod][$requestUri] ?? null;

// Check for dynamic post routes: /posts/{slug}
if (!$handler && $requestMethod === 'GET' && preg_match('#^/posts/([^/]+)$#', $requestUri, $matches)) {
    $handler = ['controller' => 'PostController', 'method' => 'show', 'params' => [$matches[1]]];
}

// Check for dynamic category routes: /categories/{id}
if (!$handler && $requestMethod === 'GET' && preg_match('#^/categories/([^/]+)$#', $requestUri, $matches)) {
    $handler = ['controller' => 'CategoryController', 'method' => 'show', 'params' => [$matches[1]]];
}

// Check for dynamic category posts routes: /categories/{id}/posts
if (!$handler && $requestMethod === 'GET' && preg_match('#^/categories/([^/]+)/posts$#', $requestUri, $matches)) {
    $handler = ['controller' => 'CategoryController', 'method' => 'posts', 'params' => [$matches[1]]];
}

// Check for dynamic tag routes: /tags/{name}
if (!$handler && $requestMethod === 'GET' && preg_match('#^/tags/([^/]+)$#', $requestUri, $matches)) {
    $handler = ['controller' => 'TagController', 'method' => 'show', 'params' => [$matches[1]]];
}

if ($handler) {
    $controllerClass = "BlogFrontend\\Controllers\\{$handler['controller']}";
    
    if (class_exists($controllerClass)) {
        $controllerInstance = new $controllerClass($config);
        $method = $handler['method'];
        $params = $handler['params'] ?? [];
        
        if (method_exists($controllerInstance, $method)) {
            call_user_func_array([$controllerInstance, $method], $params);
        } else {
            http_response_code(404);
            echo "404 - Method Not Found";
        }
    } else {
        http_response_code(404);
        echo "404 - Controller Not Found";
    }
} else {
    http_response_code(404);
    echo "404 - Page Not Found";
}

// Add these dynamic route handlers after your existing ones:

// Check for post edit route: /posts/{slug}/edit
if (!$handler && $requestMethod === 'GET' && preg_match('#^/posts/([^/]+)/edit$#', $requestUri, $matches)) {
    $handler = ['controller' => 'PostController', 'method' => 'edit', 'params' => [$matches[1]]];
}

// Check for post update route: /posts/{slug}
if (!$handler && $requestMethod === 'POST' && preg_match('#^/posts/([^/]+)$#', $requestUri, $matches)) {
    $handler = ['controller' => 'PostController', 'method' => 'update', 'params' => [$matches[1]]];
}

// Check for post delete route: /posts/{slug}/delete
if (!$handler && $requestMethod === 'POST' && preg_match('#^/posts/([^/]+)/delete$#', $requestUri, $matches)) {
    $handler = ['controller' => 'PostController', 'method' => 'destroy', 'params' => [$matches[1]]];
}

// Check for comment edit route: /comments/{id}/edit
if (!$handler && $requestMethod === 'GET' && preg_match('#^/comments/([^/]+)/edit$#', $requestUri, $matches)) {
    $handler = ['controller' => 'CommentController', 'method' => 'edit', 'params' => [$matches[1]]];
}

// Check for comment update route: /comments/{id}
if (!$handler && $requestMethod === 'POST' && preg_match('#^/comments/([^/]+)$#', $requestUri, $matches)) {
    $handler = ['controller' => 'CommentController', 'method' => 'update', 'params' => [$matches[1]]];
}

// Check for comment delete route: /comments/{id}/delete
if (!$handler && $requestMethod === 'POST' && preg_match('#^/comments/([^/]+)/delete$#', $requestUri, $matches)) {
    $handler = ['controller' => 'CommentController', 'method' => 'destroy', 'params' => [$matches[1]]];
}

// Check for vote counts route: /votes/counts/{targetId}/{targetType}
if (!$handler && $requestMethod === 'GET' && preg_match('#^/votes/counts/([^/]+)/([^/]+)$#', $requestUri, $matches)) {
    $handler = ['controller' => 'VoteController', 'method' => 'getCounts', 'params' => [$matches[1], $matches[2]]];
}

// Check for user vote route: /votes/{targetId}/{targetType}
if (!$handler && $requestMethod === 'GET' && preg_match('#^/votes/([^/]+)/([^/]+)$#', $requestUri, $matches)) {
    $handler = ['controller' => 'VoteController', 'method' => 'getUserVote', 'params' => [$matches[1], $matches[2]]];
}
?>