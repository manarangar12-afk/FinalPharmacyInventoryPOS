<?php
include "../includes/database.php"; // Database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Decode the incoming JSON data
    $data = json_decode(file_get_contents("php://input"), true);

    // Extract type name from the request
    $typeName = isset($data['type_name']) ? $data['type_name'] : null;

    // Basic validation
    if (!$typeName) {
        echo json_encode(["success" => false, "message" => "Type name is required."]);
        exit;
    }

    try {
        // Insert a new type record into the database
        $stmt = $pdo->prepare("INSERT INTO types (type_name) VALUES (?)");
        $stmt->execute([$typeName]);

        // Check if the insert was successful
        if ($stmt->rowCount() > 0) {
            echo json_encode(["success" => true, "message" => "Type saved successfully."]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to save type."]);
        }
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Database Error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}
?>
