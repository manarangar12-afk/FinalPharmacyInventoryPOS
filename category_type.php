<?php
session_start();

// catery_type.php
include "includes/database.php"; // $pdo connection

try {
    // Fetch categories
    $stmt = $pdo->query("SELECT category_id, category_name FROM categories ORDER BY category_name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch types
    $stmt = $pdo->query("SELECT type_id, type_name FROM types ORDER BY type_name ASC");
    $types = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medicine Category and Type - PharmAC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/sidebar.css">
<link rel="stylesheet" href="assets/css/category_type.css">
</head>
<body>

<?php include "includes/sidebar.php"; ?>

<main class="main-content">
<div class="category-type-container">
    <div class="tables-wrapper">
        <div class="table-section">
            <div class="table-header">
                <h5>Category and Type</h5>
                <div class="d-flex align-items-center gap-2">
                    <button class="new-category-btn" onclick="openCategoryModal()">+ New Category</button>
                    <button class="new-type-btn" onclick="openTypeModal()">+ New Type</button>
                    <div class="search-box">
                        <input type="text" id="searchCategory" placeholder="Search Category or Type">
                    </div>
                    
                    <div class="dropdown">
                        <button class="sort-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Sort
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item sort-action" href="#" data-sort-order="asc">A - Z (Alphabetical)</a></li>
                            <li><a class="dropdown-item sort-action" href="#" data-sort-order="desc">Z - A (Reverse)</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="split-tables">
                <div class="table-half">
                    <div class="table-responsive">
                        <table class="category-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Category</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="sortable-tbody">
                                <?php if(empty($categories)): ?>
                                    <tr><td colspan="3" style="text-align:center; font-style:italic;">No categories found.</td></tr>
                                <?php else: ?>
                                    <?php foreach($categories as $i => $cat): ?>
                                        <tr data-id="<?= $cat['category_id'] ?>">
                                            <td><?= $i + 1 ?></td>
                                            <td><?= htmlspecialchars($cat['category_name']) ?></td>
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

                <div class="table-half">
                    <div class="table-responsive">
                        <table class="type-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="sortable-tbody">
                                <?php if(empty($types)): ?>
                                    <tr><td colspan="3" class="text-center">No types found.</td></tr>
                                <?php else: ?>
                                    <?php foreach($types as $i => $type): ?>
                                        <tr data-id="<?= $type['type_id'] ?>">
                                            <td><?= $i + 1 ?></td>
                                            <td><?= htmlspecialchars($type['type_name']) ?></td>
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
            </div>
        </div>
    </div>
</div>
</main>

<!-- Category Modal -->
<div id="categoryModal" class="modal-overlay">
    <div class="modal-content category-modal">
        <div class="modal-header-custom"><h5>Medicine Category Form</h5></div>
        <div class="modal-body-custom">
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" class="form-control" id="categoryName">
            </div>
            <div class="modal-footer-custom">
                <button class="btn-save" onclick="saveCategory()">Save</button>
                <button class="btn-cancel" onclick="closeCategoryModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Type Modal -->
<div id="typeModal" class="modal-overlay">
    <div class="modal-content type-modal">
        <div class="modal-header-custom"><h5>Medicine Type Form</h5></div>
        <div class="modal-body-custom">
            <div class="form-group">
                <label>Type Name</label>
                <input type="text" class="form-control" id="typeName">
            </div>
            <div class="modal-footer-custom">
                <button class="btn-save" onclick="saveType()">Save</button>
                <button class="btn-cancel" onclick="closeTypeModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/category_type.js"></script>
<script src="assets/js/notifications.js"></script>
</body>
</html>
