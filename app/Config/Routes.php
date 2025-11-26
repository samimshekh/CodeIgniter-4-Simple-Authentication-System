<?php

use CodeIgniter\Router\RouteCollection;
$routes->group('', ['filter' => 'guest'], function($routes) {
    $routes->get('/', 'Auth::login');

    $routes->get('/register', 'Auth::register');
    $routes->post('/register', 'Auth::registerPost');

    $routes->get('/login', 'Auth::login');
    $routes->post('/login', 'Auth::loginPost');
});

$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('/logout', 'Auth::logout');
});