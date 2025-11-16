<?php
namespace BlogFrontend\Controllers;

class TestController {
    private $config;
    
    public function __construct($config) {
        $this->config = $config;
    }
    
    public function index() {
        echo "<h1>Test Controller Working!</h1>";
        echo "<p>Config loaded: " . $this->config['name'] . "</p>";
        echo "<p><a href='/'>Back to Home</a></p>";
    }
}
?>