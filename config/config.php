<?php
/**
 * Application Configuration
 * Global settings and session management
 */

// Must be set before session_start
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);

// Set to 1 ONLY if HTTPS is enabled
ini_set('session.cookie_secure', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 1 : 0);




if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



define('SITE_NAME', 'Event Management System');

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'];

// Automatically detect the base path (works on localhost and server with user directories)
$script_dir = dirname($_SERVER['SCRIPT_NAME']);
// Remove /public from the end if present to get project root
$base_path = preg_replace('#/public$#', '', $script_dir);

define('BASE_URL', $protocol . $host . $base_path . '/public');
define('ASSET_URL', $protocol . $host . $base_path . '/assets');



// SHOW errors only on localhost
if ($host === 'localhost') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}


date_default_timezone_set('Asia/Kathmandu');
