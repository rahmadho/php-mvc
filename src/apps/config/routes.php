<?php 
// Define routes
// Middleware
$router->before('GET|POST', '/configs/.*', function() {
    if (!session('auth')) {
        redirect(url('login'));
    }
});
$router->mount('/configs', function() use ($router) {
    $router->get('/index', '\Rahmadho\Projects\Apps\Config\ConfigController@index');
    $router->get('/create', '\Rahmadho\Projects\Apps\Config\ConfigController@create');
    $router->post('/store', '\Rahmadho\Projects\Apps\Config\ConfigController@store');
    $router->get('/{id}/edit', '\Rahmadho\Projects\Apps\Config\ConfigController@edit');
    $router->post('/{id}/update', '\Rahmadho\Projects\Apps\Config\ConfigController@update');
    $router->get('/{id}/delete', '\Rahmadho\Projects\Apps\Config\ConfigController@delete');
});