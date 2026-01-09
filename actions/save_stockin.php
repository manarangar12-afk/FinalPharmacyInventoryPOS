<?php
session_start();
header('Content-Type: application/json');
ini_set('display_errors', 0); // don't break JSON
ini_set('log_errors', 1);
ini_set('error_log', '../error_log.txt'); // log errors to file
error_reporting(E_ALL);

include "../includes/database.php"; // adjust path

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['supplier_id'], $data['items'])) {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    // Hardcoded default user ID for testing purposes
    $user_id = 100;
} else {
    // Use the logged-in user's ID
    $user_id = $_SESSION['user_id'];
}


$supplier_id = intval($data['supplier_id']);
$items = $data['items'];
$user_id = $_SESSION['user_id']; // logged-in user

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO stock_in 
        (supplier_id, medicine_id, quantity, price, total, expiration_date, date_received, user_id)
        VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)
    ");

    foreach ($items as $item) {
        $medicine_id = intval($item['medicine_id']);
        $quantity = floatval($item['quantity']);
        $price = floatval($item['price']);
        $total = $quantity * $price;
        $expiry_date = $item['expiry_date'];
        

        if (!$medicine_id || !$quantity || !$price || !$expiry_date) {
            throw new Exception("Invalid item data.");
        }

        $stmt->execute([
            $supplier_id,
            $medicine_id,
            $quantity,
            $price,
            $total,
            $expiry_date,
            $user_id
        ]);
    }

    $pdo->commit();

    echo json_encode(["success" => true]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
