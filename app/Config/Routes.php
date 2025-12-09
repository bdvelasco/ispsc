<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/display', 'Home::displays');

// $routes->get("/", "Registration::index");
// $routes->post("/save", "Registration::save");
// $routes->get("/edit", "Registration::edit");
// $routes->post("/saveEdit", "Registration::saveEdit");
// $routes->get("/delete/(:num)", "Registration::delete/$1");