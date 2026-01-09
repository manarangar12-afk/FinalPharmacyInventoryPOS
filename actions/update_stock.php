<?php
// actions/update_stock.php
header('Content-Type: application/json');
include "../includes/database.php"; 

$stockInId = filter_input(INPUT_POST, 'stock_in_id', FILTER_VALIDATE_INT);
$medicineId = filter_input(INPUT_POST, 'medicine_id', FILTER_VALIDATE_INT);
$newQuantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
$originalQuantity = filter_input(INPUT_POST, 'original_quantity', FILTER_VALIDATE_INT);
$newPrice = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
$newExpiryDate = filter_input(INPUT_POST, 'expiration_date', FILTER_SANITIZE_STRING);

// 🚨 CRITICAL FIX: Robust validation check for all variables
if (!$stockInId || 
    !$medicineId || 
    $newQuantity === false || $newQuantity <= 0 ||
    $originalQuantity === false || 
    $newPrice === false || $newPrice <= 0 ||
    empty($newExpiryDate)) 
{
    http_response_code(400);
    error_log("Update Validation Failed: " . print_r($_POST, true)); // Log missing data
    echo json_encode(['status' => 'error', 'message' => 'Missing or invalid input data. All fields (ID, Qty, Price, Expiry) are required.']);
    exit;
}

// Calculate the difference in quantity to adjust current_stock
$quantityChange = $newQuantity - $originalQuantity;

try {
    $pdo->beginTransaction();

    // 1. Update the specific stock_in record
    $stmtUpdateStockIn = $pdo->prepare("
        UPDATE stock_in 
        SET quantity = ?, price = ?, expiration_date = ?
        WHERE stock_in_id = ?
    ");
    $stmtUpdateStockIn->execute([
        $newQuantity, 
        $newPrice, 
        date('Y-m-d', strtotime($newExpiryDate)), 
        $stockInId
    ]);

    $pdo->commit();
    echo json_encode(['status' => 'success', 'message' => 'Stock record and inventory successfully updated.']);

} catch (\PDOException $e) {
    $pdo->rollBack();
    error_log("Stock Update Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error during update: ' . $e->getMessage()]);
}
?>