<?php
include "../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['supplier_id'])) {
    $supplier_id = $_POST['supplier_id'];
    $supplier_name = trim($_POST['supplier_name']);
    $contact_number = trim($_POST['contact_number']);
    $address = trim($_POST['address']);

    if (!$supplier_name) {
        echo "Supplier name is required!";
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE suppliers SET supplier_name = :supplier_name, contact_number = :contact_number, address = :address WHERE supplier_id = :supplier_id");
        $stmt->execute([
            ':supplier_name' => $supplier_name,
            ':contact_number' => $contact_number,
            ':address' => $address,
            ':supplier_id' => $supplier_id
        ]);

        echo "success";
    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();
    }
}
?>
