<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Login_c::index');
$routes->get('/inicio', 'Inicio_c::index');
//rutas reserva
$routes->get('/reservas', 'Reserva_c::index');
$routes->post('/reservar', 'Reserva_c::crear');
//rutas horario
$routes->post('/horarios', 'Horario_c::mostrarHorarios');
$routes->get('/horarios/fecha/(:num)', 'Horario_c::index/$1', ['as' => 'mostrar_calendario']);
//rutas servicio
$routes->get('/servicios', 'Servicio_c::index');

$routes->get('/crearServicio', 'Servicio_c::mostrarFormRegistro');
$routes->post('/crearServicio', 'Servicio_c::crear');

$routes->get('/modificarServicio/(:num)', 'Servicio_c::mostrarForm/$1');
$routes->post('/modificarServicio/(:num)', 'Servicio_c::modificar/$1');

$routes->get('/eliminarServicio/(:num)', 'Servicio_c::eliminar/$1');
//rutas cliente
$routes->get('/clientes', 'Cliente_c::index');
$routes->post('/clientes', 'Cliente_c::buscar');
//rutas usuario
$routes->get('register', 'Users_c::index');
$routes->post('register', 'Users_c::create');
$routes->get('activate-user/(:any)', 'Users_c::activateUser/$1');
//rutas login
$routes->get('login', 'Login_c::index');
$routes->post('auth', 'Login_c::auth');
$routes->get('logout', 'Login_c::logout');

$routes->get('login-google', 'Login_c::loginWithGoogle');
$routes->get('oauth2callback', 'Login_c::authconGoogle');

$routes->get('estadisticas', 'Estadisticas_c::index');
$routes->post('estadisticas', 'Estadisticas_c::index');
$routes->post('mostrarEstadisticas', 'Estadisticas_c::contarReservas');
