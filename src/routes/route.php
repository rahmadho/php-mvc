<?php 
// Create Router instance
$router = new \Bramus\Router\Router();

// Custom 404 Handler
$router->set404(function () {
    header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
    return view('errors/404');
});

// Define routes
$router->get('/', function() {
    return view('index');
});

include_once __DIR__.'/../apps/ahp/routes.php';
include_once __DIR__.'/../apps/auth/routes.php';
include_once __DIR__.'/../apps/users/routes.php';
include_once __DIR__.'/../apps/config/routes.php';

// Run it!
$router->run();
