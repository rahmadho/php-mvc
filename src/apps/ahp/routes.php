<?php 
include_once __DIR__."/helper.php";

$router->mount('/ahp', function() use ($router) {
    $controller = '\\Rahmadho\\Projects\\Apps\\Ahp\\Controllers\\';
    $router->get('/test', $controller.'Perhitungan@test');

    $router->get('/alternatif/index', $controller.'Alternati@index');
    $router->get('/alternatif/tambah', $controller.'Alternatif@create');
    $router->post('/alternatif/simpan', $controller.'Alternatif@store');
    $router->get('/alternatif/{id}/hapus', $controller.'Alternatif@delete');

    $router->get('/kriteria/index', $controller.'Kriteria@index');
    $router->get('/kriteria/tambah', $controller.'Kriteriaf@create');
    $router->post('/kriteria/simpan', $controller.'Kriteriaf@store');
    $router->get('/kriteria/{id}/hapus', $controller.'Kriteriaf@delete');
    
    $router->get('/criteria/comparison', $controller.'Perhitungan@perbandinganBerpasanganView');
    $router->post('/criteria/comparison', $controller.'Perhitungan@perbandinganBerpasanganSubmit');
    $router->post('/criteria/comparison/penilaian', $controller.'Perhitungan@penilaianPerbandinganKriteria');

    $router->get('/run', $controller.'Perhitungan@run');

    // $router->get('/{id}/delete', '\Rahmadho\Projects\Apps\Users\Controller@delete');
});