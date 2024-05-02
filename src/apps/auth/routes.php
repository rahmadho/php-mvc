<?php 
// Define routes
// Middleware
$router->before('GET|POST', '/auth/.*', function() {
    if (session('auth')) {
        redirect(url('/profile'));
    }
});
$router->mount('/auth', function() use ($router) {
    $router->get('/login', '\Rahmadho\Projects\Apps\Auth\Controller@login');
    $router->post('/signin', '\Rahmadho\Projects\Apps\Auth\Controller@signin');
});

$router->before('GET|POST', '/profile', function() {
    if (!session('auth')) {
        redirect(url());
    }
});
$router->get('/profile', '\Rahmadho\Projects\Apps\Auth\Controller@profile');
$router->get('/logout', '\Rahmadho\Projects\Apps\Auth\Controller@logout');