<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/buku', 'Book::index');
$routes->get('/buku/tambah', 'Book::tambah');
$routes->post('/buku/simpan', 'Book::simpan');
$routes->get('/buku/edit/(:num)', 'Book::edit/$1');
$routes->post('/buku/update/(:num)', 'Book::update/$1');
$routes->get('/buku/hapus/(:num)', 'Book::hapus/$1');


