<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', static function () {
    return view('home');
});

$routes->group('client', static function ($routes) {
    $routes->get('login', 'Client\Auth::login');
    $routes->post('authenticate', 'Client\Auth::authenticate');
    $routes->get('logout', 'Client\Auth::logout');
    $routes->get('dashboard', 'Client\Dashboard::index');
    $routes->get('depot', 'Client\Dashboard::depot');
    $routes->post('depotDo', 'Client\Dashboard::doDepot');
    $routes->get('retrait', 'Client\Dashboard::retrait');
    $routes->post('retraitDo', 'Client\Dashboard::doRetrait');
    $routes->get('transfert', 'Client\Dashboard::transfert');
    $routes->post('transfertDo', 'Client\Dashboard::doTransfert');
    $routes->get('historique', 'Client\Dashboard::historique');
    $routes->get('epargne', 'Client\Dashboard::epargne');
    $routes->post('transfertMultipleDo', 'Client\Dashboard::doTransfertMultiple');
    $routes->post('updateName', 'Client\Dashboard::updateName');
    $routes->post('updateEpargne', 'Client\Dashboard::updateEpargne');
});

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
    $routes->post('operations/updateCommission', 'Operator\Operations::updateCommission');
    $routes->get('gains', 'Operator\Gains::index');
    $routes->get('clients', 'Operator\Clients::index');
    $routes->post('clients/create', 'Operator\Clients::create');
    $routes->post('clients/toggle/(:num)', 'Operator\Clients::toggle/$1');
    $routes->post('clients/delete/(:num)', 'Operator\Clients::delete/$1');
});
