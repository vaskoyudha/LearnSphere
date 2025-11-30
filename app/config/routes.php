<?php
/**
 * Routes Configuration
 */

$router = new Router();

// ========================================
// PUBLIC ROUTES
// ========================================

// Home
$router->get('/', 'HomeController@index');
$router->get('/courses', 'HomeController@courses');
$router->get('/course/{id}', 'HomeController@courseDetail');
$router->get('/category/{slug}', 'HomeController@categoryDetail');

// Authentication
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// ========================================
// PESERTA ROUTES
// ========================================
$router->get('/peserta/dashboard', 'PesertaDashboardController@index');
$router->get('/peserta/courses', 'PesertaCourseController@index');
$router->get('/peserta/quiz/start/{id}', 'PesertaQuizController@start');
$router->post('/peserta/quiz/submit/{id}', 'PesertaQuizController@submit');
$router->get('/peserta/quiz/result/{id}', 'PesertaQuizController@result');
$router->get('/peserta/module/{id}', 'PesertaModuleController@show');
$router->post('/peserta/module/{id}/complete', 'PesertaModuleController@complete');
$router->get('/peserta/module/file/{id}', 'PesertaModuleController@downloadFile');

// ========================================
// PENGAJAR ROUTES
// ========================================
$router->get('/pengajar/dashboard', 'PengajarDashboardController@index');
$router->get('/pengajar/quiz/create', 'PengajarQuizController@create');
$router->post('/pengajar/quiz/store', 'PengajarQuizController@store');
$router->get('/pengajar/quiz/edit/{id}', 'PengajarQuizController@edit');
$router->get('/pengajar/quiz/results/{id}', 'PengajarQuizController@results');

// ========================================
// ADMIN ROUTES
// ========================================
$router->get('/admin/dashboard', 'AdminDashboardController@index');
$router->get('/admin/users', 'AdminUserController@index');
$router->post('/admin/users/delete', 'AdminUserController@delete');
