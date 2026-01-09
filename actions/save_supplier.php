<?php
include "../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $supplier_name = trim($_POST['supplier_name']);
    $contact_number = trim($_POST['contact_number']);
    $address = trim($_POST['address']);

    if (!$supplier_name) {
        echo "Supplier name is required!";
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO suppliers (supplier_name, contact_number, address) VALUES (:supplier_name, :contact_number, :address)");
        $stmt->execute([
            ':supplier_name' => $supplier_name,
            ':contact_number' => $contact_number,
            ':address' => $address
        ]);

        echo "success";
    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();
    }
}
?>
