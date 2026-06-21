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
$routes->get('/edit/(:num)', 'Home::edit/$1');
$routes->post('/update/(:num)', 'Home::update/$1'); 
$routes->get('/delete/(:num)', 'Home::delete/$1');