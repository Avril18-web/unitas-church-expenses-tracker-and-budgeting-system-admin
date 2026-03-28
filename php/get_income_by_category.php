<?php
include_once 'connection.php';

try {
    $conditions = [];
    $params = [];

    if (!empty($_GET['startDate'])) {
        $conditions[] = "i.date >= ?";
        $params[] = $_GET['startDate'];
    }

    if (!empty($_GET['endDate'])) {
        $conditions[] = "i.date <= ?";
        $params[] = $_GET['endDate'];
    }

    if (!empty($_GET['category_id'])) {
        $conditions[] = "i.category_id = ?";
        $params[] = $_GET['category_id'];
    }

    $whereClause = empty($conditions) ? "" : " WHERE " . implode(" AND ", $conditions);

    $stmt = $conn->prepare("
        SELECT
            c.category_id,
            c.category_name,
            IFNULL(SUM(i.amount), 0) AS total_amount
        FROM income i
        LEFT JOIN category c ON i.category_id = c.category_id
        $whereClause
        GROUP BY c.category_id, c.category_name
        ORDER BY total_amount DESC, c.category_name ASC
    ");
    $stmt->execute($params);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    echo json_encode([
        "error" => "Unable to load income by category"
    ]);
}
?>
