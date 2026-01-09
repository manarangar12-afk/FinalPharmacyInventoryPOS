<?php
session_start();
include "includes/database.php";

try {
    // Fetch all suppliers
    $stmt = $pdo->prepare("SELECT * FROM suppliers ORDER BY supplier_name ASC");
    $stmt->execute();
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier List - PharmAC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="assets/css/supplier_list.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<main class="main-content">
    <div class="sales-table-container">
        <div class="table-header">
            <h4>Supplier List</h4>
            <div class="d-flex align-items-center">
                <button class="new-supplier-btn" onclick="openSupplierModal()">
                    <span>+ New Supplier</span>
                </button>
                <div class="search-box">
                    <input type="text" id="searchSupplier" placeholder="Search Supplier">
                </div>
                <div class="dropdown">
                    <button class="sort-btn dropdown-toggle" type="button" id="sortSupplierBtn" data-bs-toggle="dropdown" aria-expanded="false">
                        <span>Sort</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="sortSupplierBtn">
                        <h6 class="dropdown-header">Supplier Name</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="supplier_name" data-sort-order="asc">A - Z</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="supplier_name" data-sort-order="desc">Z - A</a></li>
                        <li><hr class="dropdown-divider"></li>

                        <h6 class="dropdown-header">Contact Number</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="contact_number" data-sort-order="asc">Ascending</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="contact_number" data-sort-order="desc">Descending</a></li>
                        <li><hr class="dropdown-divider"></li>

                        <h6 class="dropdown-header">Address</h6>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="address" data-sort-order="asc">A - Z</a></li>
                        <li><a class="dropdown-item sort-action" href="#" data-sort-by="address" data-sort-order="desc">Z - A</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="sales-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Supplier Name</th>
                        <th>Contact Number</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($suppliers)): ?>
                        <?php foreach ($suppliers as $index => $supplier): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($supplier['supplier_name']) ?></td>
                            <td><?= htmlspecialchars($supplier['contact_number']) ?></td>
                            <td><?= htmlspecialchars($supplier['address']) ?></td>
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
                            <td colspan="5" style="text-align:center; font-style:italic;">No suppliers found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Supplier Form Modal -->
<div id="supplierModal" class="modal-overlay">
    <div class="modal-content supplier-modal">
        <div class="modal-header-custom">
            <h5>Supplier Form</h5>
        </div>
        <div class="modal-body-custom">
        <input type="hidden" id="supplierId">
            <div class="form-group">
                <label>Supplier Name</label>
                <input type="text" class="form-control" id="supplierName" placeholder="">
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" class="form-control" id="contactNumber" placeholder="">
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" class="form-control" id="address" placeholder="">
            </div>
            <div class="modal-footer-custom">
                <button class="btn-save" onclick="saveSupplier(event)">Save</button>
                <button class="btn-cancel" onclick="closeSupplierModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/supplier_list.js"></script>
<script src="assets/js/notifications.js"></script>
</body>
</html>
