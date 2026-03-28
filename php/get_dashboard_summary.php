<?php
include_once 'connection.php';

try {
    $stmt = $conn->prepare("SELECT IFNULL(SUM(amount), 0) AS totalIncome FROM income");
    $stmt->execute();
    $totalIncome = $stmt->fetch(PDO::FETCH_ASSOC)['totalIncome'];

    $stmt = $conn->prepare("SELECT IFNULL(SUM(amount), 0) AS totalExpenses FROM expense_request WHERE status='Approved'");
    $stmt->execute();
    $totalExpenses = $stmt->fetch(PDO::FETCH_ASSOC)['totalExpenses'];

    $stmt = $conn->prepare("SELECT IFNULL(SUM(allocated_amount), 0) AS totalBudget FROM budget");
    $stmt->execute();
    $totalBudget = $stmt->fetch(PDO::FETCH_ASSOC)['totalBudget'];

    echo json_encode([
        "totalIncome" => $totalIncome,
        "totalExpenses" => $totalExpenses,
        "totalBudget" => $totalBudget
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "totalIncome" => 0,
        "totalExpenses" => 0,
        "totalBudget" => 0
    ]);
}
?>
