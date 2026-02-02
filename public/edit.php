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

// Fetch event
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    set_flash_message('Event not found.', 'error');
    redirect('index.php');
}

$errors = [];
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $event_date = $_POST['event_date'] ?? '';
        $event_time = $_POST['event_time'] ?? '';
        $capacity = intval($_POST['capacity'] ?? 0);
        
        $form_data = compact('title', 'description', 'category', 'location', 'event_date', 'event_time', 'capacity');
        
        // Validation
        if (empty($title)) {
            $errors[] = 'Event title is required.';
        }
        if (empty($description)) {
            $errors[] = 'Event description is required.';
        }
        if (empty($category)) {
            $errors[] = 'Event category is required.';
        }
        if (empty($location)) {
            $errors[] = 'Event location is required.';
        }
        if (empty($event_date)) {
            $errors[] = 'Event date is required.';
        }
        if (empty($event_time)) {
            $errors[] = 'Event time is required.';
        }
        if ($capacity < 1) {
            $errors[] = 'Capacity must be at least 1.';
        }
        
        // Image Upload
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($_FILES['image']['type'], $allowed_types)) {
                $errors[] = 'Invalid image type. Only JPG, PNG, and GIF are allowed.';
            } elseif ($_FILES['image']['size'] > $max_size) {
                $errors[] = 'Image size too large. Maximum 5MB allowed.';
            } else {
                $upload_dir = __DIR__ . '/../assets/uploads/events';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = uniqid('event_') . '.' . $extension;
                $target_path = $upload_dir . '/' . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image_path = 'assets/uploads/events/' . $filename;
                } else {
                    $errors[] = 'Failed to upload image.';
                }
            }
        }
        
        // Update event
        if (empty($errors)) {
            $sql = "UPDATE events SET title = ?, description = ?, category = ?, location = ?, event_date = ?, event_time = ?, capacity = ?";
            $params = [$title, $description, $category, $location, $event_date, $event_time, $capacity];
            
            if ($image_path) {
                $sql .= ", image_path = ?";
                $params[] = $image_path;
            }
            
            $sql .= " WHERE id = ?";
            $params[] = $event_id;
            
            $stmt = $conn->prepare($sql);
            
            if ($stmt->execute($params)) {
                set_flash_message('Event updated successfully!', 'success');
                redirect('view.php?id=' . $event_id);
            } else {
                $errors[] = 'Failed to update event. Please try again.';
            }
        }
    }
}

$categories = ['Technology', 'Business', 'Entertainment', 'Sports', 'Arts', 'Education', 'Health', 'Other'];

require_once __DIR__ . '/../includes/header.php';

// Render template
echo $twig->render('events/edit.twig', [
    'errors' => $errors,
    'form_data' => $form_data,
    'event' => $event,
    'categories' => $categories
]);

require_once __DIR__ . '/../includes/footer.php';
