<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers;

$routes->get('/', 'Home::index');
$routes->post('/', 'Home::index');

$routes->get('view/(:num)', [Controllers\Home::class, 'view']);
$routes->get('edit/(:num)', [Controllers\Home::class, 'edit']);

$routes->group('auth', static function($routes) {
    service('auth')->routes($routes);
});
