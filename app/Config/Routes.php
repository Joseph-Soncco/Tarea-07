<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->post('/login', 'UsuarioController::login');
$routes->get('/registro', 'UsuarioController::registro');
$routes->post('/registro', 'UsuarioController::registro');
$routes->get('/dashboard', 'UsuarioController::bienvenida');
$routes->get('/perfil', 'UsuarioController::perfil');
$routes->post('/perfil', 'UsuarioController::perfil');
$routes->get('/logout', 'UsuarioController::logout');