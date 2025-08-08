<?php 
// Define routes
// Middleware
$router->before('GET|POST', '/users/.*', function() {
    if (!session('auth')) {
        redirect(url('auth/login'));
    }
});
$router->mount('/users', function() use ($router) {
    $router->get('/index', '\Rahmadho\Projects\Apps\Users\UserController@index');
    $router->get('/create', '\Rahmadho\Projects\Apps\Users\UserController@create');
    $router->post('/store', '\Rahmadho\Projects\Apps\Users\UserController@store');
    $router->get('/{id}/edit', '\Rahmadho\Projects\Apps\Users\UserController@edit');
    $router->post('/{id}/update', '\Rahmadho\Projects\Apps\Users\UserController@update');
    $router->get('/{id}/delete', '\Rahmadho\Projects\Apps\Users\UserController@delete');
});