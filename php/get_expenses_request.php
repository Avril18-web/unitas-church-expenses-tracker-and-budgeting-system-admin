<?php
include_once 'connection.php';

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

$stmt = $conn->prepare("
    SELECT 
        e.request_id,
        e.category_id,
        c.category_name,
        e.amount,
        e.description,
        e.date_requested,
        e.approved_date,
        e.status,
        e.user_id
    FROM expense_request e
    LEFT JOIN category c ON e.category_id = c.category_id
    ORDER BY e.request_id DESC
");
$stmt->execute();
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($expenses as &$expense) {
    $expense['can_approve'] = true;
    $expense['budget_message'] = '';
    $expense['remaining_budget'] = null;

    if (strcasecmp($expense['status'], 'Pending') !== 0) {
        continue;
    }

    $budget = getApplicableBudget($conn, $expense);

    if (!$budget) {
        $expense['can_approve'] = false;
        $expense['budget_message'] = 'No matching budget';
        continue;
    }

    $spent = getApprovedSpentForBudget($conn, $budget, (int) $expense['request_id']);
    $remaining = (float) $budget['allocated_amount'] - $spent;
    $expense['remaining_budget'] = $remaining;

    if ((float) $expense['amount'] > $remaining) {
        $expense['can_approve'] = false;
        $expense['budget_message'] = 'Insufficient budget';
    }
}

echo json_encode($expenses);
?>
