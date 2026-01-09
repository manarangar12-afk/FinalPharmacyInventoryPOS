<?php
// actions/update_sale.php
header("Content-Type: application/json");
include "../includes/database.php"; 

$required_fields = ['sale_id', 'medicine_id', 'new_quantity', 'total_amount', 'quantity_change'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field])) {
        echo json_encode(["status" => "error", "message" => "Missing field: " . $field]);
        exit;
    }
}

$saleId = (int)$_POST['sale_id'];
$medicineId = (int)$_POST['medicine_id'];
$newQty = (int)$_POST['new_quantity'];
$totalAmount = (float)$_POST['total_amount'];
$qtyChange = (int)$_POST['quantity_change']; // This is (New Qty - Original Qty)

try {
    $pdo->beginTransaction();

    // 1. CHECK STOCK FOR THE NET CHANGE
    if ($qtyChange > 0) {
        // If the quantity is INCREASING, we need to check if we have enough stock
        $stmtStock = $pdo->prepare("SELECT quantity FROM stock_in WHERE medicine_id = ?");
        $stmtStock->execute([$medicineId]);
        $availableStock = (int)$stmtStock->fetchColumn();

        if ($qtyChange > $availableStock) {
            $pdo->rollBack();
            echo json_encode([
                "status" => "error", 
                "message" => "Insufficient stock to increase sale quantity by " . $qtyChange
            ]);
            exit;
        }
    }
    // Note: If $qtyChange is negative (quantity decreased), no stock check is needed.

    // 2. UPDATE THE SALE RECORD
    $stmtUpdateSale = $pdo->prepare("
        UPDATE sales 
        SET quantity_sold = ?, total_amount = ? 
        WHERE sale_id = ?
    ");
    $stmtUpdateSale->execute([$newQty, $totalAmount, $saleId]);

    // 3. UPDATE MEDICINES STOCK
    $stmtUpdateStock = $pdo->prepare("
        UPDATE stock_in 
        SET  quantity = quantity - ? 
        WHERE medicine_id = ?
    ");
    $stmtUpdateStock->execute([$qtyChange, $medicineId]);

    $pdo->commit();
    echo json_encode(["status" => "success", "message" => "Sale record updated successfully."]);

} catch (\PDOException $e) {
    $pdo->rollBack();
    error_log("Sale Update Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error during update."]);
}
?>