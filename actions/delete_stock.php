<?php
// actions/delete_stock.php - FINAL VERSION
header('Content-Type: application/json');
include "../includes/database.php"; 

$stockInId = filter_input(INPUT_POST, 'stock_in_id', FILTER_VALIDATE_INT);

if (!$stockInId) {
    // Return an error if the ID is missing
    echo json_encode(['success' => false, 'message' => 'Missing or invalid Stock-in ID.']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. (Optional) Fetch the quantity that was deleted.
    // This step is useful for logging, but not strictly necessary for deletion.
    // We can skip it to simplify, but I'll keep it simple and effective.

    // 2. Delete the specific stock_in record from the correct table name.
    $stmtDelete = $pdo->prepare("
        DELETE FROM stock_in 
        WHERE stock_in_id = ?
    ");
    // Ensure the table name is correctly spelled: stock_in
    $stmtDelete->execute([$stockInId]); 

    // Check if a row was actually deleted
    if ($stmtDelete->rowCount() === 0) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Record not found, nothing deleted.']);
        exit;
    }

    $pdo->commit();
    // The successful message confirms the entry is removed, which dynamically reduces the inventory count
    echo json_encode(['success' => true, 'message' => 'Stock entry successfully deleted. Inventory count will be updated on refresh.']);

} catch (\PDOException $e) {
    $pdo->rollBack();
    error_log("Stock Deletion Error: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'message' => 'Database error during stock deletion: ' . $e->getMessage()
    ]);
}
?>