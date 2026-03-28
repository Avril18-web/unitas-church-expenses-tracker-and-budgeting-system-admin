<?php
include_once 'connection.php';

header('Content-Type: application/json');

$category_id = $_POST['category_id'] ?? null;
$category_name = trim($_POST['category_name'] ?? '');
$allocated_amount = $_POST['allocated_amount'] ?? null;
$budget_mode = $_POST['budget_mode'] ?? 'monthly';
$budget_month = $_POST['budget_month'] ?? null;
$start_date = $_POST['start_date'] ?? null;
$end_date = $_POST['end_date'] ?? null;

if ($budget_mode === 'monthly' && !$budget_month) {
    $budget_month = date('Y-m');
}

$isPeriodInvalid = $budget_mode === 'range'
    ? (!$start_date || !$end_date)
    : !$budget_month;

if ((!$category_id && $category_name === '') || !$allocated_amount || $isPeriodInvalid) {
    echo json_encode([
        "status" => "error",
        "message" => "Please complete all required budget fields."
    ]);
    exit;
}

try {
    if (!$category_id && $category_name !== '') {
        $lookup = $conn->prepare("SELECT category_id FROM category WHERE category_name = ?");
        $lookup->bindParam(1, $category_name);
        $lookup->execute();
        $existing = $lookup->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            $category_id = $existing['category_id'];
        } else {
            $description = $category_name . " budget category";
            $createCategory = $conn->prepare("INSERT INTO category(category_name, description) VALUES (?, ?)");
            $createCategory->bindParam(1, $category_name);
            $createCategory->bindParam(2, $description);
            $createCategory->execute();
            $category_id = $conn->lastInsertId();
        }
    }

    $stmt = $conn->prepare("INSERT INTO budget(category_id, allocated_amount, budget_month, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bindParam(1, $category_id);
    $stmt->bindParam(2, $allocated_amount);
    $stmt->bindParam(3, $budget_month);
    $stmt->bindParam(4, $start_date);
    $stmt->bindParam(5, $end_date);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Budget added successfully."
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to add budget."
    ]);
}
?>
