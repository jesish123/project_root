<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login to perform this action.']);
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
    // Check if user is registered
    if (!is_user_registered($conn, $event_id, $user_id)) {
        echo json_encode(['success' => false, 'message' => 'You are not registered for this event.']);
        exit;
    }

    // Check if event is past (optional: prevent unregistering from past events?)
    // For now, allowing unregistration even if past, to clean up history if needed.
    
    // Unregister user
    $stmt = $conn->prepare("DELETE FROM registrations WHERE event_id = ? AND user_id = ?");
    if ($stmt->execute([$event_id, $user_id])) {
        echo json_encode(['success' => true, 'message' => 'Successfully unregistered from event.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Unregistration failed. Please try again.']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}
