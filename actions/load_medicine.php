<?php
include "../includes/database.php";

try {
    // Query to fetch all medicines along with their category and type names
    $stmt = $pdo->prepare("
        SELECT m.medicine_id, m.medicine_name, m.measurement, m.price, 
               c.category_name, t.type_name
        FROM medicines m
        LEFT JOIN categories c ON m.category_id = c.category_id
        LEFT JOIN types t ON m.type_id = t.type_id
        ORDER BY m.medicine_name ASC
    ");
    $stmt->execute();
    $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return the fetched medicines as a JSON response
    echo json_encode($medicines);
} catch (PDOException $e) {
    echo json_encode(["error" => "DB Error: " . $e->getMessage()]);
}
?>
