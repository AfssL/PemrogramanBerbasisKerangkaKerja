<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Publik: bisa dilihat tanpa login
$routes->get('/', 'Home::index');
$routes->get('events', 'Events::index');
$routes->get('events/(:num)', 'Events::show/$1');
$routes->get('communities', 'Communities::index');
$routes->get('communities/(:num)', 'Communities::show/$1');
$routes->get('about', 'Pages::about');
$routes->get('privacy', 'Pages::privacy');
$routes->get('contact', 'Messages::contact');
$routes->post('contact', 'Messages::send');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');

// Harus login
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->post('logout', 'Auth::logout');
    $routes->get('dashboard', 'Dashboard::index');

    // Khusus user
    $routes->group('', ['filter' => 'role:user'], static function (RouteCollection $routes) {
        $routes->post('events/(:num)/join', 'Registrations::join/$1');
        $routes->post('events/(:num)/cancel', 'Registrations::cancel/$1');
        $routes->get('my-events', 'Registrations::mine');
        $routes->get('my-events/(:num)/ticket', 'Reports::ticket/$1');
    });

    // Khusus admin
    $routes->group('', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
        foreach (['events' => 'Events', 'communities' => 'Communities', 'categories' => 'Categories'] as $path => $controller) {
            $routes->get("$path/new", "$controller::form");
            $routes->get("$path/(:num)/edit", "$controller::form/\$1");
            $routes->post("$path/save", "$controller::save");
            $routes->post("$path/save/(:num)", "$controller::save/\$1");
            $routes->post("$path/(:num)/delete", "$controller::delete/\$1");
        }
        $routes->get('categories', 'Categories::index');
        $routes->post('registrations/(:num)/attendance', 'Registrations::attendance/$1');
        $routes->get('events/(:num)/pdf', 'Reports::participants/$1');
        $routes->get('reports/events', 'Reports::events');
        $routes->get('events/(:num)/csv', 'Reports::csv/$1');
        $routes->get('checkin', 'Checkin::index');
        $routes->post('checkin', 'Checkin::store');
        $routes->get('users', 'Users::index');
        $routes->post('users/(:num)/role', 'Users::role/$1');
        $routes->post('users/(:num)/delete', 'Users::delete/$1');
        $routes->get('messages', 'Messages::index');
        $routes->post('messages/(:num)/read', 'Messages::read/$1');
        $routes->post('messages/(:num)/delete', 'Messages::delete/$1');
    });
});
