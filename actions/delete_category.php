<?php
include "../includes/database.php"; // Database connection

if (isset($_GET['id'])) {
    $categoryId = $_GET['id'];

    try {
        // Delete the category record
        $stmt = $pdo->prepare("DELETE FROM categories WHERE category_id = ?");
        $stmt->execute([$categoryId]);

        // Check if any rows were deleted (i.e., if the category was found and deleted)
        if ($stmt->rowCount() > 0) {
            echo "success";  // Success response
        } else {
            echo "Error: No category found with that ID.";  // Category not found
        }
    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();  // If any error occurs with the database
    }
} else {
    echo "Error: Missing category ID.";  // If no category_id is provided
}
?>
