<?php
include "../includes/database.php"; // Database connection

if (isset($_GET['id'])) {
    $typeId = $_GET['id'];

    try {
        // Delete the type record
        $stmt = $pdo->prepare("DELETE FROM types WHERE type_id = ?");
        $stmt->execute([$typeId]);

        // Check if any rows were deleted (i.e., if the type was found and deleted)
        if ($stmt->rowCount() > 0) {
            echo "success";  // Success response
        } else {
            echo "Error: No type found with that ID.";  // Type not found
        }
    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();  // If any error occurs with the database
    }
} else {
    echo "Error: Missing type ID.";  // If no type_id is provided
}
?>
