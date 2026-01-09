<?php
session_start();
include 'includes/database.php';  // Include the database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if the "default" credentials are entered
    if ($username === 'default' && $password === 'default') {
        // Check if the user already exists in the database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => 'default']);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // If the user doesn't exist, insert it into the database
        if (!$user) {
            // Insert the default user with user_id = 1, name, username, and password all set to 'default'
            $password_hash = password_hash('default', PASSWORD_DEFAULT);  // Hash the default password
            $insert_stmt = $pdo->prepare("
                INSERT INTO users (user_id, account_name, username, password, role) 
                VALUES (1, :account_name, :username, :password, :role)
            ");
            $insert_stmt->execute([
                'account_name' => 'default',  // Setting the name to 'default'
                'username' => 'default',      // Setting the username to 'default'
                'password' => $password_hash, // Setting the password to 'default'
                'role' => 'Admin'             // Default role as Admin
            ]);
        }

        // Set the session data
        $_SESSION['user_id'] = 1;  // Set the default user ID (1)
        $_SESSION['username'] = 'default';
        $_SESSION['role'] = 'Admin';  // You can set the default role as Admin
        $_SESSION['account_name'] = 'default'; // Set the account_name to 'default'

        header("Location: dashboard.php"); // Redirect to dashboard
        exit();
    }

    // Query to fetch the user based on the provided username
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if user exists and password matches
    if ($user && password_verify($password, $user['password'])) {
        // If matched, store user data in session and redirect to dashboard
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['account_name'] = $user['account_name']; // Set the account_name in session

        header("Location: dashboard.php"); // Redirect to dashboard
        exit();
    } else {
        // If not matched, show error message
        $error_message = "Invalid username or password!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - PharmAC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    
    <div class="login-container">
        <div class="login-box">
            <div class="login-icon">
                <img src="assets/images/login_icon.png" alt="Login Icon">
            </div>
            <h2 class="login-title">LOGIN</h2>

            <!-- Display error message if login fails -->
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <form id="loginForm" action="login.php" method="POST">
                <div class="input-group">
                    <span class="input-icon">
                        <img src="assets/images/username_icon.png" alt="Username">
                    </span>
                    <input type="text" class="form-input" name="username" placeholder="Username" required>
                </div>
                
                <div class="input-group">
                    <span class="input-icon">
                        <img src="assets/images/password_icon.png" alt="Password">
                    </span>
                    <input type="password" class="form-input" name="password" placeholder="Password" required>
                </div>
                
                <button type="submit" class="login-btn">Log In</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="assets/js/login.js"></script>
</body>
</html>
