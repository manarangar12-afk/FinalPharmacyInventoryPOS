<?php
include "../includes/database.php";

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = :id");
        $stmt->execute([':id' => $user_id]);

        echo "success";
    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();
    }
} else {
    echo "Invalid ID!";
}
?>
