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
$router->get('/categories', 'HomeController@categories');
$router->get('/category/{slug}', 'HomeController@categoryDetail');

// Authentication
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// General Pages
$router->get('/about', 'HomeController@about');
$router->get('/profile', 'HomeController@profile');
$router->get('/settings', 'HomeController@settings');
$router->post('/settings/update-profile', 'HomeController@updateProfile');
$router->post('/settings/change-password', 'HomeController@changePassword');

// ========================================
// PESERTA ROUTES
// ========================================
$router->get('/peserta/dashboard', 'PesertaDashboardController@index');
$router->get('/peserta/courses', 'PesertaCourseController@index');
$router->get('/peserta/enroll/{id}', 'PesertaCourseController@enroll');
$router->get('/peserta/courses/{id}/learn', 'PesertaCourseController@learn');
$router->get('/peserta/quiz/start/{id}', 'PesertaQuizController@start');
$router->post('/peserta/quiz/submit/{id}', 'PesertaQuizController@submit');
$router->get('/peserta/quiz/result/{id}', 'PesertaQuizController@result');
$router->get('/peserta/module/{id}', 'PesertaModuleController@show');
$router->post('/peserta/module/{id}/complete', 'PesertaModuleController@complete');
$router->get('/peserta/module/file/{id}', 'PesertaModuleController@downloadFile');
$router->get('/peserta/badges', 'PesertaCourseController@badges');
$router->get('/peserta/certificates', 'PesertaCourseController@certificates');

// ========================================
// PENGAJAR ROUTES
// ========================================
$router->get('/pengajar/dashboard', 'PengajarDashboardController@index');
$router->get('/pengajar/courses', 'PengajarCourseController@index');
$router->get('/pengajar/courses/create', 'PengajarCourseController@create');
$router->post('/pengajar/courses/store', 'PengajarCourseController@store');
$router->get('/pengajar/courses/{id}', 'PengajarCourseController@show');
$router->get('/pengajar/courses/{id}/edit', 'PengajarCourseController@edit');
$router->post('/pengajar/courses/{id}/update', 'PengajarCourseController@update');
$router->post('/pengajar/courses/delete', 'PengajarCourseController@delete');
$router->get('/pengajar/modules/create', 'PengajarModuleController@create');
$router->post('/pengajar/modules/store', 'PengajarModuleController@store');
$router->get('/pengajar/modules/{id}/edit', 'PengajarModuleController@edit');
$router->post('/pengajar/modules/{id}/update', 'PengajarModuleController@update');
$router->post('/pengajar/modules/delete', 'PengajarModuleController@delete');
$router->get('/pengajar/students', 'PengajarDashboardController@students');
$router->get('/pengajar/revenue', 'PengajarDashboardController@revenue');
$router->get('/pengajar/quiz/create', 'PengajarQuizController@create');
$router->post('/pengajar/quiz/store', 'PengajarQuizController@store');
$router->get('/pengajar/quiz/edit/{id}', 'PengajarQuizController@edit');
$router->post('/pengajar/quiz/results/{id}', 'PengajarQuizController@results');

// ========================================
// ADMIN ROUTES
// ========================================
$router->get('/admin/dashboard', 'AdminDashboardController@index');

// User Management
$router->get('/admin/users', 'AdminUserController@index');
$router->post('/admin/users/delete', 'AdminUserController@delete');

// Course Management
$router->get('/admin/courses', 'AdminCourseController@index');
$router->get('/admin/courses/{id}', 'AdminCourseController@show');
$router->get('/admin/courses/{id}/edit', 'AdminCourseController@edit');
$router->post('/admin/courses/{id}/update', 'AdminCourseController@update');
$router->post('/admin/courses/delete', 'AdminCourseController@delete');

// Category Management
$router->get('/admin/categories', 'AdminCategoryController@index');
$router->get('/admin/categories/create', 'AdminCategoryController@create');
$router->post('/admin/categories/store', 'AdminCategoryController@store');
$router->get('/admin/categories/{id}/edit', 'AdminCategoryController@edit');
$router->post('/admin/categories/{id}/update', 'AdminCategoryController@update');
$router->post('/admin/categories/delete', 'AdminCategoryController@delete');

// Enrollment Management
$router->get('/admin/enrollments', 'AdminEnrollmentController@index');
$router->get('/admin/enrollments/{id}', 'AdminEnrollmentController@show');
$router->post('/admin/enrollments/{id}/verify', 'AdminEnrollmentController@verify');

// Transaction Management
$router->get('/admin/transactions', 'AdminTransactionController@index');
$router->get('/admin/transactions/{id}', 'AdminTransactionController@show');
$router->post('/admin/transactions/{id}/verify', 'AdminTransactionController@verify');

// Badge Management
$router->get('/admin/badges', 'AdminBadgeController@index');
$router->get('/admin/badges/create', 'AdminBadgeController@create');
$router->post('/admin/badges/store', 'AdminBadgeController@store');
$router->get('/admin/badges/{id}/edit', 'AdminBadgeController@edit');
$router->post('/admin/badges/{id}/update', 'AdminBadgeController@update');
$router->post('/admin/badges/delete', 'AdminBadgeController@delete');

// Certificate Management
$router->get('/admin/certificates', 'AdminCertificateController@index');
$router->get('/admin/certificates/{id}', 'AdminCertificateController@show');
$router->post('/admin/certificates/{id}/issue', 'AdminCertificateController@issue');

// Reports
$router->get('/admin/reports', 'AdminReportController@index');

// Settings
$router->get('/admin/settings', 'AdminSettingController@index');
$router->post('/admin/settings/update', 'AdminSettingController@update');
