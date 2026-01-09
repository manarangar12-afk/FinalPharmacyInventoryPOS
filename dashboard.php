<?php
    // dashboard.php
    include "includes/database.php"; // now uses $pdo

    session_start(); // Starts the session to access session variables

    // Check if the user is logged in by verifying the session variable 'user_id'
    if (!isset($_SESSION['user_id'])) {
        // If the 'user_id' session variable is not set, redirect to the login page
        header("Location: login.php");
        exit(); // Stop the execution of the script to prevent further processing
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - PharmAC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/sidebar.css">
<link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
<?php include "includes/sidebar.php"; ?>

<main class="main-content overflow-auto">
    <?php
    $today = date('Y-m-d');

    try {
        // Cash Sales Today
        $stmt = $pdo->prepare("SELECT IFNULL(SUM(total_amount),0) AS total FROM sales WHERE DATE(sale_date) = ?");
        $stmt->execute([$today]);
        $cashSalesToday = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Total Medicine Sold
        $stmt = $pdo->prepare("SELECT IFNULL(SUM(quantity_sold),0) AS qty FROM sales WHERE DATE(sale_date) = ?");
        $stmt->execute([$today]);
        $totalMedicineSold = $stmt->fetch(PDO::FETCH_ASSOC)['qty'];

        // Added Medicines
        $addedMedicines = $pdo->query("SELECT COUNT(*) AS cnt FROM medicines")->fetch(PDO::FETCH_ASSOC)['cnt'];

        // Expired Medicines
        $expiredCount = $pdo->query("
            SELECT COUNT(*) AS cnt 
            FROM stock_in 
            WHERE expiration_date < CURDATE()
        ")->fetch(PDO::FETCH_ASSOC)['cnt'];

        // Medicine Categories
        $categoriesCount = $pdo->query("SELECT COUNT(*) AS cnt FROM categories")->fetch(PDO::FETCH_ASSOC)['cnt'];

        // System Users
        $usersCount = $pdo->query("SELECT COUNT(*) AS cnt FROM users")->fetch(PDO::FETCH_ASSOC)['cnt'];

        // Sales Today Table
        $stmt = $pdo->prepare("
            SELECT s.sale_id, s.medicine_id, m.medicine_name, s.quantity_sold, s.total_amount, s.sale_date
            FROM sales s
            LEFT JOIN medicines m ON s.medicine_id = m.medicine_id
            WHERE DATE(s.sale_date) = ?
            ORDER BY s.sale_date DESC, s.sale_id DESC
        ");
        $stmt->execute([$today]);
        $salesTodayRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
    ?>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value">₱ <?php echo number_format($cashSalesToday,2); ?></div>
                        <div class="stat-label">Cash Sales Today (<?php echo date('M d, Y', strtotime($today)); ?>)</div>
                    </div>
                    <div class="stat-icon blue"><img src="assets/images/cash_icon.png" alt="Cash"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?php echo number_format($totalMedicineSold); ?></div>
                        <div class="stat-label">Total Medicine Sold (Today)</div>
                    </div>
                    <div class="stat-icon teal"><img src="assets/images/medicine_sold_icon.png" alt="Sold"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?php echo number_format($addedMedicines); ?></div>
                        <div class="stat-label">Added Medicines</div>
                    </div>
                    <div class="stat-icon green"><img src="assets/images/add_medicine_icon.png" alt="Added"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?php echo number_format($expiredCount); ?></div>
                        <div class="stat-label">Expired Medicines</div>
                    </div>
                    <div class="stat-icon blue"><img src="assets/images/calendar_icon.png" alt="Expired"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?php echo number_format($categoriesCount); ?></div>
                        <div class="stat-label">Medicine Categories</div>
                    </div>
                    <div class="stat-icon teal"><img src="assets/images/category_icon.png" alt="Categories"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value"><?php echo number_format($usersCount); ?></div>
                        <div class="stat-label">System Users</div>
                    </div>
                    <div class="stat-icon green"><img src="assets/images/users_count_icon.png" alt="Users"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Today Table -->
    <div class="sales-table-container">
        <div class="table-header">
            <h4>Sales Today</h4>
            <div class="d-flex align-items-center">
                <div class="search-box me-3"> 
                    <input type="text" id="searchProduct" placeholder="Search Product">
                </div>

                <div class="dropdown">
                    <button class="sort-btn dropdown-toggle" type="button" id="sortDropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <span>Sort</span>
                    </button>
                    
                    <ul class="dropdown-menu" aria-labelledby="sortDropdownMenuButton" id="sortDropdown">
                        <h6 class="dropdown-header">Product Name</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="product_name" data-sort-order="asc">A - Z</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="product_name" data-sort-order="desc">Z - A</a></li>
                        <li><hr class="dropdown-divider"></li>
                        
                        <h6 class="dropdown-header">Quantity</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="quantity" data-sort-order="desc">Max - Min</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="quantity" data-sort-order="asc">Min - Max</a></li>
                        <li><hr class="dropdown-divider"></li>

                        <h6 class="dropdown-header">Price (Unit Cost)</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="unit_cost" data-sort-order="desc">Max - Min</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="unit_cost" data-sort-order="asc">Min - Max</a></li>
                        <li><hr class="dropdown-divider"></li>
                        </ul>
                </div>
            </div>
        </div>


        <div class="table-responsive">
            <table class="sales-table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total Price</th>
                    </tr>
                </thead>
                <tbody id="salesTodayBody">
                    <?php if (empty($salesTodayRows)): ?>
                        <tr><td colspan="5" style="text-align:center; font-style:italic;">No sales for today.</td></tr>
                    <?php else: ?>
                        <?php foreach ($salesTodayRows as $row): ?>
                                <td><?php echo htmlspecialchars($row['medicine_name'] ?: 'Unknown'); ?></td>
                                <td><?php echo (int)$row['quantity_sold']; ?></td>
                                <td>₱ <?php echo number_format(($row['total_amount'] / max(1, (int)$row['quantity_sold'])),2); ?></td>
                                <td>₱ <?php echo number_format($row['total_amount'],2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/dashboard.js"></script>
<script src="assets/js/notifications.js"></script>
</body>
</html>
