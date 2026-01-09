<?php
header('Content-Type: application/json');
include "../includes/database.php";

try {
    if (!isset($_GET['sale_id'])) {
        throw new Exception("Sale ID not provided.");
    }

    $sale_id = intval($_GET['sale_id']);

    // Fetch sale products
    $stmt = $pdo->prepare("
        SELECT s.medicine_id, s.quantity_sold, s.total_amount as amount, m.medicine_name, m.price,
            (COALESCE((SELECT SUM(si.quantity) FROM stock_in si WHERE si.medicine_id = m.medicine_id),0)
            - COALESCE((SELECT SUM(s2.quantity_sold) FROM sales s2 WHERE s2.medicine_id = m.medicine_id),0)
            - COALESCE((SELECT SUM(e.quantity) FROM expired_medicines e WHERE e.medicine_id = m.medicine_id),0)
            ) AS available_stock
        FROM sales s
        JOIN medicines m ON s.medicine_id = m.medicine_id
        WHERE s.sale_id = ?
    ");
    $stmt->execute([$sale_id]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$products) {
        throw new Exception("Sale not found.");
    }

    // Calculate tendered if you store it (optional)
    $tendered = null;

    echo json_encode([
        'success' => true,
        'sale' => [
            'sale_id' => $sale_id,
            'products' => $products,
            'tendered' => $tendered
        ]
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
