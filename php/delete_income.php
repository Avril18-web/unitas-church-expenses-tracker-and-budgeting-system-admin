<?php
include_once 'connection.php';

header('Content-Type: application/json');

$income_id = $_POST['income_id'] ?? ($_POST['id'] ?? null);
$ids = $_POST['ids'] ?? null;

try {
    if (is_array($ids) && count($ids) > 0) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $conn->prepare("DELETE FROM income WHERE income_id IN ($placeholders)");
        $stmt->execute(array_values($ids));

        echo json_encode([
            "status" => "success",
            "message" => "Selected income records deleted successfully."
        ]);
        exit;
    }

    if (!$income_id) {
        echo json_encode([
            "status" => "error",
            "message" => "No income record selected."
        ]);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM income WHERE income_id=?");
    $stmt->bindParam(1, $income_id);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Income deleted successfully."
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to delete income."
    ]);
}
?>
