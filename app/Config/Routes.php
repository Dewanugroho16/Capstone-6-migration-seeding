<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->post('/login', 'Home::login');
$routes->get('/dashboard', 'Home::dashboard', ['filter' => 'auth']);
$routes->get('/profile', 'Home::profile', ['filter' => 'auth']);
$routes->get('/logout', 'Home::logout');
$routes->get('barang', 'Barang::index');
$routes->get('barang-api', 'BarangApi::index');
$routes->get('transaction', 'Transaction::index');
$routes->post('transaction/checkout', 'Transaction::checkout');
$routes->get('transaction', 'Transaction::index');
$routes->post('transaction/checkout', 'Transaction::checkout');