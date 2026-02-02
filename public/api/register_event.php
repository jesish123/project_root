<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login to register.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Verify CSRF token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'message' => 'Invalid security token.']);
    exit;
}

$event_id = intval($_POST['event_id'] ?? 0);
$user_id = $_SESSION['user_id'];

if ($event_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid event.']);
    exit;
}

try {
    // Check if event exists and is not past
    $stmt = $conn->prepare("SELECT event_date, capacity, title FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();

    if (!$event) {
        echo json_encode(['success' => false, 'message' => 'Event not found.']);
        exit;
    }

    if (is_event_past($event['event_date'])) {
        echo json_encode(['success' => false, 'message' => 'Cannot register for past events.']);
        exit;
    }

    // Check if already registered
    if (is_user_registered($conn, $event_id, $user_id)) {
        echo json_encode(['success' => false, 'message' => 'You are already registered for this event.']);
        exit;
    }

    // Check capacity
    $current_count = get_registration_count($conn, $event_id);
    if ($current_count >= $event['capacity']) {
        echo json_encode(['success' => false, 'message' => 'Event is full.']);
        exit;
    }

    // Register user
    $stmt = $conn->prepare("INSERT INTO registrations (event_id, user_id) VALUES (?, ?)");
    if ($stmt->execute([$event_id, $user_id])) {
        echo json_encode(['success' => true, 'message' => 'Successfully registered for ' . $event['title']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}
