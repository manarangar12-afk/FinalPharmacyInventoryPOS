<?php
include "../includes/database.php";

if (isset($_GET['id'])) {
    $supplier_id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM suppliers WHERE supplier_id = :supplier_id");
        $stmt->execute([':supplier_id' => $supplier_id]);

        echo "success";
    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();
    }
}
?>
