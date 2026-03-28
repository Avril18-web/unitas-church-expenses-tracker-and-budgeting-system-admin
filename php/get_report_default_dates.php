<?php
include_once 'connection.php';

header('Content-Type: application/json');

try {
    $incomeStmt = $conn->query("SELECT MAX(date) AS max_income_date FROM income");
    $incomeMax = $incomeStmt->fetch(PDO::FETCH_ASSOC)['max_income_date'] ?? null;

    $expenseStmt = $conn->query("SELECT MAX(date_requested) AS max_expense_date FROM expense_request");
    $expenseMax = $expenseStmt->fetch(PDO::FETCH_ASSOC)['max_expense_date'] ?? null;

    $dates = array_filter([$incomeMax, $expenseMax]);
    $endDate = !empty($dates) ? max($dates) : date('Y-m-d');

    $startDateObj = new DateTime($endDate);
    $startDateObj->modify('-30 days');

    echo json_encode([
        "startDate" => $startDateObj->format('Y-m-d'),
        "endDate" => $endDate
    ]);
} catch (PDOException $e) {
    $today = date('Y-m-d');
    $startDateObj = new DateTime($today);
    $startDateObj->modify('-30 days');

    echo json_encode([
        "startDate" => $startDateObj->format('Y-m-d'),
        "endDate" => $today
    ]);
}
?>
