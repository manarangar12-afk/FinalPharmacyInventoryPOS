<?php
// Include your database connection file
include_once "../includes/database.php"; // Ensure this is the correct path

// Get the supplier_id from the URL query parameter
if (isset($_GET['id'])) {
    $supplier_id = (int)$_GET['id'];

    // Prepare the SQL query to fetch the supplier details
    $query = "SELECT * FROM suppliers WHERE supplier_id = :supplier_id";

    try {
        // Prepare the statement
        $stmt = $pdo->prepare($query);

        // Bind the supplier_id parameter
        $stmt->bindParam(':supplier_id', $supplier_id, PDO::PARAM_INT);

        // Execute the query
        $stmt->execute();

        // Check if a supplier is found
        if ($stmt->rowCount() > 0) {
            // Fetch the supplier data
            $supplier = $stmt->fetch(PDO::FETCH_ASSOC);

            // Return the supplier data as a JSON response
            echo json_encode($supplier);
        } else {
            // If no supplier found, return an empty response
            echo json_encode([]);
        }
    } catch (PDOException $e) {
        // Catch and return any errors
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Supplier ID is required']);
}
?>
