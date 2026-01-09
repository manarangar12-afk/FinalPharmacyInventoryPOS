// Load Categories and Types when the page loads
document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById('searchCategory'); // the single search box
    const categoryTableBody = document.querySelector('.category-table tbody');
    const typeTableBody = document.querySelector('.type-table tbody');

    if (searchInput) {
        searchInput.addEventListener('keyup', () => {
            const query = searchInput.value.toLowerCase();

            // Filter categories
            categoryTableBody.querySelectorAll('tr').forEach(row => {
                const name = row.cells[1].textContent.toLowerCase(); // 2nd column = name
                row.style.display = name.includes(query) ? "" : "none";
            });

            // Filter types
            typeTableBody.querySelectorAll('tr').forEach(row => {
                const name = row.cells[1].textContent.toLowerCase(); // 2nd column = name
                row.style.display = name.includes(query) ? "" : "none";
            });
        });
    }
});


// Function to load categories and types into the tables
function loadCategoriesAndTypes() {
    fetch('actions/load_categories_types.php')
        .then(res => res.json())
        .then(data => {
            // Load categories
            const categoryTableBody = document.querySelector('.category-table tbody');
            categoryTableBody.innerHTML = '';  // Clear current rows

            if (data.categories.length === 0) {
                categoryTableBody.innerHTML = `<tr><td colspan="3" style="text-align:center; font-style:italic;">No categories found.</td></tr>`;
            } else {
                data.categories.forEach((category, index) => {
                    const row = document.createElement('tr');
                    row.setAttribute('data-id', category.category_id);
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${category.category_name}</td>
                        <td>
                            <button class="action-btn edit-btn" title="Edit" onclick="editCategory(${category.category_id})">
                                <img src="assets/images/edit_icon.png" alt="Edit">
                            </button>
                            <button class="action-btn delete-btn" title="Delete" onclick="deleteCategory(${category.category_id})">
                                <img src="assets/images/delete_icon.png" alt="Delete">
                            </button>
                        </td>
                    `;
                    categoryTableBody.appendChild(row);
                });
            }

            // Load types
            const typeTableBody = document.querySelector('.type-table tbody'); // Assuming you have a separate table for types
            typeTableBody.innerHTML = '';  // Clear current rows

            if (data.types.length === 0) {
                typeTableBody.innerHTML = `<tr><td colspan="3" style="text-align:center; font-style:italic;">No types found.</td></tr>`;
            } else {
                data.types.forEach((type, index) => {
                    const row = document.createElement('tr');
                    row.setAttribute('data-id', type.type_id);
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${type.type_name}</td>
                        <td>
                            <button class="action-btn edit-btn" title="Edit" onclick="editType(${type.type_id})">
                                <img src="assets/images/edit_icon.png" alt="Edit">
                            </button>
                            <button class="action-btn delete-btn" title="Delete" onclick="deleteType(${type.type_id})">
                                <img src="assets/images/delete_icon.png" alt="Delete">
                            </button>
                        </td>
                    `;
                    typeTableBody.appendChild(row);
                });
            }
        })
        .catch(err => console.error('Error loading categories and types:', err));
}


// Delete Category
function deleteCategory(categoryId) {
    if (!confirm("Are you sure you want to delete this category?")) return;

    fetch(`actions/delete_category.php?id=${categoryId}`, { method: 'GET' })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "success") {
                alert('Category deleted successfully!');
                loadCategoriesAndTypes(); // Reload categories
            } else {
                alert('Error: ' + data);
            }
        })
        .catch(err => console.error('Error deleting category:', err));
}

// Delete Type
function deleteType(typeId) {
    if (!confirm("Are you sure you want to delete this type?")) return;

    fetch(`actions/delete_type.php?id=${typeId}`, { method: 'GET' })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "success") {
                alert('Type deleted successfully!');
                loadCategoriesAndTypes(); // Reload types
            } else {
                alert('Error: ' + data);
            }
        })
        .catch(err => console.error('Error deleting type:', err));
}

// Open Category Modal for New Category
function openCategoryModal() {
    document.getElementById('categoryModal').style.display = 'flex';
    document.getElementById('categoryName').value = ''; // Clear input
    document.getElementById('categoryModal').dataset.editing = 'false'; // Set it as a new entry
}

// Open Type Modal for New Type
function openTypeModal() {
    document.getElementById('typeModal').style.display = 'flex';
    document.getElementById('typeName').value = ''; // Clear input
    document.getElementById('typeModal').dataset.editing = 'false'; // Set it as a new entry
}

// Save Category
function saveCategory() {
    const categoryName = document.getElementById('categoryName').value;

    if (!categoryName) {
        alert('Please enter a category name.');
        return;
    }

    const data = { category_name: categoryName };

    fetch('actions/save_category.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Category saved successfully!');
            closeCategoryModal();
            loadCategoriesAndTypes();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => console.error('Error saving category:', err));
}

// Save Type
function saveType() {
    const typeName = document.getElementById('typeName').value;

    if (!typeName) {
        alert('Please enter a type name.');
        return;
    }

    const data = { type_name: typeName };

    fetch('actions/save_type.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Type saved successfully!');
            closeTypeModal();
            loadCategoriesAndTypes();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => console.error('Error saving type:', err));
}

// Edit Category (open modal with existing data)
function editCategory(categoryId) {
    const categoryName = document.querySelector(`tr[data-id='${categoryId}'] td:nth-child(2)`).innerText;
    document.getElementById('categoryName').value = categoryName;
    document.getElementById('categoryModal').dataset.editing = 'true';
    document.getElementById('categoryModal').dataset.categoryId = categoryId; // Store ID in the modal
    document.getElementById('categoryModal').style.display = 'flex';
}

// Edit Type (open modal with existing data)
function editType(typeId) {
    const typeName = document.querySelector(`tr[data-id='${typeId}'] td:nth-child(2)`).innerText;
    document.getElementById('typeName').value = typeName;
    document.getElementById('typeModal').dataset.editing = 'true';
    document.getElementById('typeModal').dataset.typeId = typeId; // Store ID in the modal
    document.getElementById('typeModal').style.display = 'flex';
}

// Close Category Modal
function closeCategoryModal() {
    document.getElementById('categoryModal').style.display = 'none';
}

// Close Type Modal
function closeTypeModal() {
    document.getElementById('typeModal').style.display = 'none';
}

// Update Category
function updateCategory() {
    const categoryId = document.getElementById('categoryModal').dataset.categoryId;
    const categoryName = document.getElementById('categoryName').value;

    if (!categoryName) {
        alert('Please enter a category name.');
        return;
    }

    const data = { category_id: categoryId, category_name: categoryName };

    fetch('actions/update_category.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Category updated successfully!');
            closeCategoryModal();
            loadCategoriesAndTypes();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => console.error('Error updating category:', err));
}

// Update Type
function updateType() {
    const typeId = document.getElementById('typeModal').dataset.typeId;
    const typeName = document.getElementById('typeName').value;

    if (!typeName) {
        alert('Please enter a type name.');
        return;
    }

    const data = { type_id: typeId, type_name: typeName };

    fetch('actions/update_type.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Type updated successfully!');
            closeTypeModal();
            loadCategoriesAndTypes();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => console.error('Error updating type:', err));
}

// Attach a single listener to the category table body
const categoryTableBody = document.querySelector('.category-table tbody');

categoryTableBody.addEventListener('click', (e) => {
    const row = e.target.closest('tr'); // Find the row
    if (!row) return; // Clicked outside of a row
    const categoryId = row.dataset.id;

    // Edit button
    if (e.target.closest('.edit-btn')) {
        editCategory(categoryId);
    }

    // Delete button
    if (e.target.closest('.delete-btn')) {
        deleteCategory(categoryId);
    }
});


const typeTableBody = document.querySelector('.type-table tbody');

typeTableBody.addEventListener('click', (e) => {
    const row = e.target.closest('tr');
    if (!row) return;
    const typeId = row.dataset.id;

    // Edit button
    if (e.target.closest('.edit-btn')) {
        editType(typeId);
    }

    // Delete button
    if (e.target.closest('.delete-btn')) {
        deleteType(typeId);
    }
});


$(document).ready(function() {
    console.log("Category/Type JS is active.");

    function performSort(sortOrder) {
        // Targets the tbody class we added to your tables
        const $tableBodies = $('.sortable-tbody');
        
        if ($tableBodies.length === 0) {
            console.error("Error: Could not find any <tbody> with class 'sortable-tbody'");
            return;
        }

        $tableBodies.each(function() {
            const $tbody = $(this);
            const rows = $tbody.find('tr').filter(function() {
                return $(this).find('td').length > 1; 
            }).get();

            rows.sort(function(a, b) {
                const valA = $(a).find('td').eq(1).text().trim().toLowerCase();
                const valB = $(b).find('td').eq(1).text().trim().toLowerCase();

                return sortOrder === 'asc' 
                    ? valA.localeCompare(valB) 
                    : valB.localeCompare(valA);
            });

            $.each(rows, function(index, row) {
                $tbody.append(row);
                $(row).find('td:first').text(index + 1); 
            });
        });
    }

    // Use delegated event to prevent Bootstrap dropdown from blocking the click
    $(document).on('click', '.sort-action', function(e) {
        e.preventDefault();
        e.stopPropagation(); // Stops Bootstrap from killing the event
        
        const order = $(this).attr('data-sort-order');
        console.log("Button Clicked! Sorting order identified as:", order);

        performSort(order);
    });
});