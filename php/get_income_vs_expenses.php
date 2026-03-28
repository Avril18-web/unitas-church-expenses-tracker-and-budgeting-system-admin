<?php
include_once 'connection.php';

$months = [];
$income = [];
$expenses = [];

for ($m = 1; $m <= 12; $m++) {
    $month = str_pad($m, 2, "0", STR_PAD_LEFT);
    $yearMonth = date("Y") . "-" . $month;

    $months[] = date("M", strtotime($yearMonth . "-01"));

    $stmt = $conn->prepare("SELECT IFNULL(SUM(amount), 0) AS totalIncome FROM income WHERE DATE_FORMAT(date, '%Y-%m')=?");
    $stmt->bindParam(1, $yearMonth);
    $stmt->execute();
    $income[] = $stmt->fetch(PDO::FETCH_ASSOC)['totalIncome'];

    $stmt = $conn->prepare("SELECT IFNULL(SUM(amount), 0) AS totalExpenses FROM expense_request WHERE status='Approved' AND DATE_FORMAT(date_requested, '%Y-%m')=?");
    $stmt->bindParam(1, $yearMonth);
    $stmt->execute();
    $expenses[] = $stmt->fetch(PDO::FETCH_ASSOC)['totalExpenses'];
}

echo json_encode([
    "months" => $months,
    "income" => $income,
    "expenses" => $expenses
]);
?>