<?php
include "../includes/database.php"; // Database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Decode the incoming JSON data
    $data = json_decode(file_get_contents("php://input"), true);

    // Extract category ID and name from the request
    $categoryId = isset($data['category_id']) ? $data['category_id'] : null;
    $categoryName = isset($data['category_name']) ? $data['category_name'] : null;

    // Basic validation
    if (!$categoryId || !$categoryName) {
        echo json_encode(["success" => false, "message" => "Category ID and name are required."]);
        exit;
    }

    try {
        // Update the category record
        $stmt = $pdo->prepare("UPDATE categories SET category_name = ? WHERE category_id = ?");
        $stmt->execute([$categoryName, $categoryId]);

        // Check if the update was successful
        if ($stmt->rowCount() > 0) {
            echo json_encode(["success" => true, "message" => "Category updated successfully."]);
        } else {
            echo json_encode(["success" => false, "message" => "No changes made."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Database Error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}
?>
