<?php
include_once 'connection.php';

header('Content-Type: application/json');

$budget_id = $_POST['budget_id'] ?? null;

if (!$budget_id) {
    echo json_encode([
        "status" => "error",
        "message" => "No budget selected."
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM budget WHERE budget_id=?");
    $stmt->bindParam(1, $budget_id);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Budget deleted successfully."
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to delete budget."
    ]);
}
?>
