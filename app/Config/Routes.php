<?php

use CodeIgniter\Router\RouteCollection;
use App\Filters\AuthFilter;

/**
 * @var RouteCollection $routes
 */

// Public Routes - No authentication required
$routes->get('/', 'Auth::index');
$routes->get('/home', 'Home::index');

// Authentication Routes
$routes->group('auth', function($routes) {
    // Login routes
    $routes->get('login', 'Auth::index', ['as' => 'login']);
    $routes->post('login', 'Auth::login');
    $routes->get('logout', 'Auth::logout', ['as' => 'logout']);
    
    // Registration routes
    $routes->get('register', 'Register::index', ['as' => 'register']);
    $routes->post('register', 'Register::store');
    
    // Password reset routes
    $routes->get('forgot-password', 'Auth::forgotPassword');
    $routes->post('forgot-password', 'Auth::processForgotPassword');
    $routes->get('reset-password/(:any)', 'Auth::resetPassword/$1');
    $routes->post('reset-password/(:any)', 'Auth::processResetPassword/$1');
});

// Protected Routes - Require Authentication
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Dashboard
    $routes->get('dashboard', 'Home::dashboard', ['as' => 'dashboard']);

    // Futbolistas Routes
    $routes->get('futbolistas', 'FutbolistaController::index', ['as' => 'futbolistas']);
    $routes->get('futbolistas/nuevo', 'FutbolistaController::nuevo', ['as' => 'futbolistas.nuevo']);
    $routes->post('futbolistas/guardar', 'FutbolistaController::guardar', ['as' => 'futbolistas.guardar']);
    $routes->post('futbolistas/eliminar/(:num)', 'FutbolistaController::eliminar/$1', ['as' => 'futbolistas.eliminar']);
    
    // User Management Routes
    $routes->get('usuarios', 'Usuarios::index', ['as' => 'usuarios']);
    
    // Ruta para eliminar usuario (POST)
    $routes->match(['post', 'delete'], 'usuarios/eliminar/(:num)', 'Usuarios::delete/$1', ['as' => 'usuarios.delete']);
    
    // Ruta de depuración temporal
    $routes->get('usuarios/debug/delete/(:num)', 'Usuarios::delete/$1');
    
    // API Routes - Futbolistas (protegidas)
    $routes->group('api', function ($routes) {
        $routes->get('futbolistas', 'FutbolistaController::apiIndex');
        $routes->get('futbolistas/(:num)', 'FutbolistaController::apiShow/$1');
    });
});

// Ruta temporal para depuración (eliminar en producción)
$routes->get('/debug/table-structure', 'DebugController::checkTableStructure');
