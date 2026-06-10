<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/lapangan/(:num)', 'Lapangan::detail/$1');
$routes->get('/api/lapangan', 'Lapangan::apiGetAll');
$routes->get('/api/lapangan/(:num)', 'Lapangan::apiGetById/$1');