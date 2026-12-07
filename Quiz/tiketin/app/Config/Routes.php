<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Routes (PRD Bagian 10.1 & 10.2)
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// Authentication Routes (FR-001 s.d. FR-004)
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');

// Customer Routes (Protected by AuthFilter)
$routes->group('customer', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::customer');
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('payments', 'PaymentController::create');
    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::downloadPdf/$1');
    $routes->get('profile', 'AuthController::profile');
    $routes->post('profile', 'AuthController::updateProfile');
});

// Ticket Officer Routes (QR Validation & Check-in)
$routes->group('officer', ['filter' => 'role:officer,organizer,admin'], static function ($routes) {
    $routes->get('checkin', 'ValidationController::index');
    $routes->post('checkin/scan', 'ValidationController::scan');
    $routes->get('history', 'ValidationController::history');
});

// Event Organizer Routes
$routes->group('organizer', ['filter' => 'role:organizer,admin'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::organizer');
    $routes->get('events', 'EventController::manage');
    $routes->post('events', 'EventController::store');
    $routes->post('tickets', 'TicketController::store');
    $routes->get('reports', 'ReportController::index');
});

// Super Admin Routes (Protected by RoleFilter: admin)
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::admin');
    $routes->get('users', 'AuthController::manageUsers');
    $routes->post('users/(:num)/toggle', 'AuthController::toggleUserStatus/$1');
    $routes->get('events', 'EventController::manage');
    $routes->post('events', 'EventController::store');
    $routes->delete('events/(:num)', 'EventController::delete/$1');
    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('payments', 'PaymentController::index');
    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/export-csv', 'ReportController::exportCsv');
});

// Payment Gateway Callback Webhook (Signature verified inside controller/service)
$routes->post('webhooks/payment', 'PaymentController::webhook');
