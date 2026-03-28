<?php
include_once 'connection.php';

header('Content-Type: application/json');

$category_id = $_POST['category_id'] ?? null;
$source = $_POST['source'] ?? null;
$amount = $_POST['amount'] ?? null;
$date = $_POST['date'] ?? ($_POST['date_received'] ?? null);

if (!$category_id || !$source || !$amount || !$date) {
    echo json_encode([
        "status" => "error",
        "message" => "All income fields are required."
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO income(category_id, source, amount, date) VALUES (?, ?, ?, ?)");
    $stmt->bindParam(1, $category_id);
    $stmt->bindParam(2, $source);
    $stmt->bindParam(3, $amount);
    $stmt->bindParam(4, $date);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Income added successfully."
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to add income."
    ]);
}
?>
