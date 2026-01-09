<?php
include "../includes/database.php";

// Check if the medicine_id is provided via GET
if (isset($_GET['id'])) {
    $medicine_id = $_GET['id'];

    try {
        // Prepare the DELETE statement to remove the medicine
        $stmt = $pdo->prepare("DELETE FROM medicines WHERE medicine_id = :medicine_id");
        $stmt->execute([':medicine_id' => $medicine_id]);

        // Check if any rows were deleted (i.e., if the medicine was found and deleted)
        if ($stmt->rowCount() > 0) {
            echo "success";  // Send a success response
        } else {
            echo "Error: No medicine found with that ID.";  // Medicine not found
        }
    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();  // If any error occurs with the database
    }
} else {
    echo "Error: Missing medicine ID.";  // If no medicine_id is provided
}
?>
