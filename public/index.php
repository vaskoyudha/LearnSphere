<?php
/**
 * LearnSphere - Micro-Credential Learning Platform
 * Front Controller
 */

// Define paths
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/assets/uploads');

// Load configuration (includes session settings)
require_once APP_PATH . '/config/config.php';
require_once APP_PATH . '/config/database.php';

// Start session (after session settings in config.php)
session_start();

// Load core classes manually (since we don't use composer autoload)
require_once APP_PATH . '/core/Router.php';
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/core/Model.php';
require_once APP_PATH . '/core/Session.php';
require_once APP_PATH . '/core/Auth.php';
require_once APP_PATH . '/core/CSRF.php';
require_once APP_PATH . '/core/Validator.php';

// Load all models
require_once APP_PATH . '/models/Admin.php';
require_once APP_PATH . '/models/Pengajar.php';
require_once APP_PATH . '/models/Peserta.php';
require_once APP_PATH . '/models/Kategori.php';
require_once APP_PATH . '/models/Kursus.php';
require_once APP_PATH . '/models/Modul.php';
require_once APP_PATH . '/models/Pendaftaran.php';
require_once APP_PATH . '/models/Badge.php';
require_once APP_PATH . '/models/Sertifikat.php';
require_once APP_PATH . '/models/Quiz.php';
require_once APP_PATH . '/models/Transaksi.php';

// Load all controllers (file paths, not class names)
require_once APP_PATH . '/controllers/HomeController.php';
require_once APP_PATH . '/controllers/AuthController.php';
require_once APP_PATH . '/controllers/Admin/DashboardController.php';
require_once APP_PATH . '/controllers/Admin/UserController.php';
require_once APP_PATH . '/controllers/AdminCourseController.php';
require_once APP_PATH . '/controllers/AdminCategoryController.php';
require_once APP_PATH . '/controllers/AdminEnrollmentController.php';
require_once APP_PATH . '/controllers/AdminBadgeController.php';
require_once APP_PATH . '/controllers/AdminCertificateController.php';
require_once APP_PATH . '/controllers/Pengajar/DashboardController.php';
require_once APP_PATH . '/controllers/Pengajar/CourseController.php';
require_once APP_PATH . '/controllers/Pengajar/ModuleController.php';
require_once APP_PATH . '/controllers/Pengajar/QuizController.php';
require_once APP_PATH . '/controllers/Peserta/DashboardController.php';
require_once APP_PATH . '/controllers/Peserta/CourseController.php';
require_once APP_PATH . '/controllers/Peserta/ModuleController.php';
require_once APP_PATH . '/controllers/Peserta/QuizController.php';

// Load helpers
require_once APP_PATH . '/helpers/helpers.php';

// Load routes (Router class now available)
require_once APP_PATH . '/config/routes.php';

// Get request URI and method
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remove base path if exists
$basePath = '/LearnSphere/public';
if (strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
}

// Ensure URI starts with /
if (empty($requestUri) || $requestUri[0] !== '/') {
    $requestUri = '/' . $requestUri;
}

// Dispatch request
$router->dispatch($requestUri, $requestMethod);
