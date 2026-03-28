<?php
include 'connection.php';

try {
    $stmt = $conn->query("
        SELECT r.request_id, c.category_name, r.amount, r.description, r.status, r.date_requested
        FROM expense_request r
        LEFT JOIN category c ON r.category_id = c.category_id
        ORDER BY r.date_requested DESC
        LIMIT 5
    ");
    
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!$requests) {
        $requests = [];
    }
    
    // Ensure proper data format
    $requests = array_map(function($item) {
        return [
            'request_id' => $item['request_id'],
            'category_name' => $item['category_name'] ?: 'N/A',
            'amount' => floatval($item['amount']),
            'description' => $item['description'],
            'status' => $item['status'],
            'date_requested' => $item['date_requested']
        ];
    }, $requests);
    
    header('Content-Type: application/json');
    echo json_encode($requests);
} catch(PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode([]);
}
?>
