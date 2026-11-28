
<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

try {
    $database = new Database();
    $db = $database->connect();

    $sql = "SELECT
                e.event_id,
                e.event_name,
                e.description,
                e.location,
                e.event_date,
                c.category_name
            FROM events e
            LEFT JOIN categories c
                ON e.category_id = c.category_id
            ORDER BY e.event_date ASC";

    $stmt = $db->query($sql);
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'total' => count($events),
        'events' => $events
    ], JSON_PRETTY_PRINT);

} catch (Exception $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve events.'
    ]);
}
?>
