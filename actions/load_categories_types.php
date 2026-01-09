<?php
include "../includes/database.php"; // Database connection

try {
    // Fetch categories
    $stmt = $pdo->query("SELECT category_id, category_name FROM categories ORDER BY category_name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch types
    $stmt = $pdo->query("SELECT type_id, type_name FROM types ORDER BY type_name ASC");
    $types = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return categories and types as JSON
    echo json_encode(['categories' => $categories, 'types' => $types]);
} catch (PDOException $e) {
    echo json_encode(["error" => "DB Error: " . $e->getMessage()]);
}
?>
