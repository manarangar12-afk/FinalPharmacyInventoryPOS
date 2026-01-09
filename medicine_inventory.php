<?php 
session_start();
require_once __DIR__ . "/includes/database.php";
$sortOrder = isset($_GET['sort']) ? $_GET['sort'] : 'm.medicine_name ASC'; // Default sort
$allowedSorts = [
    // Name
    'm.medicine_name ASC', 'm.medicine_name DESC',
    // Stock In (Calculated Column)
    'stock_in_total DESC', 'stock_in_total ASC',
    // Quantity Sold (Calculated Column)
    'sold_total DESC', 'sold_total ASC',
    // Expired (Calculated Column)
    'expired_total DESC', 'expired_total ASC'
];

if (!in_array($sortOrder, $allowedSorts)) {
    $sortOrder = 'm.medicine_name ASC'; // Fallback to safe default
}
$query = "
    SELECT 
        m.medicine_id,
        m.medicine_name,

        -- Total Stock In
        COALESCE((
            SELECT SUM(si.quantity)
            FROM stock_in si
            WHERE si.medicine_id = m.medicine_id
        ), 0) AS stock_in_total,

        -- Total Sold
        COALESCE((
            SELECT SUM(s.quantity_sold)
            FROM sales s
            WHERE s.medicine_id = m.medicine_id
        ), 0) AS sold_total,

        -- Expired stock (expired stock_in minus sold)
        GREATEST(
            COALESCE((
                SELECT SUM(si.quantity)
                FROM stock_in si
                WHERE si.medicine_id = m.medicine_id
                  AND si.expiration_date < CURDATE()
            ), 0)
            -
            COALESCE((
                SELECT SUM(s.quantity_sold)
                FROM sales s
                WHERE s.medicine_id = m.medicine_id
            ), 0),
            0
        ) AS expired_total,
        
        -- Calculated Available Stock (Alias for internal use)
        (
            COALESCE((SELECT SUM(si.quantity) FROM stock_in si WHERE si.medicine_id = m.medicine_id), 0) -
            COALESCE((SELECT SUM(s.quantity_sold) FROM sales s WHERE s.medicine_id = m.medicine_id), 0) -
            COALESCE((SELECT SUM(e.quantity) FROM expired_medicines e WHERE e.medicine_id = m.medicine_id), 0)
        ) AS available_stock
        
    FROM medicines m
    ORDER BY {$sortOrder}
";

$stmt = $pdo->prepare($query);
$stmt->execute();
$medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine Inventory - PharmAC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="assets/css/medicine_inventory.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>
<?php include "includes/database.php"; ?>

<main class="main-content overflow-auto">
    <div class="inventory-table-container">
        <div class="table-header">
            <h4>Medicine Inventory</h4>
            <div class="d-flex align-items-center">
                <div class="search-box">
                    <input type="text" id="medicineSearchInput" placeholder="Search Medicine">
                </div>
                <div class="dropdown">
                    <button class="sort-btn dropdown-toggle" type="button" id="sortDropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <span>Sort</span>
                    </button>
                    
                    <ul class="dropdown-menu" aria-labelledby="sortDropdownMenuButton" id="sortDropdown">
                        <h6 class="dropdown-header">Medicine Name</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="medicine_name" data-sort-order="asc">A - Z</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="medicine_name" data-sort-order="desc">Z - A</a></li>
                        <li><hr class="dropdown-divider"></li>
                        
                        <h6 class="dropdown-header">Stockin</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="stock_in_total" data-sort-order="desc">Max - Min</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="stock_in_total" data-sort-order="asc">Min - Max</a></li>
                        <li><hr class="dropdown-divider"></li>

                        <h6 class="dropdown-header">Quantity Sold</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="sold_total" data-sort-order="desc">Max - Min</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="sold_total" data-sort-order="asc">Min - Max</a></li>
                        <li><hr class="dropdown-divider"></li>

                        <h6 class="dropdown-header">Expired</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="expired_total" data-sort-order="desc">Max - Min</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="expired_total" data-sort-order="asc">Min - Max</a></li>
                    </ul>
                </div>
                </div>
        </div>

        <div class="table-responsive">
            <table class="inventory-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Medicine Name</th>
                        <th>Stock In</th>
                        <th>Quantity Sold</th>
                        <th>Expired</th>
                        <th>Available Stock</th>
                    </tr>
                </thead>
                <tbody id="inventoryTableBody"> 
                    <?php 
                    $i = 1;
                    foreach ($medicines as $med) {
                        // The available stock value is already calculated in the query as available_stock
                        // but we keep the calculation here for display consistency.
                        $available = $med["available_stock"];
                        if ($available < 0) $available = 0;
                        
                        // Use a class for expired/low stock highlighting if needed
                        // $row_class = ($med["expired_total"] > 0 && $available > 0) ? 'table-danger' : '';
                    ?>
                    <tr>
                        <td><?= $i++; ?></td> 
                        <td><?= htmlspecialchars($med["medicine_name"]); ?></td> 
                        <td><?= $med["stock_in_total"]; ?></td>
                        <td><?= $med["sold_total"]; ?></td>
                        <td><?= $med["expired_total"]; ?></td>
                        <td><?= $available; ?></td> 
                    </tr>
                    <?php } ?>

                    <?php if (count($medicines) === 0): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; font-style:italic;">No medicines found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/medicine_inventory.js"></script>
<script src="assets/js/notifications.js"></script>
    </body>
</html>
