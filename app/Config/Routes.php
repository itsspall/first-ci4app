<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('hello', function() {
    return "Hello World!";
});
$routes->get('testdb', 'Home::testDB');
$routes->get('mahasiswa', 'MahasiswaController::index');