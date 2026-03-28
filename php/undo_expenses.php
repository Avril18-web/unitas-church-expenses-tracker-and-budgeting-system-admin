<?php
include_once 'connection.php';

header('Content-Type: application/json');

$request_id = $_POST['request_id'] ?? null;

if (!$request_id) {
    echo json_encode([
        "status" => "error",
        "message" => "No expense request selected."
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("UPDATE expense_request SET status='Pending', approved_date=NULL WHERE request_id=?");
    $stmt->bindParam(1, $request_id);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Expense request returned to pending."
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to undo expense request."
    ]);
}
?>
