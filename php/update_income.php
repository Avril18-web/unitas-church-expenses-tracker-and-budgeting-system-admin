<?php
include_once 'connection.php';

header('Content-Type: application/json');

$income_id = $_POST['income_id'] ?? ($_POST['id'] ?? null);
$category_id = $_POST['category_id'] ?? null;
$source = $_POST['source'] ?? null;
$amount = $_POST['amount'] ?? null;
$date = $_POST['date'] ?? ($_POST['date_received'] ?? null);

if (!$income_id || !$category_id || !$source || !$amount || !$date) {
    echo json_encode([
        "status" => "error",
        "message" => "All update fields are required."
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("UPDATE income SET category_id=?, source=?, amount=?, date=? WHERE income_id=?");
    $stmt->bindParam(1, $category_id);
    $stmt->bindParam(2, $source);
    $stmt->bindParam(3, $amount);
    $stmt->bindParam(4, $date);
    $stmt->bindParam(5, $income_id);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Income updated successfully."
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to update income."
    ]);
}
?>
