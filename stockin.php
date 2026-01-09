<?php
session_start();
include "includes/database.php";

try {
    // Fetch all suppliers
    $stmt = $pdo->prepare("SELECT * FROM suppliers ORDER BY supplier_name ASC");
    $stmt->execute();
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch all medicines
    $stmt = $pdo->prepare("SELECT * FROM medicines ORDER BY medicine_name ASC");
    $stmt->execute();
    $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch all stock-in records, including expiration date
    $stmt = $pdo->prepare("SELECT si.stock_in_id, si.date_received, si.expiration_date, m.medicine_name, m.measurement, si.quantity, si.price, s.supplier_name, u.username, u.role
                           FROM stock_in si 
                           JOIN medicines m ON si.medicine_id = m.medicine_id 
                           JOIN suppliers s ON si.supplier_id = s.supplier_id 
                           JOIN users u ON si.user_id = u.user_id
                           ORDER BY si.date_received DESC");
    $stmt->execute();
    $stock_in = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock In - PharmAC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="assets/css/stockin.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<main class="main-content">
    <div class="sales-table-container">
        <div class="table-header">
            <h4>Stocking In</h4>
            <div class="d-flex align-items-center">
                <button class="new-stock-btn" onclick="openNewStockModal()">
                    <span>+ New Stock</span>
                </button>
                <div class="search-box">
                    <input type="text" id="searchProduct" placeholder="Search Product">
                </div>
                <div class="dropdown">
                    <button class="sort-btn dropdown-toggle" type="button" id="sortSalesBtn" data-bs-toggle="dropdown" aria-expanded="false">
                        <span>Sort</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="sortSalesBtn">
                    <h6 class="dropdown-header">Stock-In Date</h6>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="stockin_date" data-sort-order="desc">Newest First</a></li>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="stockin_date" data-sort-order="asc">Oldest First</a></li>
                    <li><hr class="dropdown-divider"></li>

                    <h6 class="dropdown-header">Expiry Date</h6>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="expiry_date" data-sort-order="asc">Newest First</a></li>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="expiry_date" data-sort-order="desc">Oldest First</a></li>
                    <li><hr class="dropdown-divider"></li>
                    
                    <h6 class="dropdown-header">Product Info</h6>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="product_info" data-sort-order="desc">A - Z</a></li>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="product_info" data-sort-order="asc">Z - A</a></li>
                    <li><hr class="dropdown-divider"></li>
                    
                    <h6 class="dropdown-header">Quantity</h6>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="quantity" data-sort-order="desc">Max - Min</a></li>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="quantity" data-sort-order="asc">Min - Max</a></li>

                    <h6 class="dropdown-header">Price</h6>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="price" data-sort-order="desc">Highest Price</a></li>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="price" data-sort-order="asc">Lowest Price</a></li>
                    <li><hr class="dropdown-divider"></li>
                    
                    <h6 class="dropdown-header">Supplier Name</h6>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="supplier_name" data-sort-order="desc">A - Z</a></li>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="supplier_name" data-sort-order="asc">Z - A</a></li>
                </ul>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="sales-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Stock In Date</th>
                        <th>Expiry Date</th>
                        <th>Product Info</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Supplier Name</th>
                        <th>Logged By</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="stockInTableBody">
                    <?php if (!empty($stock_in)): ?>
                        <?php foreach ($stock_in as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= date('F j, Y', strtotime($row['date_received'])) ?></td>
                            <td><?= date('F j, Y', strtotime($row['expiration_date'])) ?></td>
                            <td><?= htmlspecialchars($row['medicine_name']) . " " . htmlspecialchars($row['measurement']) ?></td>
                            <td><?= $row['quantity'] ?></td>
                            <td>₱ <?= number_format($row['price'], 2) ?></td>
                            <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                            <td>
                                Username: <?= htmlspecialchars($row['username']) ?><br>
                                Role: <?= htmlspecialchars($row['role']) ?>
                            </td>
                            <td>
                                <button class="action-btn edit-btn" title="Edit"data-id="<?= htmlspecialchars($row['stock_in_id']) ?>" onclick="loadEditStockModal(<?= htmlspecialchars($row['stock_in_id']) ?>)">
                                <img src="assets/images/edit_icon.png" alt="Edit">
                                </button>
                                <button class="action-btn delete-btn" title="Delete"data-id="<?= htmlspecialchars($row['stock_in_id']) ?>"onclick="deleteStock(<?= htmlspecialchars($row['stock_in_id']) ?>)">
                                <img src="assets/images/delete_icon.png" alt="Delete">
                            </button>
                        </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align:center; font-style:italic;">No stock-in records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- New Stock Modal -->
<div id="newStockModal" class="modal-overlay">
    <div class="modal-content new-stock-modal">
        <div class="modal-header-custom">
            <h5>Stocking In Form</h5>
        </div>
        <div class="modal-body-custom">
            <!-- Supplier Selection Dropdown -->
            <div class="form-group">
                <label>Supplier</label>
                <select class="form-select" id="supplierSelect">
                    <option value="">Select Supplier</option>
                    <!-- Dynamically populate suppliers -->
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?= $supplier['supplier_id'] ?>"><?= htmlspecialchars($supplier['supplier_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Expiry Date</label>
                <input type="date" id="expiryDate" class="form-control">
            </div>

            <!-- Product Selection Dropdown -->
            <div class="form-row">
                <div class="form-group">
                    <label>Product</label>
                    <select class="form-select" id="productSelect">
                        <option>Select Product</option>
                        <!-- Dynamically populate medicines -->
                        <?php foreach ($medicines as $medicine): ?>
                            <option value="<?= $medicine['medicine_id'] ?>"><?= htmlspecialchars($medicine['medicine_name']) . " " . htmlspecialchars($medicine['measurement']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Quantity Input -->
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" class="form-control" id="quantity" value="">
                </div>
                <!-- Price Input -->
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" class="form-control" id="price" value="">
                </div>
                <div class="form-group-btn">
                    <button class="add-to-list-btn" onclick="addToStockList()">+ Add to List</button>
                </div>
            </div>

            <!-- Stock List Table -->
            <!-- Stock List Table -->
            <div class="products-list">
                <table class="list-table">
                    <thead>
                        <tr>
                            <th>Expiry Date</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price per Med</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="stockList">
                        <!-- Dynamically added rows will go here -->
                    </tbody>
                </table>
                <div class="total-row">
                    <span>Total:</span>
                    <span id="totalAmount">0</span>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer-custom">
                <button class="btn-submit" onclick="saveStock()">Save</button>
                <button class="btn-cancel" onclick="closeNewStockModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<div id="editStockModal" class="modal-overlay" style="display:none;">
    <div class="modal-content new-stock-modal">
        <div class="modal-header-custom">
            <h5>Edit Stock Entry</h5>
        </div>
        <div class="modal-body-custom">
            <form id="editStockForm">
                <input type="hidden" id="editStockInId" name="stock_in_id">
                <input type="hidden" id="editMedicineId" name="medicine_id">
                <input type="hidden" id="editOriginalQuantity" name="original_quantity">

                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" class="form-control" id="editProductName" disabled>
                </div>
                <div class="form-group">
                    <label>Supplier Name</label>
                    <input type="text" class="form-control" id="editSupplierName" disabled>
                </div>
                
                <div class="form-group">
                    <label>New Expiry Date</label>
                    <input type="date" id="editExpirationDate" name="expiration_date" class="form-control">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>New Quantity</label>
                        <input type="number" class="form-control" id="editQuantity" name="quantity" required>
                    </div>
                    <div class="form-group">
                        <label>New Price (Per Unit)</label>
                        <input type="number" step="0.01" class="form-control" id="editPrice" name="price" required>
                    </div>
                </div>
            </form>
            
            <div class="modal-footer-custom">
                <button class="btn-submit" onclick="submitEditStock()">Update</button>
                <button class="btn-cancel" onclick="closeEditStockModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/stockin.js"></script>
<script src="assets/js/notifications.js"></script>
</body>
</html>
