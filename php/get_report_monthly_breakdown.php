<?php
include_once 'connection.php';

header('Content-Type: application/json');

try {
    $startDate = $_GET['startDate'] ?? null;
    $endDate = $_GET['endDate'] ?? null;
    $categoryId = $_GET['category_id'] ?? null;

    if (!$categoryId) {
        echo json_encode([]);
        exit;
    }

    $incomeConditions = ["i.category_id = ?"];
    $expenseConditions = ["e.category_id = ?", "e.status = 'Approved'"];
    $incomeParams = [$categoryId];
    $expenseParams = [$categoryId];

    if (!empty($startDate)) {
        $incomeConditions[] = "i.date >= ?";
        $expenseConditions[] = "e.date_requested >= ?";
        $incomeParams[] = $startDate;
        $expenseParams[] = $startDate;
    }

    if (!empty($endDate)) {
        $incomeConditions[] = "i.date <= ?";
        $expenseConditions[] = "e.date_requested <= ?";
        $incomeParams[] = $endDate;
        $expenseParams[] = $endDate;
    }

    $incomeWhere = " WHERE " . implode(" AND ", $incomeConditions);
    $expenseWhere = " WHERE " . implode(" AND ", $expenseConditions);

    $categoryStmt = $conn->prepare("SELECT category_name FROM category WHERE category_id = ?");
    $categoryStmt->execute([$categoryId]);
    $category = $categoryStmt->fetch(PDO::FETCH_ASSOC);
    $categoryName = $category['category_name'] ?? 'Selected Category';

    $incomeStmt = $conn->prepare("
        SELECT DATE_FORMAT(i.date, '%Y-%m') AS report_month, IFNULL(SUM(i.amount), 0) AS total_amount
        FROM income i
        $incomeWhere
        GROUP BY DATE_FORMAT(i.date, '%Y-%m')
        ORDER BY report_month ASC
    ");
    $incomeStmt->execute($incomeParams);
    $incomeRows = $incomeStmt->fetchAll(PDO::FETCH_ASSOC);

    $expenseStmt = $conn->prepare("
        SELECT DATE_FORMAT(e.date_requested, '%Y-%m') AS report_month, IFNULL(SUM(e.amount), 0) AS total_amount
        FROM expense_request e
        $expenseWhere
        GROUP BY DATE_FORMAT(e.date_requested, '%Y-%m')
        ORDER BY report_month ASC
    ");
    $expenseStmt->execute($expenseParams);
    $expenseRows = $expenseStmt->fetchAll(PDO::FETCH_ASSOC);

    $monthsMap = [];

    foreach ($incomeRows as $row) {
        $monthsMap[$row['report_month']]['income'] = (float) $row['total_amount'];
    }

    foreach ($expenseRows as $row) {
        $monthsMap[$row['report_month']]['expenses'] = (float) $row['total_amount'];
    }

    ksort($monthsMap);

    $months = [];
    $income = [];
    $expenses = [];

    foreach ($monthsMap as $month => $values) {
        $date = DateTime::createFromFormat('Y-m', $month);
        $months[] = $date ? $date->format('M Y') : $month;
        $income[] = $values['income'] ?? 0;
        $expenses[] = $values['expenses'] ?? 0;
    }

    echo json_encode([
        "category_name" => $categoryName,
        "months" => $months,
        "income" => $income,
        "expenses" => $expenses
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "error" => "Unable to load monthly breakdown"
    ]);
}
?>
