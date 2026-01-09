<?php
session_start();
// Include the database connection
include "includes/database.php";

try {
    $stmt = $pdo->prepare("
        SELECT m.medicine_id, m.medicine_name, si.quantity, si.date_received, si.expiration_date, m.measurement
        FROM medicines m
        LEFT JOIN stock_in si ON m.medicine_id = si.medicine_id
        WHERE si.expiration_date < CURDATE()
        ORDER BY si.expiration_date ASC
    ");
    $stmt->execute();
    $expiredMedicines = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expired List - PharmAC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="assets/css/expired_list.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<main class="main-content">
    <div class="sales-table-container">
        <div class="table-header">
            <h4>Expired List</h4>
            <div class="d-flex align-items-center">
                <div class="search-box">
                    <input type="text" id="searchProduct" placeholder="Search Product">
                </div>
                <!-- Sort Dropdown -->
                <div class="dropdown">
                    <button class="sort-btn dropdown-toggle" type="button" id="sortExpiredBtn" data-bs-toggle="dropdown" aria-expanded="false">
                        <span>Sort</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="sortExpiredBtn">
                        <h6 class="dropdown-header">Product Information</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="product_info" data-sort-order="asc">A - Z</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="product_info" data-sort-order="desc">Z - A</a></li>
                        <li><hr class="dropdown-divider"></li>

                        <h6 class="dropdown-header">Date Received</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="date_received" data-sort-order="asc">Oldest First</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="date_received" data-sort-order="desc">Newest First</a></li>
                        <li><hr class="dropdown-divider"></li>

                        <h6 class="dropdown-header">Date Expired</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="expiration_date" data-sort-order="asc">Oldest First</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="expiration_date" data-sort-order="desc">Newest First</a></li>
                        <li><hr class="dropdown-divider"></li>

                        <h6 class="dropdown-header">Quantity</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="quantity" data-sort-order="asc">Lowest First</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="quantity" data-sort-order="desc">Highest First</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="sales-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date Received</th>
                        <th>Date Expired</th>
                        <th>Product Information</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($expiredMedicines)): ?>
                        <?php foreach ($expiredMedicines as $index => $medicine): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= date("F j, Y", strtotime($medicine['date_received'])) ?></td>
                            <td><?= date("F j, Y", strtotime($medicine['expiration_date'])) ?></td>
                            <td>
                                <div class="product-sku">MID: <?= $medicine['medicine_id'] ?></div>
                                <div class="product-name">
                                    Name: <?= htmlspecialchars($medicine['medicine_name']) ?> <?= htmlspecialchars($medicine['measurement']) ?>
                                </div>
                            </td>
                            <td><?php echo isset($medicine['quantity']) ? $medicine['quantity'] : 0; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; font-style:italic;">No expired medicines found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/expired_list.js"></script>
<script src="assets/js/notifications.js"></script>
</body>
</html>
