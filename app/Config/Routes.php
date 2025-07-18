<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/Vista1', 'Home::index1');
$routes->get('/Vista2', 'Home::index2');
$routes->get('/Vista3', 'Home::index3');
$routes->get('/Suma', 'Suma::index');
$routes->get('/VistaCss', 'ControladorCss::index');

// ruta test bdd
$routes->get('/test', 'Home::MetodoTestear');
// ruta para el select
$routes->get('/select', 'Home::ControladorSelectFuncion');
// ruta para mostrar el insert
$routes->get('/insert', 'Home::indexInsert');
// ruta para insertar
$routes->post('/Crear', 'Home::insertUsuario');

// ruta para eliminar
$routes->get('/Eliminar/(:any)', 'Home::deleteUsuario/$1');

