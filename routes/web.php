<?php
declare(strict_types=1);

/** @var Router $router */

/* ----------------------- Sitio público ----------------------- */
$router->get('/', 'PaginasController@inicio');
$router->get('/nosotros', 'PaginasController@nosotros');
$router->get('/personal', 'PaginasController@personal');
$router->get('/instalaciones', 'PaginasController@instalaciones');
$router->get('/ubicacion', 'PaginasController@ubicacion');
$router->get('/avisos', 'PaginasController@avisos');
$router->get('/avisos/{slug}', 'PaginasController@aviso');

/* ----------------------- Autenticación ----------------------- */
$router->get('/admin/login', 'AdminAuthController@loginForm');
$router->post('/admin/login', 'AdminAuthController@login');
$router->post('/admin/logout', 'AdminAuthController@logout');
$router->get('/admin/instalar', 'AdminAuthController@installForm');
$router->post('/admin/instalar', 'AdminAuthController@install');
$router->get('/admin/cuenta', 'AdminAuthController@passwordForm', ['auth']);
$router->post('/admin/cuenta', 'AdminAuthController@passwordUpdate', ['auth']);

/* ----------------------- Panel administrativo ----------------------- */
$router->get('/admin', 'AdminDashboardController@index', ['auth']);

// CRUD estándar para personal, avisos y eventos (administradores y editores)
foreach (['personal' => 'AdminPersonalController', 'avisos' => 'AdminAvisosController', 'eventos' => 'AdminEventosController'] as $slug => $ctl) {
    $router->get("/admin/$slug", "$ctl@index", ['auth']);
    $router->get("/admin/$slug/crear", "$ctl@create", ['auth']);
    $router->post("/admin/$slug", "$ctl@store", ['auth']);
    $router->get("/admin/$slug/{id}/editar", "$ctl@edit", ['auth']);
    $router->post("/admin/$slug/{id}", "$ctl@update", ['auth']);
    $router->post("/admin/$slug/{id}/estado", "$ctl@toggle", ['auth']);
    $router->post("/admin/$slug/{id}/eliminar", "$ctl@destroy", ['auth']);
}

// Galería
$router->get('/admin/galeria', 'AdminGaleriaController@index', ['auth']);
$router->post('/admin/galeria', 'AdminGaleriaController@store', ['auth']);
$router->post('/admin/galeria/{id}', 'AdminGaleriaController@update', ['auth']);
$router->post('/admin/galeria/{id}/estado', 'AdminGaleriaController@toggle', ['auth']);
$router->post('/admin/galeria/{id}/mover', 'AdminGaleriaController@move', ['auth']);
$router->post('/admin/galeria/{id}/eliminar', 'AdminGaleriaController@destroy', ['auth']);

// Solo administradores
$router->get('/admin/configuracion', 'AdminConfiguracionController@index', ['auth', 'admin']);
$router->post('/admin/configuracion', 'AdminConfiguracionController@update', ['auth', 'admin']);

$router->get('/admin/usuarios', 'AdminUsuariosController@index', ['auth', 'admin']);
$router->get('/admin/usuarios/crear', 'AdminUsuariosController@create', ['auth', 'admin']);
$router->post('/admin/usuarios', 'AdminUsuariosController@store', ['auth', 'admin']);
$router->get('/admin/usuarios/{id}/editar', 'AdminUsuariosController@edit', ['auth', 'admin']);
$router->post('/admin/usuarios/{id}', 'AdminUsuariosController@update', ['auth', 'admin']);
$router->get('/admin/usuarios/{id}/password', 'AdminUsuariosController@passwordForm', ['auth', 'admin']);
$router->post('/admin/usuarios/{id}/password', 'AdminUsuariosController@passwordUpdate', ['auth', 'admin']);
$router->post('/admin/usuarios/{id}/eliminar', 'AdminUsuariosController@destroy', ['auth', 'admin']);
