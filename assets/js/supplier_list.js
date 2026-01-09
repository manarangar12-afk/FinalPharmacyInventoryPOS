// Search Functionality
document.getElementById('searchSupplier').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const tableRows = document.querySelectorAll('.sales-table tbody tr');

    tableRows.forEach(row => {
        const supplierName = row.cells[1].textContent.toLowerCase();
        row.style.display = supplierName.includes(searchValue) ? '' : 'none';
    });
});

// Open Modal for adding/updating a supplier
function openSupplierModal(supplierId = null) {
    document.getElementById('supplierModal').style.display = 'flex';

    if (supplierId) {
        // If we are editing, fetch the supplier details and populate the form
        fetch(`actions/get_supplier.php?id=${supplierId}`)
            .then(res => res.json())
            .then(supplier => {
                document.getElementById('supplierId').value = supplier.supplier_id;
                document.getElementById('supplierName').value = supplier.supplier_name;
                document.getElementById('contactNumber').value = supplier.contact_number;
                document.getElementById('address').value = supplier.address;
            });
    } else {
        // Reset the form for adding a new supplier
        document.getElementById('supplierName').value = '';
        document.getElementById('contactNumber').value = '';
        document.getElementById('address').value = '';

    }
}

// Close Modal
function closeSupplierModal() {
    document.getElementById('supplierModal').style.display = 'none';
}

// Save Supplier (new or edit)
function saveSupplier(event) {
    event.preventDefault();  // Prevent default form submission

    const supplierId = document.getElementById('supplierId').value;
    const supplierName = document.getElementById('supplierName').value.trim();
    const contactNumber = document.getElementById('contactNumber').value.trim();
    const address = document.getElementById('address').value.trim();

    // Validate required fields
    if (!supplierName) {
        alert("Please enter the supplier name.");
        return;
    }

    const formData = new FormData();
    formData.append("supplier_name", supplierName);
    formData.append("contact_number", contactNumber);
    formData.append("address", address);

    let url = "actions/save_supplier.php";
    if (supplierId) {
        formData.append("supplier_id", supplierId);  // for updating
        url = "actions/update_supplier.php";  // URL for updating
    }

    fetch(url, { method: "POST", body: formData })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "success") {
                alert("Supplier saved successfully!");
                closeSupplierModal();
                loadSuppliers();  // Reload the suppliers list
            } else {
                alert("Error: " + data);
            }
        })
        .catch(err => console.error("Error:", err));
}

// Load Suppliers (initial load or after any changes like save/delete)
function loadSuppliers() {
    fetch("actions/load_suppliers.php")
        .then(res => res.json())
        .then(suppliers => {
            const tbody = document.querySelector('.sales-table tbody');
            tbody.innerHTML = "";  // Clear current rows

            if (suppliers.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; font-style:italic;">No suppliers found.</td></tr>`;
                return;
            }

            suppliers.forEach((supplier, index) => {
                const tr = document.createElement('tr');
                tr.dataset.id = supplier.supplier_id; // Add this
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${supplier.supplier_name}</td>
                    <td>${supplier.contact_number}</td>
                    <td>${supplier.address}</td>
                    <td>
                        <button class="action-btn edit-btn" title="Edit">
                            <img src="assets/images/edit_icon.png" alt="Edit">
                        </button>
                        <button class="action-btn delete-btn" title="Delete">
                            <img src="assets/images/delete_icon.png" alt="Delete">
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
            
        })
        .catch(err => console.error("Error loading suppliers:", err));
}

// Delete Supplier
function deleteSupplier(supplierId) {
    if (!confirm("Are you sure you want to delete this supplier?")) return;

    fetch(`actions/delete_supplier.php?id=${supplierId}`, { method: "GET" })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "success") {
                alert("Supplier deleted successfully!");
                loadSuppliers();  // Reload supplier list
            } else {
                alert("Error: " + data);
            }
        })
        .catch(err => console.error("Error deleting supplier:", err));
}


document.addEventListener("DOMContentLoaded", function() {
    loadSuppliers();
});

const supplierTableBody = document.querySelector('.sales-table tbody');

supplierTableBody.addEventListener('click', (e) => {
    const row = e.target.closest('tr');
    if (!row) return;

    const supplierId = row.dataset.id; // We'll store the ID in a data attribute

    // Edit button
    if (e.target.closest('.edit-btn')) {
        openSupplierModal(row.dataset.id);
    }

    // Delete button
    if (e.target.closest('.delete-btn')) {
        deleteSupplier(row.dataset.id);
    }
});

$(document).ready(function() {
    // Sorting Logic for Supplier List
    $(document).on('click', '.sort-action', function(e) {
        e.preventDefault();

        const sortBy = $(this).data('sort-by');
        const sortOrder = $(this).data('sort-order');

        console.log("Sorting triggered:", sortBy, sortOrder);

        sortSupplierList(sortBy, sortOrder);
    });

    function sortSupplierList(sortBy, sortOrder) {
        const $tbody = $('table.sales-table tbody');
        const rows = $tbody.find('tr').filter(function() {
            return $(this).find('td').length > 1;
        }).get();

        if (rows.length === 0) return;

        rows.sort(function(a, b) {
            let valA, valB;
            let cellIndex = -1;

            // Map the data-sort-by value to the correct column index
            switch (sortBy) {
                case 'supplier_name':   cellIndex = 1; break;
                case 'contact_number':  cellIndex = 2; break;
                case 'address':         cellIndex = 3; break;
                default: return 0;
            }

            valA = $(a).find('td').eq(cellIndex).text().trim();
            valB = $(b).find('td').eq(cellIndex).text().trim();

            let comparison;

            if (sortBy === 'supplier_name' || sortBy === 'address') {
                // Alphabetical sorting for Supplier Name and Address
                comparison = valA.localeCompare(valB);
            } else if (sortBy === 'contact_number') {
                // Numeric sorting for Contact Number
                const numA = parseInt(valA.replace(/[^0-9]/g, '')) || 0;
                const numB = parseInt(valB.replace(/[^0-9]/g, '')) || 0;
                comparison = numA - numB;
            }

            return sortOrder === 'asc' ? comparison : -comparison;
        });

        // Re-append rows to the table body to reflect the new sorted order
        $.each(rows, function(index, row) {
            $tbody.append(row);
        });
    }
});
