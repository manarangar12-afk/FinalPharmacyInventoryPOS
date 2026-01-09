<?php
include "../includes/database.php";

try {
    $stmt = $pdo->prepare("SELECT user_id, account_name, username, role FROM users ORDER BY account_name ASC");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return JSON
    echo json_encode($users);

} catch (PDOException $e) {
    echo json_encode([]);
}
?>
