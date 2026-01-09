<?php
include "../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Decode the incoming JSON data
    $data = json_decode(file_get_contents("php://input"), true);

    // Extract values from the request data
    $medicineId = isset($data['medicine_id']) ? $data['medicine_id'] : null;
    $medicineName = isset($data['medicine_name']) ? $data['medicine_name'] : null;
    $categoryId = isset($data['category_id']) ? $data['category_id'] : null;
    $typeId = isset($data['type_id']) ? $data['type_id'] : null;
    $measurement = isset($data['measurement']) ? $data['measurement'] : null;
    $price = isset($data['price']) ? $data['price'] : null;

    // Basic validation
    if (!$medicineId || !$medicineName || !$categoryId || !$typeId || !$measurement || !$price) {
        echo json_encode(["success" => false, "message" => "All fields are required."]);
        exit;
    }

    try {
        // Update the existing medicine record
        $stmt = $pdo->prepare("UPDATE medicines SET medicine_name = ?, category_id = ?, type_id = ?, measurement = ?, price = ? WHERE medicine_id = ?");
        $stmt->execute([$medicineName, $categoryId, $typeId, $measurement, $price, $medicineId]);

        // Check if the update was successful
        if ($stmt->rowCount() > 0) {
            echo json_encode(["success" => true, "message" => "Medicine updated successfully."]);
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
