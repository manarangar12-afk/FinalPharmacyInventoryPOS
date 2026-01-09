<?php
include "../includes/database.php"; // Database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Decode the incoming JSON data
    $data = json_decode(file_get_contents("php://input"), true);

    // Extract category name from the request
    $categoryName = isset($data['category_name']) ? $data['category_name'] : null;

    // Basic validation
    if (!$categoryName) {
        echo json_encode(["success" => false, "message" => "Category name is required."]);
        exit;
    }

    try {
        // Insert a new category record into the database
        $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->execute([$categoryName]);

        // Check if the insert was successful
        if ($stmt->rowCount() > 0) {
            echo json_encode(["success" => true, "message" => "Category saved successfully."]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to save category."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Database Error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}
?>
