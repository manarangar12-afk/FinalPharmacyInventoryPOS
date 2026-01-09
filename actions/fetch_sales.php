<?php
// actions/fetch_sale.php
header("Content-Type: application/json");
include "../includes/database.php"; 

if (empty($_POST['sale_id'])) {
    echo json_encode(["status" => "error", "message" => "Missing sale ID."]);
    exit;
}

$saleId = filter_input(INPUT_POST, 'sale_id', FILTER_VALIDATE_INT);

try {
    $stmt = $pdo->prepare("
        SELECT 
            s.sale_id, 
            s.medicine_id, 
            m.medicine_name,
            s.quantity_sold, 
            s.total_amount
        FROM sales s
        JOIN medicines m ON s.medicine_id = m.medicine_id
        WHERE s.sale_id = ?
    ");
    $stmt->execute([$saleId]);
    $sale = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($sale) {
        // Cast values to correct types before sending
        $sale['quantity_sold'] = (int)$sale['quantity_sold'];
        $sale['total_amount'] = (float)$sale['total_amount'];
        echo json_encode(["status" => "success", "sale" => $sale]);
    } else {
        echo json_encode(["status" => "error", "message" => "Sale record not found."]);
    }

} catch (\PDOException $e) {
    error_log("Fetch Sale Error: " . $e->getMessage());
    echo json_encode(["status" => "error", "message" => "Database error."]);
}
?>