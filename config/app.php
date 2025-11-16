<?php
// config/app.php
return [
    'name' => 'Blog Frontend',
    'url' => 'http://localhost:8080',
    'api_url' => 'http://localhost:3000/api',
    'timezone' => 'Asia/Jakarta',
    
    // Session configuration
    'session' => [
        'name' => 'blog_frontend_session',
        'lifetime' => 7200, // 2 hours
    ],
];
?>