<?php
require_once __DIR__ . '/../config/twig.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

require_once __DIR__ . '/../includes/header.php';

// Handle search
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$params = [];

$sql = "
    SELECT e.*, u.username as creator_name,
           (SELECT COUNT(*) FROM registrations WHERE event_id = e.id) as registration_count
    FROM events e
    JOIN users u ON e.created_by = u.id
";

if (!empty($search_query)) {
    $sql .= " WHERE e.title LIKE :search OR e.description LIKE :search";
    $params[':search'] = '%' . $search_query . '%';
}

$sql .= " ORDER BY e.event_date ASC, e.event_time ASC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();

// Render template
echo $twig->render('events/index.twig', [
    'events' => $events,
    'search_query' => $search_query
]);

require_once __DIR__ . '/../includes/footer.php';


