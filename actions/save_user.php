<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "../includes/database.php"; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (!$name || !$username || !$role || !$password) {
        echo "All fields are required!";
        exit;
    }

    try {
        // Check if username already exists (for new users or username change)
        $check = $pdo->prepare("SELECT `user_id` FROM users WHERE username = :username");
        $check->execute([':username' => $username]);
        $existingUser = $check->fetch(PDO::FETCH_ASSOC);

        if ($existingUser && $existingUser['user_id'] != $userId) {
            echo "Username already exists!";
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        if ($userId) {
            // EDIT user
            // Optional: verify password matches current user password
            // $verifyStmt = $pdo->prepare("SELECT password FROM users WHERE user_id = :id");
            // $verifyStmt->execute([':id' => $userId]);
            // $current = $verifyStmt->fetch(PDO::FETCH_ASSOC);
            // if (!password_verify($password, $current['password'])) {
            //     echo "Incorrect password!";
            //     exit;
            // }

            $stmt = $pdo->prepare("UPDATE users SET account_name=:name, username=:username, password=:password, role=:role WHERE user_id=:id");
            $stmt->execute([
                ':name' => $name,
                ':username' => $username,
                ':password' => $hashedPassword,
                ':role' => $role,
                ':id' => $userId
            ]);

            echo "success";
        } else {
            // NEW user
            $stmt = $pdo->prepare("INSERT INTO users (account_name, username, password, role) 
                                   VALUES (:name, :username, :password, :role)");
            $stmt->execute([
                ':name' => $name,
                ':username' => $username,
                ':password' => $hashedPassword,
                ':role' => $role
            ]);

            echo "success";
        }

    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();
    }
}
?>
