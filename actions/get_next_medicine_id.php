<?php
include "../includes/database.php";

try {
    // Get the last inserted medicine_id from the database
    $stmt = $pdo->query("SELECT MAX(medicine_id) AS last_id FROM medicines");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $nextId = $row['last_id'] + 1; // Next ID for new medicine

    echo json_encode(['next_id' => $nextId]);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
