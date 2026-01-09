<?php
// actions/update_user.php
include "../includes/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // FIX: Match the key sent by JS ('user_id' instead of 'id')
    $id = isset($_POST['user_id']) ? $_POST['user_id'] : null;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (!$id || !$name || !$username || !$role) {
        echo "All fields except password are required!";
        exit;
    }

    try {
        // Check if username exists for other users (using user_id)
        $check = $pdo->prepare("SELECT user_id FROM users WHERE username = :username AND user_id != :id");
        $check->execute([':username' => $username, ':id' => $id]);
        if ($check->rowCount() > 0) {
            echo "Username already exists!";
            exit;
        }

        if (!empty($password)) {
            // Update WITH password
            $stmt = $pdo->prepare("UPDATE users SET account_name = :name, username = :username, role = :role, password = :password WHERE user_id = :id");
            $stmt->execute([
                ':name' => $name,
                ':username' => $username,
                ':role' => $role,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':id' => $id
            ]);
        } else {
            // Update WITHOUT password (using user_id)
            $stmt = $pdo->prepare("UPDATE users SET account_name = :name, username = :username, role = :role WHERE user_id = :id");
            $stmt->execute([
                ':name' => $name,
                ':username' => $username,
                ':role' => $role,
                ':id' => $id
            ]);
        }

        echo "success";

    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();
    }
}
?>