<?php
require_once __DIR__ . '/../config/twig.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is admin
if (!is_admin()) {
    set_flash_message('Access denied. Admin privileges required.', 'error');
    redirect('index.php');
}

$selected_event_id = intval($_GET['event_id'] ?? 0);

// Fetch all events for filter dropdown
$stmt = $conn->query("
    SELECT id, title, event_date
    FROM events
    ORDER BY event_date DESC
");
$all_events = $stmt->fetchAll();

// Fetch registrations
$sql = "
    SELECT r.*, e.title as event_title, e.event_date, u.username, u.email, u.mobile
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    JOIN users u ON r.user_id = u.id
";

if ($selected_event_id > 0) {
    $sql .= " WHERE r.event_id = ?";
    $stmt = $conn->prepare($sql . " ORDER BY r.registration_date DESC");
    $stmt->execute([$selected_event_id]);
} else {
    $stmt = $conn->query($sql . " ORDER BY r.registration_date DESC");
}

$registrations = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';

// Render template
echo $twig->render('admin/manage_registrations.twig', [
    'registrations' => $registrations,
    'all_events' => $all_events,
    'selected_event_id' => $selected_event_id
]);

require_once __DIR__ . '/../includes/footer.php';
