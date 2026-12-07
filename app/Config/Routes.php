<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(true);

$routes->get('/', 'pages::index');

$routes->get('/pages', 'pages::index');
$routes->get('/pages/about', 'pages::about');
$routes->match(['get', 'post'], '/pages/contact', 'pages::contact');

$routes->get('/komik', 'Komik::index');
$routes->get('/komik/create', 'Komik::create');
$routes->post('/komik/save', 'Komik::save');
$routes->get('/komik/edit/(:segment)', 'Komik::edit/$1');
$routes->post('/komik/update/(:num)', 'Komik::update/$1');
$routes->delete('/komik/(:num)', 'Komik::delete/$1');
$routes->get('/komik/(:segment)', 'Komik::detail/$1');

