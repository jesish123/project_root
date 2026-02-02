<?php
require_once __DIR__ . '/../config/twig.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';


// Check if user is logged in
if (!is_logged_in()) {
    set_flash_message('Please login to view your events.', 'error');
    redirect('login.php');
}

// Admins don't have registered events
if (is_admin()) {
    redirect('index.php');
}

// Fetch user's registered events
$stmt = $conn->prepare("
    SELECT e.*, r.registration_date,
           (SELECT COUNT(*) FROM registrations WHERE event_id = e.id) as registration_count
    FROM events e
    JOIN registrations r ON e.id = r.event_id
    WHERE r.user_id = ?
    ORDER BY e.event_date ASC, e.event_time ASC
");
$stmt->execute([$_SESSION['user_id']]);
$events = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';

// Render template
echo $twig->render('events/my_events.twig', [
    'events' => $events
]);

require_once __DIR__ . '/../includes/footer.php';
