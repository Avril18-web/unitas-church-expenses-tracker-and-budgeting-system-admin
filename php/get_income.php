<?php
include_once 'connection.php';

$stmt = $conn->prepare("
    SELECT 
        i.income_id,
        i.category_id,
        c.category_name,
        i.source,
        i.amount,
        i.date
    FROM income i
    LEFT JOIN category c ON i.category_id = c.category_id
");
$stmt->execute();
$income = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($income);
?>