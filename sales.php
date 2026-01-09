<?php
session_start(); 
include "includes/database.php"; // uses $pdo

try {
    // Fetch all sales with medicine names
    $stmt = $pdo->query("
        SELECT 
            s.sale_id,
            s.sale_date,
            s.medicine_id,
            m.medicine_name,
            s.quantity_sold,
            s.total_amount,
            u.username,
            u.role
        FROM sales s
        LEFT JOIN medicines m ON s.medicine_id = m.medicine_id
        LEFT JOIN users u ON s.user_id = u.user_id
        ORDER BY s.sale_date DESC, s.sale_id DESC
    ");
    $salesRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch all medicines with stock calculation
    $query = "
        SELECT 
            m.medicine_id,
            m.medicine_name,
            m.price,
            COALESCE((SELECT SUM(si.quantity) FROM stock_in si WHERE si.medicine_id = m.medicine_id), 0) AS stock_in_total,
            COALESCE((SELECT SUM(s.quantity_sold) FROM sales s WHERE s.medicine_id = m.medicine_id), 0) AS sold_total,
            COALESCE((SELECT SUM(e.quantity) FROM expired_medicines e WHERE e.medicine_id = m.medicine_id), 0) AS expired_total
        FROM medicines m
        ORDER BY m.medicine_name ASC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sales - PharmAC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/sidebar.css">
<link rel="stylesheet" href="assets/css/sales.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<main class="main-content">
    <div class="sales-table-container">
        <div class="table-header">
            <h4>Sales</h4>
            <div class="d-flex align-items-center">
                <button class="new-sale-btn" onclick="openNewSaleModal()">
                    <span>+ New Sale</span>
                </button>
                <div class="search-box">
                    <input type="text" id="searchProduct" placeholder="Search Product">
                </div>
                <div class="dropdown">
                    <button class="sort-btn dropdown-toggle" type="button" id="sortSalesBtn" data-bs-toggle="dropdown" aria-expanded="false">
                        <span>Sort</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="sortSalesBtn">
                    <h6 class="dropdown-header">Sale Date</h6>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="sale_date" data-sort-order="desc">Newest First</a></li>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="sale_date" data-sort-order="asc">Oldest First</a></li>
                    <li><hr class="dropdown-divider"></li>

                    <h6 class="dropdown-header">Product Name</h6>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="medicine_name" data-sort-order="asc">Ascending</a></li>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="medicine_name" data-sort-order="desc">Descending</a></li>
                    <li><hr class="dropdown-divider"></li>
                    
                    <h6 class="dropdown-header">Quantity Sold</h6>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="quantity_sold" data-sort-order="desc">Max - Min</a></li>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="quantity_sold" data-sort-order="asc">Min - Max</a></li>
                    <li><hr class="dropdown-divider"></li>
                    
                    <h6 class="dropdown-header">Total Amount</h6>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="total_amount" data-sort-order="desc">Highest Price</a></li>
                    <li><a class="dropdown-item sort-action" href="#" data-sort-by="total_amount" data-sort-order="asc">Lowest Price</a></li>
                </ul>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="sales-table">
                <thead>
                    <tr>
                    <th>#</th>
                    <th>Sale Date</th>
                    <th>Product Name</th>
                    <th>Quantity Sold</th>
                    <th>Total Price</th>
                    <th>Logged By</th>
                    <th>Action</th>

                    </tr>
                </thead>
                <tbody id=salesTableBody>
                    <?php if (empty($salesRows)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No sales found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($salesRows as $i => $sale): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= date('F j, Y', strtotime($sale['sale_date'])) ?></td>
                            <td><?= htmlspecialchars($sale['medicine_name'] ?: 'Unknown') ?></td>
                            <td><?= (int)$sale['quantity_sold'] ?></td>
                            <td>₱ <?= number_format($sale['total_amount'], 2) ?></td>
                            <td>
                                Username: <?= htmlspecialchars($sale['username'] ?: 'Unknown') ?><br>
                                Role: <?= htmlspecialchars($sale['role'] ?: 'Unknown') ?>
                            </td>
                            <td>
                            <button 
                                    class="action-btn edit-btn" 
                                    title="Edit"
                                    onclick="openEditSaleModal(<?= htmlspecialchars($sale['sale_id']) ?>)">
                                    <img src="assets/images/edit_icon.png" alt="Edit">
                                </button>
                                <button 
                                    class="action-btn delete-btn" 
                                    title="Delete" 
                                    onclick="deleteSale(<?= htmlspecialchars($sale['sale_id']) ?>)"> 
                                    <img src="assets/images/delete_icon.png" alt="Delete">
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- New Sale Modal -->
<div id="newSaleModal" class="modal-overlay">
    <div class="modal-content new-sale-modal">
        <div class="modal-header-custom">
            <h5>New Sale Form</h5>
        </div>
        <div class="modal-body-custom">
            <div class="form-row">
                <div class="form-group">
                    <label>Product</label>
                    <select class="form-select" id="productSelect">
                        <option value="">Select Product</option>
                        <?php foreach ($medicines as $med): 
                            $availableStock = $med["stock_in_total"] - $med["sold_total"] - $med["expired_total"];
                            if ($availableStock < 0) $availableStock = 0;
                        ?>
                        <option value="<?= $med['medicine_id'] ?>" 
                                data-price="<?= $med['price'] ?>" 
                                data-stock="<?= $availableStock ?>">
                            <?= htmlspecialchars($med['medicine_name']) ?> (Available: <?= $availableStock ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" class="form-control" id="quantity" value="1" min="1">
                </div>
                <div class="form-group-btn">
                    <button class="add-to-list-btn" onclick="addToList()">+ Add to List</button>
                </div>
            </div>

            <!-- Products List Table -->
            <div class="products-list">
                <table class="list-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price per med</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="productsList">
                        <!-- dynamically added rows -->
                    </tbody>
                </table>
                <div class="total-row">
                    <span>Total:</span>
                    <span id="totalAmount">0</span>
                </div>
            </div>

            <div class="modal-footer-custom">
                <button class="btn-pay" onclick="openPaymentModal()">Pay</button>
                <button class="btn-cancel" onclick="closeNewSaleModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="modal-overlay">
    <div class="modal-content payment-modal">
        <div class="modal-header-custom"><h5>Payment</h5></div>
        <div class="modal-body-custom">
            <div class="form-group">
                <label>Total Amount</label>
                <input type="text" class="form-control" id="paymentTotal" value="0" readonly>
            </div>
            <div class="form-group">
                <label>Amount Tendered</label>
                <input type="number" class="form-control" id="amountTendered" placeholder="0">
            </div>
            <div class="form-group">
                <label>Change</label>
                <input type="text" class="form-control" id="change" value="0" readonly>
            </div>
            <div class="modal-footer-custom">
                <button class="btn-pay" onclick="saveSale()">Pay</button>
                <button class="btn-cancel" onclick="closePaymentModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<div id="editSaleModal" class="modal-overlay">
    <div class="modal-content payment-modal">
        <div class="modal-header-custom"><h5>Edit Sale Record</h5></div>
        <div class="modal-body-custom">
            <input type="hidden" id="editSaleId"> 
            <input type="hidden" id="editMedicineId">
            <input type="hidden" id="editOriginalQuantity">
            
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" class="form-control" id="editProductName" readonly>
            </div>
            <div class="form-group">
                <label>Price per unit (₱)</label>
                <input type="number" class="form-control" id="editPricePerUnit" step="0.01" readonly>
            </div>
            <div class="form-group">
                <label>New Quantity</label>
                <input type="number" class="form-control" id="editQuantity" min="1">
            </div>
            <div class="form-group">
                <label>New Total Amount (₱)</label>
                <input type="text" class="form-control" id="editTotalAmount" readonly>
            </div>

            <div class="modal-footer-custom">
                <button class="btn-pay" onclick="updateSaleRecord()">Save Changes</button>
                <button class="btn-cancel" onclick="closeEditSaleModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/sales.js"></script>
<script src="assets/js/notifications.js"></script>
</body>
</html>
