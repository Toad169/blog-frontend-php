<?php
// public/debug.php - Temporary file to test routing
session_start();

echo "<h1>Debug Page</h1>";

// Test basic PHP
echo "<p>PHP is working! Version: " . PHP_VERSION . "</p>";

// Test file includes
$filesToCheck = [
    '../src/Core/View.php',
    '../src/Controllers/HomeController.php',
    '../src/Controllers/AuthController.php',
    '../views/layouts/app.php',
    '../views/home/index.php',
    '../views/auth/login.php',
    '../views/auth/register.php',
    '../config/app.php'
];

echo "<h2>File Check:</h2>";
foreach ($filesToCheck as $file) {
    echo "<p>" . $file . ": " . (file_exists($file) ? "✅ EXISTS" : "❌ MISSING") . "</p>";
}

// Test routing
echo "<h2>Routing Test:</h2>";
echo "<p><a href='/'>Home</a></p>";
echo "<p><a href='/login'>Login</a></p>";
echo "<p><a href='/register'>Register</a></p>";

// Show current session
echo "<h2>Session:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
?>