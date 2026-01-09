<?php
// actions/fetch_stock.php
header('Content-Type: application/json');
include "../includes/database.php"; 

$stockInId = filter_input(INPUT_POST, 'stock_in_id', FILTER_VALIDATE_INT);

if (!$stockInId) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing or invalid Stock-in ID."]);
    exit;
}

try {
    // Join stock_in with medicines and suppliers to get all display info
    $stmt = $pdo->prepare("
        SELECT 
            si.stock_in_id, 
            si.medicine_id, 
            si.supplier_id, 
            si.quantity, 
            si.price, 
            si.expiration_date,
            m.medicine_name,
            s.supplier_name
        FROM stock_in si /* Corrected table name: stock_in */
        JOIN medicines m ON si.medicine_id = m.medicine_id /* Corrected table name: medicines */
        JOIN suppliers s ON si.supplier_id = s.supplier_id
        WHERE si.stock_in_id = ?
    ");
    $stmt->execute([$stockInId]);
    $stock = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($stock) {
        $stock['quantity'] = (int)$stock['quantity'];
        $stock['price'] = (float)$stock['price'];
        
        echo json_encode(["status" => "success", "stock" => $stock]);
    } else {
        echo json_encode(["status" => "error", "message" => "Stock record not found."]);
    }

} catch (\PDOException $e) {
    error_log("Fetch Stock Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>