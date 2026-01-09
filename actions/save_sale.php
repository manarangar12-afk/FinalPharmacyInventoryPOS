<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success'=>false, 'message'=>'Unauthorized.']);
    exit;
}

header('Content-Type: application/json');
include "../includes/database.php"; // adjust path if needed

try {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || empty($data['products']) || !isset($data['tendered']) || !isset($data['totalAmount'])) {
        throw new Exception("Invalid data.");
    }

    $products = $data['products'];
    $tendered = floatval($data['tendered']);
    $totalAmount = floatval($data['totalAmount']);

    // Check tendered amount
    if ($tendered < $totalAmount) {
        echo json_encode(['success'=>false, 'message'=>'Amount tendered is less than total amount.']);
        exit;
    }

    $pdo->beginTransaction();

    foreach($products as $item){
        $medicine_id = intval($item['medicine_id']);
        $quantity_to_sell = intval($item['quantity']);
        $amount = floatval($item['amount']);

        // Calculate available stock using stock_in - sold - expired
        $stmt = $pdo->prepare("
            SELECT 
                COALESCE((SELECT SUM(quantity) FROM stock_in WHERE medicine_id = m.medicine_id),0) AS stock_in_total,
                COALESCE((SELECT SUM(quantity_sold) FROM sales WHERE medicine_id = m.medicine_id),0) AS sold_total,
                COALESCE((SELECT SUM(quantity) FROM expired_medicines WHERE medicine_id = m.medicine_id),0) AS expired_total
            FROM medicines m
            WHERE m.medicine_id = ?
        ");
        $stmt->execute([$medicine_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $availableStock = intval($row['stock_in_total']) - intval($row['sold_total']) - intval($row['expired_total']);
        if ($availableStock < 0) $availableStock = 0;

        if ($quantity_to_sell > $availableStock) {
            $pdo->rollBack();
            echo json_encode([
                'success'=>false,
                'message'=>"Insufficient stock for medicine ID $medicine_id. Available: $availableStock"
            ]);
            exit;
        }

        // Insert into sales table with user_id
        $userId = $_SESSION['user_id']; // assuming session stores logged-in user's ID
        $stmtInsert = $pdo->prepare("
            INSERT INTO sales (medicine_id, quantity_sold, total_amount, user_id) 
            VALUES (?, ?, ?, ?)
        ");
        $stmtInsert->execute([$medicine_id, $quantity_to_sell, $amount, $userId]);
    }

    $pdo->commit();
    echo json_encode(['success'=>true]);

} catch(Exception $e){
    if($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success'=>false, 'message'=>$e->getMessage()]);
}
