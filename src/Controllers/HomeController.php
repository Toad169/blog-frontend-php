<?php
namespace BlogFrontend\Controllers;

use BlogFrontend\Core\View;
use BlogFrontend\Core\Auth;

class HomeController {
    private $config;
    private $auth;
    
    public function __construct($config) {
        $this->config = $config;
        $this->auth = new Auth($config);
    }
    
    public function index() {
        View::render('home.index', [
            'user' => $this->auth->user(),
            'config' => $this->config
        ]);
    }
}
?>