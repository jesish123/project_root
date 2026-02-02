<?php
require_once __DIR__ . '/../config/twig.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';


$event_id = intval($_GET['id'] ?? 0);

// Fetch event with creator information
$stmt = $conn->prepare("
    SELECT e.*, u.username as creator_name
    FROM events e
    JOIN users u ON e.created_by = u.id
    WHERE e.id = ?
");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    set_flash_message('Event not found.', 'error');
    redirect('index.php');
}

// Fetch registrations if admin
$registrations = [];
if (is_admin()) {
    $stmt = $conn->prepare("
        SELECT r.*, u.username, u.email
        FROM registrations r
        JOIN users u ON r.user_id = u.id
        WHERE r.event_id = ?
        ORDER BY r.registration_date DESC
    ");
    $stmt->execute([$event_id]);
    $registrations = $stmt->fetchAll();
}

require_once __DIR__ . '/../includes/header.php';

// Render template
echo $twig->render('events/view.twig', [
    'event' => $event,
    'registrations' => $registrations
]);

require_once __DIR__ . '/../includes/footer.php';

