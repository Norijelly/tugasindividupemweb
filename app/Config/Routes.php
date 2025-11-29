<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'Login::index');
$routes->post('/login/authenticate', 'Login::authenticate');
$routes->get('/logout', 'Login::logout');
$routes->get('/register', 'Register::index');
$routes->post('/register', 'Register::store');
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/data-buku', 'DataController::dataBuku');
$routes->get('/data-buku/add', 'DataController::addBuku'); 
$routes->post('/data-buku/save', 'DataController::saveBuku'); 
$routes->get('/data-buku/edit/(:num)', 'DataController::editBuku/$1');   // <= TAMBAHKAN INI (Menampilkan form)
$routes->post('/data-buku/update/(:num)', 'DataController::updateBuku/$1'); // <= TAMBAHKAN INI (Menyimpan edit)
$routes->post('/data-buku/delete/(:num)', 'DataController::deleteBuku/$1');
$routes->get('/data-peminjam', 'DataController::dataPeminjam');
$routes->get('/data-peminjam/add', 'DataController::addPeminjam');
$routes->post('/data-peminjam/save', 'DataController::savePeminjam');
$routes->get('/data-peminjam/edit/(:num)', 'DataController::editPeminjam/$1');
$routes->post('/data-peminjam/update/(:num)', 'DataController::updatePeminjam/$1');
$routes->post('/data-peminjam/delete/(:num)', 'DataController::deletePeminjam/$1'); 