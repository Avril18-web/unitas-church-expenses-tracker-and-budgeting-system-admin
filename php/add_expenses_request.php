<?php
include_once 'connection.php';

header('Content-Type: application/json');

$category_id = $_POST['category_id'] ?? null;
$amount = $_POST['amount'] ?? null;
$description = $_POST['description'] ?? null;
$date_requested = $_POST['date_requested'] ?? date("Y-m-d");
$status = $_POST['status'] ?? 'Pending';
$user_id = $_POST['user_id'] ?? 1;

if (!$category_id || !$amount || !$description) {
    echo json_encode([
        "status" => "error",
        "message" => "Please fill all required expense fields."
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO expense_request(category_id, amount, description, date_requested, status, user_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bindParam(1, $category_id);
    $stmt->bindParam(2, $amount);
    $stmt->bindParam(3, $description);
    $stmt->bindParam(4, $date_requested);
    $stmt->bindParam(5, $status);
    $stmt->bindParam(6, $user_id);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Expense request added successfully."
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to add expense request."
    ]);
}
?>
