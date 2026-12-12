<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->get('/','Auth::index'); $routes->get('login','Auth::index'); $routes->post('login','Auth::login'); $routes->post('logout','Auth::logout');
$routes->get('home','Academic::home',['filter'=>'role:admin,dosen,mahasiswa']);
$routes->group('admin',['filter'=>'role:admin'],static function($r){$r->get('(:segment)','Academic::manage/$1');$r->get('(:segment)/edit/(:num)','Academic::edit/$1/$2');$r->post('(:segment)/save','Academic::save/$1');$r->post('(:segment)/delete/(:num)','Academic::delete/$1/$2');});
$routes->group('dosen',['filter'=>'role:dosen'],static function($r){$r->get('kelas','Academic::classes');$r->get('kelas/(:num)','Academic::classDetail/$1');$r->post('nilai/(:num)','Academic::grade/$1');$r->get('perwalian','Academic::advisees');});
$routes->group('mahasiswa',['filter'=>'role:mahasiswa'],static function($r){$r->get('krs','Academic::krs');$r->post('ambil/(:num)','Academic::enroll/$1');$r->post('batal/(:num)','Academic::drop/$1');$r->get('khs','Academic::results');$r->get('transkrip','Academic::transcript');});
