<?php
include_once 'connection.php';

$stmt = $conn->prepare("SELECT * FROM category ORDER BY category_name ASC");
$stmt->execute();
$category = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($category);
?>