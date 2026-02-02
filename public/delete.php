<?php
require_once __DIR__ . '/../config/twig.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

// Check if user is admin
if (!is_admin()) {
    set_flash_message('Access denied. Admin privileges required.', 'error');
    redirect('index.php');
}

$event_id = intval($_GET['id'] ?? 0);

// Verify CSRF token for POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash_message('Invalid security token.', 'error');
        redirect('index.php');
    }
    
    // Fetch event to verify it exists
    $stmt = $conn->prepare("SELECT id, title FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();
    
    if (!$event) {
        set_flash_message('Event not found.', 'error');
        redirect('index.php');
    }
    
    // Delete event (cascade will handle registrations)
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    if ($stmt->execute([$event_id])) {
        set_flash_message('Event "' . $event['title'] . '" deleted successfully.', 'success');
    } else {
        set_flash_message('Failed to delete event.', 'error');
    }
    
    redirect('index.php');
} else {
    // GET request - redirect to event view
    redirect('view.php?id=' . $event_id);
}
