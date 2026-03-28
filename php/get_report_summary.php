<?php
include_once 'connection.php';

try {
    $incomeConditions = [];
    $incomeParams = [];
    $expenseConditions = ["status = 'Approved'"];
    $expenseParams = [];

    if (!empty($_GET['startDate'])) {
        $incomeConditions[] = "date >= ?";
        $incomeParams[] = $_GET['startDate'];
        $expenseConditions[] = "date_requested >= ?";
        $expenseParams[] = $_GET['startDate'];
    }

    if (!empty($_GET['endDate'])) {
        $incomeConditions[] = "date <= ?";
        $incomeParams[] = $_GET['endDate'];
        $expenseConditions[] = "date_requested <= ?";
        $expenseParams[] = $_GET['endDate'];
    }

    if (!empty($_GET['category_id'])) {
        $incomeConditions[] = "category_id = ?";
        $incomeParams[] = $_GET['category_id'];
        $expenseConditions[] = "category_id = ?";
        $expenseParams[] = $_GET['category_id'];
    }

    $incomeWhere = empty($incomeConditions) ? "" : " WHERE " . implode(" AND ", $incomeConditions);
    $expenseWhere = " WHERE " . implode(" AND ", $expenseConditions);

    $stmt = $conn->prepare("SELECT IFNULL(SUM(amount), 0) AS totalIncome FROM income" . $incomeWhere);
    $stmt->execute($incomeParams);
    $totalIncome = $stmt->fetch(PDO::FETCH_ASSOC)['totalIncome'];

    $stmt = $conn->prepare("SELECT IFNULL(SUM(amount), 0) AS totalExpenses FROM expense_request" . $expenseWhere);
    $stmt->execute($expenseParams);
    $totalExpenses = $stmt->fetch(PDO::FETCH_ASSOC)['totalExpenses'];

    $netBalance = $totalIncome - $totalExpenses;

    echo json_encode([
        "totalIncome" => $totalIncome,
        "totalExpenses" => $totalExpenses,
        "netBalance" => $netBalance
    ]);
} catch(PDOException $e) {
    echo json_encode([
        "totalIncome" => 0,
        "totalExpenses" => 0,
        "netBalance" => 0
    ]);
}
?>
