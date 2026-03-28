<?php
include_once 'connection.php';

header('Content-Type: application/json');

function getApplicableBudget(PDO $conn, array $request) {
    $categoryId = $request['category_id'];
    $requestDate = $request['date_requested'];
    $requestMonth = date('Y-m', strtotime($requestDate));

    $stmt = $conn->prepare("
        SELECT *
        FROM budget
        WHERE category_id = ?
          AND (
              (budget_month IS NOT NULL AND budget_month = ?)
              OR
              (budget_month IS NULL AND start_date IS NOT NULL AND end_date IS NOT NULL AND ? BETWEEN start_date AND end_date)
          )
        ORDER BY budget_id DESC
        LIMIT 1
    ");
    $stmt->execute([$categoryId, $requestMonth, $requestDate]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getApprovedSpentForBudget(PDO $conn, array $budget, int $requestId) {
    if (!empty($budget['budget_month'])) {
        $stmt = $conn->prepare("
            SELECT IFNULL(SUM(amount), 0) AS spent
            FROM expense_request
            WHERE category_id = ?
              AND status = 'Approved'
              AND request_id <> ?
              AND DATE_FORMAT(date_requested, '%Y-%m') = ?
        ");
        $stmt->execute([$budget['category_id'], $requestId, $budget['budget_month']]);
    } else {
        $stmt = $conn->prepare("
            SELECT IFNULL(SUM(amount), 0) AS spent
            FROM expense_request
            WHERE category_id = ?
              AND status = 'Approved'
              AND request_id <> ?
              AND date_requested BETWEEN ? AND ?
        ");
        $stmt->execute([$budget['category_id'], $requestId, $budget['start_date'], $budget['end_date']]);
    }

    return (float) ($stmt->fetch(PDO::FETCH_ASSOC)['spent'] ?? 0);
}

$request_id = $_POST['request_id'] ?? null;
$action = $_POST['action'] ?? null;

if (!$request_id || !$action) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid expense request action."
    ]);
    exit;
}

if ($action == "approve") {
    $status = "Approved";
    $approvedDateSql = "NOW()";
} else if ($action == "reject") {
    $status = "Rejected";
    $approvedDateSql = "NULL";
} else {
    $status = "Pending";
    $approvedDateSql = "NULL";
}

try {
    if ($action === "approve") {
        $requestStmt = $conn->prepare("
            SELECT request_id, category_id, amount, date_requested
            FROM expense_request
            WHERE request_id = ?
        ");
        $requestStmt->execute([$request_id]);
        $requestData = $requestStmt->fetch(PDO::FETCH_ASSOC);

        if (!$requestData) {
            echo json_encode([
                "status" => "error",
                "message" => "Expense request not found."
            ]);
            exit;
        }

        $budget = getApplicableBudget($conn, $requestData);

        if (!$budget) {
            echo json_encode([
                "status" => "error",
                "message" => "No matching budget found for this request."
            ]);
            exit;
        }

        $spent = getApprovedSpentForBudget($conn, $budget, (int) $request_id);
        $remaining = (float) $budget['allocated_amount'] - $spent;

        if ((float) $requestData['amount'] > $remaining) {
            echo json_encode([
                "status" => "error",
                "message" => "Cannot approve. Remaining budget is only " . number_format($remaining, 2) . "."
            ]);
            exit;
        }
    }

    $stmt = $conn->prepare("UPDATE expense_request SET status=?, approved_date=" . $approvedDateSql . " WHERE request_id=?");
    $stmt->bindParam(1, $status);
    $stmt->bindParam(2, $request_id);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Expense request " . strtolower($status) . "."
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to update expense request."
    ]);
}
?>
