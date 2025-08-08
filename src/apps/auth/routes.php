<?php 
// Define routes
// Middleware
$router->before('GET|POST', '/auth/.*', function() {
    if (session('auth')) {
        // redirect(url('/auth/profile'));
    }
});
$router->mount('/auth', function() use ($router) {
    $router->get('/login', '\Rahmadho\Projects\Apps\Auth\AuthController@login');
    $router->post('/login', '\Rahmadho\Projects\Apps\Auth\AuthController@signin');
});

$router->before('GET|POST', '/profile', function() {
    if (!session('auth')) {
        redirect(url('/auth/login'));
    }
});
$router->get('/profile', '\Rahmadho\Projects\Apps\Auth\AuthController@profile');
$router->get('/logout', '\Rahmadho\Projects\Apps\Auth\AuthController@logout');