<?php
include "../includes/database.php";

try {
    $stmt = $pdo->prepare("SELECT * FROM suppliers ORDER BY supplier_name ASC");
    $stmt->execute();
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($suppliers);
} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage();
}
?>
