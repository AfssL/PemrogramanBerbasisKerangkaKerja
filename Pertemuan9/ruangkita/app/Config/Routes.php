<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->get('/', 'Spaces::index');
$routes->get('ruang/(:num)', 'Spaces::detail/$1');
$routes->get('foto/(:num)', 'Spaces::photo/$1');
$routes->get('tentang', 'Spaces::about');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout', ['filter'=>'auth']);
$routes->group('panel', ['filter'=>'auth'], static function ($routes) {
    $routes->get('/', 'Manage::index');
    $routes->get('tambah', 'Manage::create');
    $routes->post('tambah', 'Manage::store');
    $routes->get('edit/(:num)', 'Manage::edit/$1');
    $routes->post('edit/(:num)', 'Manage::update/$1');
});
$routes->post('panel/hapus/(:num)', 'Manage::delete/$1', ['filter'=>'admin']);
$routes->get('panel/pengguna', 'Manage::users', ['filter'=>'admin']);
