<?php
session_start();
include "includes/database.php"; // $pdo connection

try {
    // Fetch medicines with category and type names
    $stmt = $pdo->query("
        SELECT m.medicine_id, m.medicine_name, m.measurement, m.price,
               c.category_name, t.type_name
        FROM medicines m
        LEFT JOIN categories c ON m.category_id = c.category_id
        LEFT JOIN types t ON m.type_id = t.type_id
        ORDER BY m.medicine_name ASC
    ");
    $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch categories for dropdown
    $categories = $pdo->query("SELECT category_id, category_name FROM categories ORDER BY category_name ASC")->fetchAll(PDO::FETCH_ASSOC);

    // Fetch types for dropdown
    $types = $pdo->query("SELECT type_id, type_name FROM types ORDER BY type_name ASC")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medicine List - PharmAC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/sidebar.css">
<link rel="stylesheet" href="assets/css/medicine_list.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<main class="main-content">
<div class="sales-table-container">
    <div class="table-header">
        <h4>Medicine List</h4>
        <div class="d-flex align-items-center">
            <button class="new-medicine-btn" onclick="openMedicineModal()">+ New Medicine</button>
            <div class="search-box">
                <input type="text" id="searchProduct" placeholder="Search Product">
            </div>
            <div class="dropdown">
            <button class="sort-btn dropdown-toggle" type="button" id="sortMedicineBtn" data-bs-toggle="dropdown" aria-expanded="false">
                <span>Sort</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="sortMedicineBtn">
                <h6 class="dropdown-header">Product Information</h6>
                <li><a class="dropdown-item sort-action" href="#" data-sort-by="product_info" data-sort-order="asc">A - Z</a></li>
                <li><a class="dropdown-item sort-action" href="#" data-sort-by="product_info" data-sort-order="desc">Z - A</a></li>
                <li><hr class="dropdown-divider"></li>

                <h6 class="dropdown-header">Category</h6>
                <li><a class="dropdown-item sort-action" href="#" data-sort-by="category" data-sort-order="asc">A - Z</a></li>
                <li><a class="dropdown-item sort-action" href="#" data-sort-by="category" data-sort-order="desc">Z - A</a></li>
                <li><hr class="dropdown-divider"></li>

                <h6 class="dropdown-header">Type</h6>
                <li><a class="dropdown-item sort-action" href="#" data-sort-by="type" data-sort-order="asc">A - Z</a></li>
                <li><a class="dropdown-item sort-action" href="#" data-sort-by="type" data-sort-order="desc">Z - A</a></li>
                <li><hr class="dropdown-divider"></li>

                <h6 class="dropdown-header">Price</h6>
                <li><a class="dropdown-item sort-action" href="#" data-sort-by="price" data-sort-order="asc">Lowest First</a></li>
                <li><a class="dropdown-item sort-action" href="#" data-sort-by="price" data-sort-order="desc">Highest First</a></li>
            </ul>
        </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="sales-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Information</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Price per med</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($medicines)): ?>
                    <tr><td colspan="5" style="text-align:center; font-style:italic;">No medicines found.</td></tr>
                <?php else: ?>
                    <?php foreach($medicines as $i => $med): ?>
                        <tr data-id="<?= $med['medicine_id'] ?>">
                            <td><?= $i + 1 ?></td>
                            <td>
                                <div class="product-sku">MID: <?= htmlspecialchars($med['medicine_id']) ?></div>
                                <div class="product-name">Name: <?= htmlspecialchars($med['medicine_name']) ?> <?= htmlspecialchars($med['measurement']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($med['category_name']) ?></td>
                            <td><?= htmlspecialchars($med['type_name']) ?></td>
                            <td><?= htmlspecialchars($med['price']) ?></td>
                            <td>
                                <button class="action-btn edit-btn" title="Edit"><img src="assets/images/edit_icon.png" alt="Edit"></button>
                                <button class="action-btn delete-btn" title="Delete"><img src="assets/images/delete_icon.png" alt="Delete"></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</main>

<!-- Medicine Modal -->
<div id="medicineModal" class="modal-overlay">
    <div class="modal-content medicine-modal">
        <div class="modal-header-custom"><h5>Medicine List Form</h5></div>
        <div class="modal-body-custom">
            <div class="form-row-two">
                <div class="form-group">
                    <label>Medicine ID (Auto-generated)</label>
                    <input type="text" class="form-control" id="medicineId" readonly placeholder="Auto-generated ID">
                </div>
            </div>

            <div class="form-row-two">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" class="form-control" id="medicineName" placeholder="Enter medicine name">
                </div>
            </div>

            <div class="form-row-two">
                <div class="form-group">
                    <label>Category</label>
                    <select class="form-select" id="category">
                        <option>Select Category</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select class="form-select" id="type">
                        <option>Select Type</option>
                        <?php foreach($types as $type): ?>
                            <option value="<?= $type['type_id'] ?>"><?= htmlspecialchars($type['type_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row-two">
                <div class="form-group">
                    <label>Measurement</label>
                    <input type="text" class="form-control" id="measurement" placeholder="Enter measurement">
                </div>
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" class="form-control" id="price" placeholder="Enter price">
                </div>
            </div>

            <div class="modal-footer-custom">
                <!-- Save button for new record, Update button for editing -->
                <button type="button" class="btn-save" id="saveButton" onclick="saveMedicine(event)">Save</button>
                <button type="button" class="btn-save" id="updateButton" style="display: none;" onclick="updateMedicine(event)">Update</button>
                <button type="button" class="btn-cancel" onclick="closeMedicineModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/medicine_list.js"></script>
<script src="assets/js/notifications.js"></script>
</body>
</html>
