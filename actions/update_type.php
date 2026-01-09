<?php
include "../includes/database.php"; // Database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Decode the incoming JSON data
    $data = json_decode(file_get_contents("php://input"), true);

    // Extract type ID and name from the request
    $typeId = isset($data['type_id']) ? $data['type_id'] : null;
    $typeName = isset($data['type_name']) ? $data['type_name'] : null;

    // Basic validation
    if (!$typeId || !$typeName) {
        echo json_encode(["success" => false, "message" => "Type ID and name are required."]);
        exit;
    }

    try {
        // Update the type record
        $stmt = $pdo->prepare("UPDATE types SET type_name = ? WHERE type_id = ?");
        $stmt->execute([$typeName, $typeId]);

        // Check if the update was successful
        if ($stmt->rowCount() > 0) {
            echo json_encode(["success" => true, "message" => "Type updated successfully."]);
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
