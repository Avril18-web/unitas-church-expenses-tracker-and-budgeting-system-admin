<?php
include_once 'connection.php';

try {
    $conditions = ["e.status = 'Approved'"];
    $params = [];

    if (!empty($_GET['startDate'])) {
        $conditions[] = "e.date_requested >= ?";
        $params[] = $_GET['startDate'];
    }

    if (!empty($_GET['endDate'])) {
        $conditions[] = "e.date_requested <= ?";
        $params[] = $_GET['endDate'];
    }

    if (!empty($_GET['category_id'])) {
        $conditions[] = "e.category_id = ?";
        $params[] = $_GET['category_id'];
    }

    $whereClause = " WHERE " . implode(" AND ", $conditions);

    $stmt = $conn->prepare("
        SELECT
            c.category_id,
            c.category_name,
            IFNULL(SUM(e.amount), 0) AS total_amount
        FROM expense_request e
        LEFT JOIN category c ON e.category_id = c.category_id
        $whereClause
        GROUP BY c.category_id, c.category_name
        ORDER BY total_amount DESC, c.category_name ASC
    ");
    $stmt->execute($params);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    echo json_encode([
        "error" => "Unable to load expenses by category"
    ]);
}
?>
