<?php
session_start();
include "includes/database.php";

try {
    // Fetch all users
    $stmt = $pdo->prepare("SELECT * FROM users ORDER BY account_name ASC");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - PharmAC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="assets/css/user_list.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<main class="main-content">
    <div class="sales-table-container">
        <div class="table-header">
            <h4>Users</h4>
            <div class="d-flex align-items-center">
                <button class="new-user-btn" onclick="openUserModal()">
                    <span>+ New User</span>
                </button>
                <div class="search-box">
                    <input type="text" id="searchUser" placeholder="Search User">
                </div>
                 <!-- Sort Dropdown -->
                <div class="dropdown">
                    <button class="sort-btn dropdown-toggle" type="button" id="sortUserBtn" data-bs-toggle="dropdown" aria-expanded="false">
                        <span>Sort</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="sortUserBtn">
                        <h6 class="dropdown-header">Account Name</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="account_name" data-sort-order="asc">A - Z</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="account_name" data-sort-order="desc">Z - A</a></li>
                        <li><hr class="dropdown-divider"></li>

                        <h6 class="dropdown-header">Role</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="role" data-sort-order="asc">A - Z</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="role" data-sort-order="desc">Z - A</a></li>
                        <li><hr class="dropdown-divider"></li>

                        <h6 class="dropdown-header">Username</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="username" data-sort-order="asc">A - Z</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="username" data-sort-order="desc">Z - A</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="sales-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Account Name</th>
                        <th>Role</th>
                        <th>Username</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $index => $user): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($user['account_name']) ?></td>
                            <td><?= htmlspecialchars($user['role']) ?></td>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                            <td>
                                <button class="action-btn edit-btn" title="Edit">
                                    <img src="assets/images/edit_icon.png" alt="Edit">
                                </button>
                                <button class="action-btn delete-btn" title="Delete">
                                    <img src="assets/images/delete_icon.png" alt="Delete">
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; font-style:italic;">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- User Form Modal -->
<div id="userModal" class="modal-overlay">
    <div class="modal-content user-modal">
        <div class="modal-header-custom">
            <h5>User Form</h5>
        </div>
        <div class="modal-body-custom">
        <input type="hidden" id="userId" />
            <div class="form-group">
                <label>Name</label>
                <input type="text" class="form-control" id="name" placeholder="">
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" class="form-control" id="username" placeholder="">
            </div>

            <div class="form-group">
                <label>Role</label>
                <select class="form-select" id="role">
                    <option>Select User Role</option>
                    <option>Admin</option>
                    <option>Pharmacist</option>             
                    <option>Cashier</option>
                </select>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="text" class="form-control" id="password" placeholder="">
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="text" class="form-control" id="confirmPassword" placeholder="">
            </div>

            <div class="modal-footer-custom">
                <button class="btn-save" onclick="saveUser()">Save</button>
                <button class="btn-cancel" onclick="closeUserModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/user.js"></script>
<script src="assets/js/notifications.js"></script>
</body>
</html>
