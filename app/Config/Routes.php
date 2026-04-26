<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');
$routes->post('/login', 'Home::login');
$routes->get('/dashboard', 'Home::dashboard');
$routes->get('/logout', 'Home::logout');