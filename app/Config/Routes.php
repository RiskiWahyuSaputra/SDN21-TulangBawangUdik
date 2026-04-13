<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


// Auth


// Dashboard
$routes->get('/user/dashboard', 'Dashboard::dashboard');
$routes->get('cek-role', 'Dashboard::cekRole', ['filter' => 'login']);

// Siswa
$routes->get('/siswa', 'Siswa::index');
$routes->get('/siswa/create', 'Siswa::create');
$routes->post('/siswa/store', 'Siswa::store');
$routes->get('/siswa/edit/(:num)', 'Siswa::edit/$1');
$routes->get('/siswa/delete/(:num)', 'Siswa::delete/$1');
$routes->post('/siswa/update/(:num)', 'Siswa::update/$1');
$routes->patch('/siswa/update/(:num)', 'Siswa::update/$1');


// Nilai
$routes->get('/nilai', 'Nilai::index');
$routes->get('/nilai/create', 'Nilai::create');
$routes->post('/nilai/store', 'Nilai::store');
$routes->get('/nilai/edit/(:num)', 'Nilai::edit/$1');
$routes->get('/nilai/delete/(:num)', 'Nilai::delete/$1');
$routes->post('/nilai/update/(:num)', 'Nilai::update/$1');
$routes->patch('/nilai/update/(:num)', 'Nilai::update/$1');
$routes->get('/nilai', 'Nilai::index');



// Absensi
$routes->get('/absensi', 'Absensi::index');
$routes->get('/absensi/create', 'Absensi::create');
$routes->post('/absensi/store', 'Absensi::store');
$routes->get('/absensi/delete/(:num)', 'Absensi::delete/$1');

// Ekskul
$routes->get('/ekskul', 'Ekskul::index');
$routes->get('/ekskul/create', 'Ekskul::create');
$routes->get('/ekskul/edit/(:num)', 'Ekskul::edit/$1');
$routes->post('/ekskul/store', 'Ekskul::store');
$routes->get('/ekskul/assignForm/(:num)', 'Ekskul::assignForm/$1');
$routes->post('/ekskul/assign', 'Ekskul::assign');  
$routes->get('/ekskul/delete/(:num)', 'Ekskul::delete/$1');
$routes->post('/ekskul/update/(:num)', 'Ekskul::update/$1');
$routes->patch('/ekskul/update/(:num)', 'Ekskul::update/$1');
$routes->get('/ekskul/detail/(:num)', 'Ekskul::detail/$1');

// user
$routes->get('user/siswa', 'User\Siswa::index');
$routes->get('user/nilai', 'User\Nilai::index');
$routes->get('user/ekskul', 'User\Ekskul::index');

$routes->get('/siswa', 'User\Siswa::index', ['filter' => 'auth']);
$routes->get('/user/siswa', 'SiswaController::index', ['filter' => 'auth']);


//admin
//Nilai
$routes->group('admin', function($routes) {
    $routes->get('nilai', 'Admin\Nilai::index');
    $routes->get('nilai/create', 'Admin\Nilai::create');
    $routes->post('nilai/store', 'Admin\Nilai::store');
    $routes->get('nilai/edit/(:num)', 'Admin\Nilai::edit/$1');
    $routes->post('nilai/update/(:num)', 'Admin\Nilai::update/$1');
    $routes->get('nilai/delete/(:num)', 'Admin\Nilai::delete/$1');
});

//siswa
$routes->group('admin', function($routes) {
    $routes->get('siswa', 'Admin\Siswa::index');
    $routes->get('siswa/create', 'Admin\Siswa::create');
    $routes->post('siswa/store', 'Admin\Siswa::store');
    $routes->get('siswa/edit/(:num)', 'Admin\Siswa::edit/$1');
    $routes->post('siswa/update/(:num)', 'Admin\Siswa::update/$1');
    $routes->get('siswa/delete/(:num)', 'Admin\Siswa::delete/$1');
});

//Absensi
$routes->group('admin', function($routes) {
$routes->get('absensi', 'Admin\Absensi::index');
    $routes->get('absensi/create', 'Admin\Absensi::create');
    $routes->post('absensi/store', 'Admin\Absensi::store');
    $routes->get('absensi/edit/(:num)', 'Admin\Absensi::edit/$1');
    $routes->post('absensi/update/(:num)', 'Admin\Absensi::update/$1');
    $routes->get('absensi/delete/(:num)', 'Admin\Absensi::delete/$1');
});

//Ekskul
$routes->group('admin', function($routes) {
    $routes->get('ekskul', 'Admin\Ekskul::index');
    $routes->get('ekskul/create', 'Admin\Ekskul::create');
    $routes->post('ekskul/store', 'Admin\Ekskul::store');
    $routes->get('ekskul/edit/(:num)', 'Admin\Ekskul::edit/$1');
    $routes->post('ekskul/update/(:num)', 'Admin\Ekskul::update/$1');
    $routes->get('ekskul/delete/(:num)', 'Admin\Ekskul::delete/$1');
    $routes->get('ekskul/detail/(:num)', 'Admin\Ekskul::detail/$1');
    $routes->get('ekskul/assignForm/(:num)', 'Admin\Ekskul::assignForm/$1');
    $routes->post('ekskul/assign', 'Admin\Ekskul::assign');
});

$routes->get('admincreator/create', 'AdminCreator::create');