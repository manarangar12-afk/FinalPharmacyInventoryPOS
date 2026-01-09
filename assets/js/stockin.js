// Search functionality 
document.getElementById('searchProduct').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const tableRows = document.querySelectorAll('.sales-table tbody tr');
    tableRows.forEach(row => {
        // Targets the entire Product Information cell (index 3)
        const productInfo = row.cells[3].textContent.toLowerCase(); 
        row.style.display = productInfo.includes(searchValue) ? '' : 'none';
    });
});

// Open modal
function openNewStockModal() {
    document.getElementById('newStockModal').style.display = 'flex';
}

// Close modal
function closeNewStockModal() {
    document.getElementById("newStockModal").style.display = "none";
    document.getElementById("quantity").value = "";
    document.getElementById("price").value = "";
    document.getElementById("productSelect").selectedIndex = 0;
    document.getElementById("supplierSelect").selectedIndex = 0;
    document.getElementById("stockList").innerHTML = "";
    document.getElementById("totalAmount").innerText = "0";
}

function loadStockIn() {
    fetch('actions/load_stockin.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector('.sales-table tbody');
            tbody.innerHTML = ''; // Clear existing rows

            if (!data || data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center">No stock-in records found.</td>
                    </tr>
                `;
                return;
            }

            data.forEach((stock, index) => {
                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>
                        ${new Date(stock.date_received).toLocaleDateString('en-US', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        })}
                    </td>
                    <td>
                        ${new Date(stock.expiration_date).toLocaleDateString('en-US', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        })}
                    </td>
                    <td>
                        ${stock.medicine_name || 'Unknown'} ${stock.measurement || ''}
                    </td>
                    <td>${stock.quantity}</td>
                    <td>₱ ${parseFloat(stock.price).toFixed(2)}</td>
                    <td>${stock.supplier_name || 'Unknown'}</td>
                    <td>
                        Username: ${stock.username}<br>
                        Role: ${stock.role}
                    </td>
                    <td>
                        <button class="action-btn edit-btn" title="Edit"
                            onclick="loadEditStockModal(${stock.stock_in_id})">
                            <img src="assets/images/edit_icon.png" alt="Edit">
                        </button>
                        <button class="action-btn delete-btn" title="Delete"
                            onclick="deleteStock(${stock.stock_in_id})">
                            <img src="assets/images/delete_icon.png" alt="Delete">
                        </button>
                    </td>
                `;

                tbody.appendChild(row);
            });
        })
        .catch(err => {
            console.error('Failed to load stock-in records:', err);
            const tbody = document.querySelector('.sales-table tbody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-danger">
                        Failed to load stock-in records.
                    </td>
                </tr>
            `;
        });
}
document.addEventListener('DOMContentLoaded', loadStockIn);


let totalAmount = 0;

// Add product to stock list
function addToStockList() {
    const supplierSelect = document.getElementById("supplierSelect");
    const productSelect = document.getElementById("productSelect");
    const quantity = parseFloat(document.getElementById("quantity").value);
    const price = parseFloat(document.getElementById("price").value);
    const expiryDate = document.getElementById("expiryDate").value;

    if (!supplierSelect.value) {
        alert("Please select a supplier.");
        return;
    }
    if (!productSelect.value) {
        alert("Please select a product.");
        return;
    }
    if (!quantity || quantity <= 0) {
        alert("Enter a valid quantity.");
        return;
    }
    if (!price || price <= 0) {
        alert("Enter a valid price.");
        return;
    }
    if (!expiryDate) {
        alert("Please select an expiry date.");
        return;
    }

    const amount = quantity * price;
    totalAmount += amount;

    const row = document.createElement("tr");
    row.innerHTML = `
        <td><input type="date" class="form-control-small" value="${expiryDate}" disabled></td>
        <td data-id="${productSelect.value}">${productSelect.options[productSelect.selectedIndex].text}</td>
        <td>${quantity}</td>
        <td>${price.toFixed(2)}</td>
        <td>${amount.toFixed(2)}</td>
        <td><button class="action-btn delete-btn" title="Delete" onclick="deleteRow(this)">
            <img src="assets/images/delete_icon.png" alt="Delete">
        </button></td>
    `;
    document.getElementById("stockList").appendChild(row);
    document.getElementById("totalAmount").innerText = totalAmount.toFixed(2);

    // Reset inputs
    document.getElementById("quantity").value = "";
    document.getElementById("price").value = "";
    productSelect.selectedIndex = 0;
    document.getElementById("expiryDate").value = "";
}

// Delete row from stock list
function deleteRow(btn) {
    const row = btn.parentElement.parentElement;
    const amount = parseFloat(row.children[4].innerText);
    totalAmount -= amount;
    document.getElementById("totalAmount").innerText = totalAmount.toFixed(2);
    row.remove();
}

// Function to handle single stock deletion (DELETE)
function deleteStock(stockInId) {
    if (!confirm("Are you sure you want to delete this stock entry? This will REDUCE the current stock in inventory.")) {
        return;
    }

    const formData = new FormData();
    formData.append("stock_in_id", stockInId);
    
    fetch('actions/delete_stock.php', {
        method: 'POST',
        body: formData,
    })
    .then(res => res.json())
    .then(response => {
        if (response.success) {
            alert("Stock entry successfully deleted. Inventory stock has been reduced.");
            window.location.reload(); 
        } else {
            alert('Deletion failed: ' + (response.message || 'Unknown error.'));
        }
    })
    .catch(err => {
        console.error("Fetch Error:", err);
        alert('A network error occurred during deletion. Check console.');
    });
}

// Function to fetch data via AJAX and populate the modal
// New/Renamed function to load data and open the modal
function loadEditStockModal(stockInId) {
    const formData = new FormData();
    formData.append("stock_in_id", stockInId);
    
    // 💡 FIX: Ensure you're handling the response as JSON by calling .json()
    fetch('actions/fetch_stock.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json()) // <--- CRITICAL FIX: Convert response to JSON
    .then(data => {
        if (data.status === 'success') {
            const stock = data.stock;
            
            // NOTE: You must include the 'editStockModal' and all the 'edit...'
            // fields in your stockin.php file for this to work.
            
            // --- POPULATE FIELDS HERE (Requires an Edit Modal in stockin.php)---
            // You are missing the actual Edit Modal HTML in stockin.php. 
            // The JS code below is assuming you will add this modal.
            
            document.getElementById('editStockInId').value = stock.stock_in_id;
            document.getElementById('editMedicineId').value = stock.medicine_id;
            document.getElementById('editOriginalQuantity').value = stock.quantity;
            document.getElementById('editProductName').value = stock.medicine_name; // Display info
            document.getElementById('editSupplierName').value = stock.supplier_name; // Display info
            document.getElementById('editQuantity').value = stock.quantity;
            document.getElementById('editPrice').value = stock.price.toFixed(2);
            document.getElementById('editExpirationDate').value = stock.expiration_date;

            // --- 💡 CRITICAL: SHOW MODAL AFTER DATA IS POPULATED ---
            // Assuming you've added a custom modal overlay like your newStockModal
            document.getElementById('editStockModal').style.display = 'flex'; 
            
            // If you are using Bootstrap 5's modal structure:
            // const editModal = new bootstrap.Modal(document.getElementById('editStockModal'));
            // editModal.show();


        } else {
            alert('Error fetching stock data: ' + data.message);
            console.error("PHP Error:", data.message);
        }
    })
    .catch(err => {
        console.error("Fetch Error:", err);
        alert('A network or server error occurred while fetching stock data. Check console.');
    });
}


// Function to handle the actual update submission (You need to implement this one!)
function submitEditStock() {
    if (!confirm("Confirm update?")) {
        return;
    }
    
    const stockInId = document.getElementById('editStockInId').value;
    const medicineId = document.getElementById('editMedicineId').value;
    const originalQuantity = document.getElementById('editOriginalQuantity').value;
    const newQuantity = document.getElementById('editQuantity').value;
    const newPrice = document.getElementById('editPrice').value;
    const newExpiryDate = document.getElementById('editExpirationDate').value;

    const formData = new FormData();
    formData.append('stock_in_id', stockInId);
    formData.append('medicine_id', medicineId);
    formData.append('original_quantity', originalQuantity);
    formData.append('quantity', newQuantity);
    formData.append('price', newPrice);
    formData.append('expiration_date', newExpiryDate);

    fetch('actions/update_stock.php', {
        method: 'POST',
        body: formData,
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message);
            // Hide the modal (assuming you have a close function for edit modal)
            closeEditStockModal(); 
            location.reload(); 
        } else {
            alert('Update failed: ' + data.message);
        }
    })
    .catch(err => {
        console.error("Update Fetch Error:", err);
        alert('A network error occurred during the update.');
    });
}

// You will need this to close the edit modal after update/cancel
function closeEditStockModal() {
    document.getElementById('editStockModal').style.display = 'none';
}

// Submit stock to server
function saveStock() {
    const supplierId = parseInt(document.getElementById("supplierSelect").value);
    if (!supplierId) {
        alert("Please select a supplier.");
        return;
    }

    const rows = document.querySelectorAll("#stockList tr");
    if (rows.length === 0) {
        alert("Add at least one product.");
        return;
    }

    const items = Array.from(rows).map(row => ({
        medicine_id: parseInt(row.children[1].dataset.id),
        quantity: parseFloat(row.children[2].innerText),
        price: parseFloat(row.children[3].innerText),
        expiry_date: row.children[0].children[0].value
    }));

    fetch("actions/save_stockin.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ supplier_id: supplierId, items: items })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert("Stock added successfully!");
            closeNewStockModal();
            location.reload(); // refresh table
        } else {
            alert("Error: " + data.message);
            console.error(data.message);
        }
    })
    .catch(err => console.error(err));
}

$(document).ready(function() {
    // --- FOCUSED SORTING FUNCTION FOR STOCK-IN ---
    function sortStockInTable(sortBy, sortOrder) {
        const $tbody = $('#stockInTableBody');
        
        // 1. Get all rows, but filter out the "No records found" row
        const rows = $tbody.find('tr').filter(function() {
            // Only include rows that have actual data cells (prevents errors on empty table rows)
            return $(this).find('td').length > 1; 
        }).get();

        if (rows.length === 0) {
            console.warn("No data rows found to sort.");
            return;
        }

        // 2. Perform the sort
        rows.sort(function(a, b) {
            let cellIndex = -1;
            
            // Map the data-sort-by value to the correct Table Column Index
            switch (sortBy) {
                case 'stockin_date':  cellIndex = 1; break; 
                case 'expiry_date':   cellIndex = 2; break; 
                case 'product_info':  cellIndex = 3; break; 
                case 'quantity':      cellIndex = 4; break; 
                case 'price':         cellIndex = 5; break; 
                case 'supplier_name': cellIndex = 6; break; 
                default: return 0;
            }

            const valA = $(a).find('td').eq(cellIndex).text().trim();
            const valB = $(b).find('td').eq(cellIndex).text().trim();
            
            let comparison;

            // Alphabetical Logic (Product & Supplier)
            if (sortBy === 'product_info' || sortBy === 'supplier_name') {
                comparison = valA.localeCompare(valB);
            } 
            // Date Logic (Stock-In & Expiry)
            else if (sortBy === 'stockin_date' || sortBy === 'expiry_date') {
                // PHP format "January 10, 2026" works with new Date()
                comparison = new Date(valA) - new Date(valB);
            } 
            // Numeric Logic (Quantity & Price)
            else {
                const numA = parseFloat(valA.replace(/[₱,]/g, '')) || 0;
                const numB = parseFloat(valB.replace(/[₱,]/g, '')) || 0;
                comparison = numA - numB;
            }
            
            // Apply Ascending/Descending
            return sortOrder === 'asc' ? comparison : -comparison;
        });

        // 3. Re-attach rows to the DOM and refresh the '#' column
        let newIndex = 1;
        $.each(rows, function(index, row) {
            $tbody.append(row);
            $(row).find('td:first').text(newIndex++); 
        });
    }

    // --- CLEAN EVENT LISTENER ---
    // Using delegation $(document).on ensures it works even if the table is updated via AJAX
    $(document).on('click', '.sort-action', function(e) {
        e.preventDefault(); 
        
        const sortBy = $(this).data('sort-by');
        const sortOrder = $(this).data('sort-order');
        
        console.log("Sorting triggered:", sortBy, sortOrder);

        sortStockInTable(sortBy, sortOrder);
    });
});