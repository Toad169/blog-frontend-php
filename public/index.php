<?php
// public/index.php - FIXED VERSION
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

// Define routes - ONLY STATIC ROUTES HERE
$staticRoutes = [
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
        '/votes' => ['controller' => 'VoteController', 'method' => 'store'], // Debug route
        
        // Add this to your static GET routes for debugging
        '/debug-vote' => ['controller' => 'VoteController', 'method' => 'debug'],

        
    ],
    'POST' => [
        '/login' => ['controller' => 'AuthController', 'method' => 'login'],
        '/register' => ['controller' => 'AuthController', 'method' => 'register'],
        '/profile' => ['controller' => 'AuthController', 'method' => 'updateProfile'],
        '/posts' => ['controller' => 'PostController', 'method' => 'store'],
        '/comments' => ['controller' => 'CommentController', 'method' => 'store'],
        '/votes' => ['controller' => 'VoteController', 'method' => 'store'],
        // In POST routes
        // '/comments' => ['controller' => 'CommentController', 'method' => 'store'],
        '/comments/([^/]+)' => ['controller' => 'CommentController', 'method' => 'update', 'params' => [$matches[1]]],
        '/comments/([^/]+)/delete' => ['controller' => 'CommentController', 'method' => 'destroy', 'params' => [$matches[1]]],
        // '/votes' => ['controller' => 'VoteController', 'method' => 'store'],
    ]
];

// Check static routes first
$handler = $staticRoutes[$requestMethod][$requestUri] ?? null;

// If no static route found, check dynamic routes
if (!$handler) {
    // DYNAMIC ROUTES - ORDER MATTERS!
    
    // POST routes first (more specific)
    if ($requestMethod === 'POST') {
        // Post delete
        if (preg_match('#^/posts/([^/]+)/delete$#', $requestUri, $matches)) {
            $handler = ['controller' => 'PostController', 'method' => 'destroy', 'params' => [$matches[1]]];
        }
        // Post update  
        elseif (preg_match('#^/posts/([^/]+)$#', $requestUri, $matches)) {
            $handler = ['controller' => 'PostController', 'method' => 'update', 'params' => [$matches[1]]];
        }
        // Comment delete
        elseif (preg_match('#^/comments/([^/]+)/delete$#', $requestUri, $matches)) {
            $handler = ['controller' => 'CommentController', 'method' => 'destroy', 'params' => [$matches[1]]];
        }
        // Comment update
        elseif (preg_match('#^/comments/([^/]+)$#', $requestUri, $matches)) {
            $handler = ['controller' => 'CommentController', 'method' => 'update', 'params' => [$matches[1]]];
        }
    }
    // GET routes
    elseif ($requestMethod === 'GET') {
        // Vote routes
        if (preg_match('#^/votes/counts/([^/]+)/([^/]+)$#', $requestUri, $matches)) {
            $handler = ['controller' => 'VoteController', 'method' => 'getCounts', 'params' => [$matches[1], $matches[2]]];
        }
        elseif (preg_match('#^/votes/([^/]+)/([^/]+)$#', $requestUri, $matches)) {
            $handler = ['controller' => 'VoteController', 'method' => 'getUserVote', 'params' => [$matches[1], $matches[2]]];
        }
        // Post edit
        elseif (preg_match('#^/posts/([^/]+)/edit$#', $requestUri, $matches)) {
            $handler = ['controller' => 'PostController', 'method' => 'edit', 'params' => [$matches[1]]];
        }
        // Post show
        elseif (preg_match('#^/posts/([^/]+)$#', $requestUri, $matches)) {
            $handler = ['controller' => 'PostController', 'method' => 'show', 'params' => [$matches[1]]];
        }
        // Category posts
        elseif (preg_match('#^/categories/([^/]+)/posts$#', $requestUri, $matches)) {
            $handler = ['controller' => 'CategoryController', 'method' => 'posts', 'params' => [$matches[1]]];
        }
        // Category show
        elseif (preg_match('#^/categories/([^/]+)$#', $requestUri, $matches)) {
            $handler = ['controller' => 'CategoryController', 'method' => 'show', 'params' => [$matches[1]]];
        }
        // Comment edit
        elseif (preg_match('#^/comments/([^/]+)/edit$#', $requestUri, $matches)) {
            $handler = ['controller' => 'CommentController', 'method' => 'edit', 'params' => [$matches[1]]];
        }
        // Tag show
        elseif (preg_match('#^/tags/([^/]+)$#', $requestUri, $matches)) {
            $handler = ['controller' => 'TagController', 'method' => 'show', 'params' => [$matches[1]]];
        }
    }
}

// Execute handler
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
            echo "404 - Method '{$method}' Not Found in {$controllerClass}";
        }
    } else {
        http_response_code(404);
        echo "404 - Controller '{$controllerClass}' Not Found";
    }
} else {
    http_response_code(404);
    echo "404 - Page Not Found for {$requestMethod} {$requestUri}";
}

// Add this temporary debug route
if ($requestUri === '/debug-comment-test' && $requestMethod === 'POST') {
    $testData = [
        'postId' => $_POST['postId'] ?? 'test-post-id',
        'content' => $_POST['content'] ?? 'Test comment content'
    ];
    
    $apiClient = new \BlogFrontend\Core\ApiClient($config['api_url']);
    $response = $apiClient->post('/comments', $testData, $_SESSION['token'] ?? '');
    
    echo "<pre>";
    echo "Comment Creation Test:\n";
    echo "Sent: " . print_r($testData, true) . "\n";
    echo "Response: " . print_r($response, true) . "\n";
    echo "</pre>";
    exit;
}

// Add this debug route to see what's happening
if ($requestUri === '/debug-comment-route') {
    echo "<pre>";
    echo "Comment Route Debug:\n";
    
    // Test if we can fetch a comment via API
    $apiClient = new \BlogFrontend\Core\ApiClient($config['api_url']);
    $commentId = 'cmi5g0c0n000rnz08vfnhxgtn'; // Use a real comment ID from your DB
    
    $response = $apiClient->get("/comments/{$commentId}");
    echo "API Response for comment {$commentId}:\n";
    print_r($response);
    
    echo "\nCurrent Routes:\n";
    echo "GET /comments/{id}/edit should go to CommentController@edit\n";
    echo "POST /comments/{id} should go to CommentController@update\n"; 
    echo "POST /comments/{id}/delete should go to CommentController@destroy\n";
    
    echo "\nSession User:\n";
    print_r($_SESSION['user'] ?? 'No user in session');
    
    echo "</pre>";
    exit;
}
?>