<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

$query = trim($_GET['query'] ?? '');

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT id, title, category, event_date 
        FROM events 
        WHERE title LIKE ? 
        ORDER BY event_date ASC 
        LIMIT 5
    ");
    
    $search_param = "%$query%";
    $stmt->execute([$search_param]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($results);
} catch (PDOException $e) {
    echo json_encode([]);
}
