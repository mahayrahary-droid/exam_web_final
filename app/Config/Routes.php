<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setDefaultController('Operator\Dashboard');
$routes->setDefaultMethod('index');
$routes->setDefaultNamespace('App\Controllers');

$routes->get('/', 'Operator\Dashboard::index');

$routes->group('operator', static function ($routes) {
    $routes->get('dashboard', 'Operator\Dashboard::index');
    $routes->get('prefixes', 'Operator\Prefixes::index');
    $routes->post('prefixes/create', 'Operator\Prefixes::create');
    $routes->post('prefixes/edit/(:num)', 'Operator\Prefixes::edit/$1');
    $routes->post('prefixes/toggle/(:num)', 'Operator\Prefixes::toggle/$1');
    $routes->post('prefixes/delete/(:num)', 'Operator\Prefixes::delete/$1');
    $routes->get('operations', 'Operator\Operations::index');
    $routes->post('operations/updateFee/(:num)', 'Operator\Operations::updateFee/$1');
    $routes->post('operations/deleteFee/(:num)', 'Operator\Operations::deleteFee/$1');
    $routes->post('operations/addFee/(:num)', 'Operator\Operations::addFee/$1');
    $routes->get('gains', 'Operator\Gains::index');
    $routes->get('clients', 'Operator\Clients::index');
    $routes->post('clients/create', 'Operator\Clients::create');
    $routes->post('clients/toggle/(:num)', 'Operator\Clients::toggle/$1');
});
