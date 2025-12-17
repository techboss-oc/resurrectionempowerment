<?php
// Dynamic Base URL Detection
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];

// Calculate relative path from document root to project root
// This allows the app to work in root (example.com) or subfolder (example.com/app) automatically
$project_root = str_replace('\\', '/', dirname(__DIR__));
$doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$script_path = str_ireplace($doc_root, '', $project_root); // Case-insensitive replace for Windows safety

// Ensure no double slashes or trailing slashes
$script_path = trim($script_path, '/');
$base_url = $protocol . '://' . $host;
if (!empty($script_path)) {
    $base_url .= '/' . $script_path;
}

define('BASE_URL', $base_url);

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'resurrection');

// Site Information
define('SITE_NAME', 'Resurrection Empowerment');

// Path Constants
define('ROOT_PATH', dirname(__DIR__));
define('ASSETS_PATH', BASE_URL . '/assets');

// Timezone
date_default_timezone_set('Africa/Lagos');

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error Reporting (Turn off in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
