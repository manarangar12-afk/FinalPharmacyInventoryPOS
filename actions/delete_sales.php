<?php
// actions/delete_sale.php (Sale Rollback)
header('Content-Type: application/json');
include "../includes/database.php"; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['sale_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request or missing sale ID.']);
    exit;
}

$saleId = filter_input(INPUT_POST, 'sale_id', FILTER_VALIDATE_INT);

if ($saleId === false || $saleId === null) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid sale ID provided.']);
    exit;
}

try {
    $pdo->beginTransaction();

    // STEP 1: Fetch the original quantity sold and medicine_id before deletion
    $stmtFetch = $pdo->prepare("SELECT medicine_id, quantity_sold FROM sales WHERE sale_id = ?");
    $stmtFetch->execute([$saleId]);
    $record = $stmtFetch->fetch(PDO::FETCH_ASSOC);

    if (!$record) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => 'Sale record not found.']);
        exit;
    }

    $medicineId = $record['medicine_id'];
    $quantity = (int)$record['quantity_sold'];

    // STEP 2: Delete the record from the sales table
    $stmtDelete = $pdo->prepare("DELETE FROM sales WHERE sale_id = ?");
    $stmtDelete->execute([$saleId]);

    // STEP 3: Increase the current stock (ROLLBACK) in the medicines table
    $stmtUpdate = $pdo->prepare("
        UPDATE stock_in 
        SET quantity = quantity + ? 
        WHERE medicine_id = ?
    ");
    $stmtUpdate->execute([$quantity, $medicineId]);

    $pdo->commit();
    echo json_encode(['status' => 'success', 'message' => 'Sale rolled back and inventory restored.']);

} catch (\PDOException $e) {
    $pdo->rollBack();
    error_log("Sale Rollback Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error during sale rollback.']);
}
?>