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
$routes->get('/', 'Home::index');
$routes->get('/tambah', 'Home::tambah');
$routes->post('/simpan', 'Home::simpan');