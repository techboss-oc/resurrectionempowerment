<?php
// Core Helper Functions
require_once __DIR__ . '/../config/database.php';

/**
 * Sanitize input data
 */
function sanitize($input)
{
    if (is_array($input)) {
        foreach ($input as $key => $value) {
            $input[$key] = sanitize($value);
        }
        return $input;
    }
    return htmlspecialchars(strip_tags(trim($input)));
}

/**
 * Redirect to a specific URL
 */
function redirect($url)
{
    header("Location: " . BASE_URL . "/" . $url);
    exit;
}

/**
 * Send JSON response
 */
function json_response($data, $status = 200)
{
    header('Content-Type: application/json');
    http_response_code($status);
    echo json_encode($data);
    exit;
}

/**
 * Format money to NGN
 */
function format_money($amount)
{
    return '₦' . number_format($amount, 2);
}

/**
 * Generate a random reference string
 */
function generate_reference($prefix = 'REF')
{
    return $prefix . '_' . uniqid() . bin2hex(random_bytes(4));
}

/**
 * Get current user ID from session
 */
function get_user_id()
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Check if user is logged in
 */
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

/**
 * Require login middleware
 */
function require_login()
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

/**
 * Check if user is admin
 */
function is_admin()
{
    return isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin');
}

/**
 * Require admin middleware
 */
function require_admin()
{
    if (!is_admin()) {
        redirect('login.php');
    }
}

/**
 * Flash Message (Set)
 */
function set_flash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type, // success, error, info
        'message' => $message
    ];
}

/**
 * Flash Message (Get and Clear)
 */
function get_flash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
