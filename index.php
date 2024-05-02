<?php 
session_start();
require_once __DIR__."/vendor/autoload.php";
require_once __DIR__."/src/utils/Helpers.php";
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
// Create Router instance
$router = new \Bramus\Router\Router();

// Custom 404 Handler
$router->set404(function () {
    header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
    echo '404, Page Not Found!';
});

// Define routes
$router->get('/', function() {
    echo '<pre>';
    var_dump(auth());
});

include_once __DIR__.'/src/apps/auth/routes.php';
include_once __DIR__.'/src/apps/users/routes.php';
include_once __DIR__.'/src/apps/ahp/routes.php';

// Run it!
$router->run();

// untuk menjalankan servernya
// php -S localhost:8000