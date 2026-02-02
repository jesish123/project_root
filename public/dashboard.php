<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/twig.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Ensure user is logged in
if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new \Twig\Environment($loader);
$twig->addGlobal('session', $_SESSION);

$error = '';
$success = '';


if ($_SESSION['user']['role'] === 'admin') {
    $stmt = $conn->query("
        SELECT r.*, et.event_type, u.name AS user_name
        FROM event_registrations r
        JOIN event_types et ON r.event_type_id = et.id
        JOIN users u ON r.user_id = u.id
        ORDER BY r.registration_date DESC
    ");
    $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $conn->prepare("
        SELECT r.*, et.event_type
        FROM event_registrations r
        JOIN event_types et ON r.event_type_id = et.id
        WHERE r.user_id = :user_id
        ORDER BY r.registration_date DESC
    ");
    $stmt->execute([':user_id' => $_SESSION['user']['id']]);
    $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


$stmt = $conn->query("SELECT * FROM event_types ORDER BY creation_date DESC");
$event_types = $stmt->fetchAll(PDO::FETCH_ASSOC);


require_once __DIR__ . '/../includes/header.php';

echo $twig->render('dashboard.twig', [
    'registrations' => $registrations,
    'event_types' => $event_types, 
    'csrf_token' => csrf_token(),
    'error' => $error,
    'success' => $success
]);

require_once __DIR__ . '/../includes/footer.php';
