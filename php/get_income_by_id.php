<?php
include_once 'connection.php';

header('Content-Type: application/json');

$income_id = $_GET['income_id'] ?? ($_POST['income_id'] ?? ($_POST['id'] ?? null));

if (!$income_id) {
    echo json_encode([
        "status" => "error",
        "message" => "Income ID is required."
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM income WHERE income_id=?");
    $stmt->bindParam(1, $income_id);
    $stmt->execute();
    $income = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$income) {
        echo json_encode([
            "status" => "error",
            "message" => "Income record not found."
        ]);
        exit;
    }

    echo json_encode($income);
} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to load income record."
    ]);
}
?>
