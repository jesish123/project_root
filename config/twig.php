<?php
/**
 * Twig Template Engine Configuration
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Initialize Twig
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => false, // Set to __DIR__ . '/../cache' in production
    'debug' => true,
    'auto_reload' => true,
]);

// Add debug extension
$twig->addExtension(new \Twig\Extension\DebugExtension());

// Add global variables
$twig->addGlobal('session', $_SESSION);
$twig->addGlobal('base_url', BASE_URL);
$twig->addGlobal('asset_url', ASSET_URL);
$twig->addGlobal('site_name', SITE_NAME);

// Add custom functions
$twig->addFunction(new \Twig\TwigFunction('is_logged_in', 'is_logged_in'));
$twig->addFunction(new \Twig\TwigFunction('is_admin', 'is_admin'));
$twig->addFunction(new \Twig\TwigFunction('sanitize_output', 'sanitize_output'));
$twig->addFunction(new \Twig\TwigFunction('format_date', 'format_date'));
$twig->addFunction(new \Twig\TwigFunction('format_time', 'format_time'));
$twig->addFunction(new \Twig\TwigFunction('is_event_past', 'is_event_past'));
$twig->addFunction(new \Twig\TwigFunction('get_registration_count', function($event_id) use ($conn) {
    return get_registration_count($conn, $event_id);
}));
$twig->addFunction(new \Twig\TwigFunction('is_user_registered', function($event_id, $user_id) use ($conn) {
    return is_user_registered($conn, $event_id, $user_id);
}));
$twig->addFunction(new \Twig\TwigFunction('generate_csrf_token', 'generate_csrf_token'));
$twig->addFunction(new \Twig\TwigFunction('get_flash_message', 'get_flash_message'));

// Add custom filters
$twig->addFilter(new \Twig\TwigFilter('sanitize', 'sanitize_output'));
