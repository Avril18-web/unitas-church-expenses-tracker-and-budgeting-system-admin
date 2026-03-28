<?php
include_once 'connection.php';

header('Content-Type: application/json');

$budget_id = $_POST['budget_id'] ?? null;
$category_id = $_POST['category_id'] ?? null;
$allocated_amount = $_POST['allocated_amount'] ?? null;
$budget_month = $_POST['budget_month'] ?? null;
$start_date = $_POST['start_date'] ?? null;
$end_date = $_POST['end_date'] ?? null;

if (!$budget_id || !$allocated_amount) {
    echo json_encode([
        "status" => "error",
        "message" => "Budget ID and amount are required."
    ]);
    exit;
}

try {
    if (!$category_id) {
        $lookup = $conn->prepare("SELECT category_id FROM budget WHERE budget_id = ?");
        $lookup->bindParam(1, $budget_id);
        $lookup->execute();
        $existing = $lookup->fetch(PDO::FETCH_ASSOC);
        $category_id = $existing['category_id'] ?? null;
    }

    if (!$category_id) {
        echo json_encode([
            "status" => "error",
            "message" => "Budget category could not be determined."
        ]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE budget SET category_id=?, allocated_amount=?, budget_month=?, start_date=?, end_date=? WHERE budget_id=?");
    $stmt->bindParam(1, $category_id);
    $stmt->bindParam(2, $allocated_amount);
    $stmt->bindParam(3, $budget_month);
    $stmt->bindParam(4, $start_date);
    $stmt->bindParam(5, $end_date);
    $stmt->bindParam(6, $budget_id);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Budget updated successfully."
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to update budget."
    ]);
}
?>
