<?php 
// Define routes
// Middleware
$router->before('GET|POST', '/users/.*', function() {
    if (!session('auth')) {
        redirect(url());
    }
});
$router->mount('/users', function() use ($router) {
    $router->get('/index', '\Rahmadho\Projects\Apps\Users\Controller@index');
    $router->get('/create', '\Rahmadho\Projects\Apps\Users\Controller@create');
    $router->post('/store', '\Rahmadho\Projects\Apps\Users\Controller@store');
    $router->get('/{id}/edit', '\Rahmadho\Projects\Apps\Users\Controller@edit');
    $router->post('/{id}/update', '\Rahmadho\Projects\Apps\Users\Controller@update');
    $router->get('/{id}/delete', '\Rahmadho\Projects\Apps\Users\Controller@delete');
});