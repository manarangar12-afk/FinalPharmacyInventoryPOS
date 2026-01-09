<?php
header('Content-Type: application/json');
include "../includes/database.php";

try {
    $stmt = $pdo->query("
        SELECT 
            s.sale_id,
            s.sale_date,
            s.medicine_id,
            m.medicine_name,
            s.quantity_sold,
            s.total_amount,
            u.username,
            u.role
        FROM sales s
        LEFT JOIN medicines m ON s.medicine_id = m.medicine_id
        LEFT JOIN users u ON s.user_id = u.user_id
        ORDER BY s.sale_date DESC, s.sale_id DESC
    ");

    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($sales);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
