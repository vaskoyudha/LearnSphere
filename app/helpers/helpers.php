<?php
/**
 * Helper Functions
 */

/**
 * Escape HTML output
 */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: {$url}");
    exit;
}

/**
 * Get base URL
 */
function base_url($path = '') {
    return BASE_URL . ($path ? '/' . ltrim($path, '/') : '');
}

/**
 * Get assets URL
 */
function asset($path) {
    return ASSETS_URL . '/' . ltrim($path, '/');
}

/**
 * Get current URL
 */
function current_url() {
    return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") 
           . "://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
}

/**
 * Format date in Indonesian
 */
function format_date($date, $format = 'd F Y') {
    if (!$date) return '-';
    
    $months = [
        'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
        'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
        'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
        'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
    ];
    
    $englishDate = date($format, strtotime($date));
    return str_replace(array_keys($months), array_values($months), $englishDate);
}

/**
 * Format currency (Rupiah)
 */
function format_rupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Time ago helper
 */
function time_ago($datetime) {
    $timestamp = strtotime($datetime);
    $difference = time() - $timestamp;
    
    if ($difference < 60) {
        return 'Baru saja';
    } elseif ($difference < 3600) {
        $mins = floor($difference / 60);
        return $mins . ' menit yang lalu';
    } elseif ($difference < 86400) {
        $hours = floor($difference / 3600);
        return $hours . ' jam yang lalu';
    } elseif ($difference < 604800) {
        $days = floor($difference / 86400);
        return $days . ' hari yang lalu';
    } else {
        return format_date($datetime);
    }
}

/**
 * Generate random string
 */
function str_random($length = 16) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Upload file helper
 */
function upload_file($file, $directory, $allowedTypes = []) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!empty($allowedTypes) && !in_array($extension, $allowedTypes)) {
        return false;
    }
    
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = $directory . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $filename;
    }
    
    return false;
}

/**
 * Generate slug from string
 */
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    
    return empty($text) ? 'n-a' : $text;
}

/**
 * Truncate text
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    
    return substr($text, 0, $length) . $suffix;
}

/**
 * Old input (for form repopulation after validation)
 */
function old($key, $default = '') {
    return Session::get('_old_input_' . $key, $default);
}

/**
 * Store old input
 */
function store_old_input($data) {
    foreach ($data as $key => $value) {
        Session::flash('_old_input_' . $key, $value);
    }
}

/**
 * Get validation error
 */
function error($field) {
    $errors = Session::flash('errors');
    return $errors[$field][0] ?? '';
}

/**
 * Check if field has error
 */
function has_error($field) {
    $errors = Session::flash('errors');
    return isset($errors[$field]);
}
