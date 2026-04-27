<?php

namespace Config;

$routes->get('/', 'Home::index');
$routes->post('/login', 'Home::login');
$routes->get('/dashboard', 'Home::dashboard', ['filter' => 'auth']);
$routes->get('/logout', 'Home::logout');
$routes->get('/profile', 'Home::profile', ['filter' => 'auth']);