<?php
/**
 * LearnSphere Configuration
 */

// Application settings
define('APP_NAME', 'LearnSphere');
define('APP_TAGLINE', 'Your Universe of Knowledge');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development'); // development, production

// URL settings
define('BASE_URL', 'http://localhost/LearnSphere/public');
define('ASSETS_URL', BASE_URL . '/assets');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error reporting
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// File upload settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_DOCUMENT_TYPES', ['pdf', 'doc', 'docx', 'ppt', 'pptx']);

// Pagination
define('ITEMS_PER_PAGE', 12);

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_lifetime', 0);

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_MIN_LENGTH', 8);
