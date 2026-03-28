<?php
include_once 'connection.php';

$stmt = $conn->prepare("
    SELECT 
        b.budget_id, b.category_id, c.category_name, b.allocated_amount, IFNULL(SUM(e.amount), 0) AS spent, (b.allocated_amount - IFNULL(SUM(e.amount), 0)) AS remaining, b.budget_month, b.start_date,
        b.end_date FROM budget b LEFT JOIN category c ON b.category_id = c.category_id LEFT JOIN expense_request e ON b.category_id = e.category_id AND e.status='Approved' GROUP BY  b.budget_id, b.category_id, c.category_name, b.allocated_amount, b.budget_month, b.start_date, b.end_date ORDER BY b.budget_id DESC
");
$stmt->execute();
$budget = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($budget);
?>
