<?php
include "../includes/database.php"; // Include database connection

// Set the content type to JSON
header('Content-Type: application/json');

// Check if the request method is GET and if the 'id' parameter is provided
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $medicine_id = $_GET['id'];

    try {
        // Prepare and execute the query to fetch the medicine by its ID
        $stmt = $pdo->prepare("
            SELECT m.medicine_id, m.medicine_name, m.measurement, m.price,
                   m.category_id, m.type_id, 
                   c.category_name, t.type_name
            FROM medicines m
            LEFT JOIN categories c ON m.category_id = c.category_id
            LEFT JOIN types t ON m.type_id = t.type_id
            WHERE m.medicine_id = ?
        ");
        $stmt->execute([$medicine_id]);

        // Fetch the medicine details
        $medicine = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if the medicine exists
        if ($medicine) {
            echo json_encode($medicine); // Return the medicine details as a JSON response
        } else {
            echo json_encode(['success' => false, 'message' => 'Medicine not found']);
        }
    } catch (PDOException $e) {
        // Handle database errors
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method or missing ID']);
}
