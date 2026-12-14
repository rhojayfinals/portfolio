<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('portfolio', 'Home::portfolio');
$routes->get('portfolio/(:segment)', 'Home::portfolio/$1');
$routes->get('school', 'Home::school');
