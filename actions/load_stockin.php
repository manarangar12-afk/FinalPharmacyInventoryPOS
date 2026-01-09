<?php
session_start();
include "../includes/database.php";

header('Content-Type: application/json');

try {
    $stmt = $pdo->prepare("
        SELECT 
            si.stock_in_id,
            si.date_received,
            si.expiration_date,
            si.quantity,
            si.price,
            m.medicine_name,
            m.measurement,
            s.supplier_name,
            u.username,
            u.role
        FROM stock_in si
        JOIN medicines m ON si.medicine_id = m.medicine_id
        JOIN suppliers s ON si.supplier_id = s.supplier_id
        JOIN users u ON si.user_id = u.user_id
        ORDER BY si.date_received DESC
    ");

    $stmt->execute();
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
