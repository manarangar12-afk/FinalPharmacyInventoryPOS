// sales.js (Global Variable)
var allMedicinesData = []; 
// Call it once when the page loads
document.addEventListener('DOMContentLoaded', loadSales);


const productsList = document.getElementById('productsList');
let totalAmount = 0;

function openNewSaleModal() { document.getElementById('newSaleModal').style.display = 'flex'; }
function closeNewSaleModal() { 
    document.getElementById('newSaleModal').style.display = 'none'; 
    resetSaleForm();
}
function openPaymentModal() { 
    if(productsList.children.length === 0) { alert("Add at least one product."); return; }
    document.getElementById('paymentModal').style.display = 'flex';
}
function closePaymentModal() { document.getElementById('paymentModal').style.display = 'none'; }

function closeEditSaleModal() { 
    document.getElementById('editSaleModal').style.display = 'none'; 
}

function addToList() {
    const select = document.getElementById('productSelect');
    const productId = select.value;
    const productName = select.options[select.selectedIndex].text;
    const price = parseFloat(select.options[select.selectedIndex].dataset.price) || 0;
    const stock = parseInt(select.options[select.selectedIndex].dataset.stock) || 0;
    const quantity = parseInt(document.getElementById('quantity').value) || 1;

    if(!productId) return alert("Select product.");
    if(quantity <= 0) return alert("Quantity must be > 0");
    if(quantity > stock) return alert(`Insufficient stock! Only ${stock} available.`);

    const amount = price * quantity;

    const row = document.createElement('tr');
    row.dataset.medicineId = productId;
    row.dataset.availableStock = stock;
    row.innerHTML = `
        <td>${productName}</td>
        <td>${quantity}</td>
        <td>₱ ${price.toFixed(2)}</td>
        <td>₱ ${amount.toFixed(2)}</td>
        <td>
            <button class="action-btn delete-btn"  onclick="removeRow(this)">
                <img src="assets/images/delete_icon.png" alt="Delete">
            </button>
        </td>
    `;
    productsList.appendChild(row);

    totalAmount += amount;
    updateTotals();

    select.selectedIndex = 0;
    document.getElementById('quantity').value = 1;
}

function removeRow(btn) {
    const row = btn.closest('tr');
    const amount = parseFloat(row.cells[3].textContent.replace('₱','').trim()) || 0;
    totalAmount -= amount;
    row.remove();
    updateTotals();
}

function updateTotals() {
    document.getElementById('totalAmount').textContent = totalAmount.toFixed(2);
    document.getElementById('paymentTotal').value = totalAmount.toFixed(2);
}

document.getElementById('amountTendered')?.addEventListener('input', function() {
    const tendered = parseFloat(this.value) || 0;
    const change = tendered - totalAmount;
    document.getElementById('change').value = change >= 0 ? change.toFixed(2) : 0;
});

function saveSale() {
    const tendered = parseFloat(document.getElementById('amountTendered').value) || 0;
    if(tendered < totalAmount) { alert("Amount tendered is less than total."); return; }

    const rows = document.querySelectorAll('#productsList tr');
    if(rows.length === 0) { alert("No products added."); return; }

    const products = [];
    for(let row of rows) {
        const medicine_id = row.dataset.medicineId;
        const availableStock = parseInt(row.dataset.availableStock);
        const quantity = parseInt(row.cells[1].textContent);

        if(quantity > availableStock) { 
            alert(`Cannot sell ${quantity}. Only ${availableStock} available.`); 
            return; 
        }

        const amount = parseFloat(row.cells[3].textContent.replace('₱','').trim());
        products.push({medicine_id, quantity, amount});
    }

    fetch('actions/save_sale.php', {
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({products, tendered, totalAmount})
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            alert("Sale completed!");
            closePaymentModal();
            closeNewSaleModal();
            loadSales();
        } else {
            alert(data.message || "Something went wrong.");
        }
    })
    .catch(err => { console.error(err); alert("Something went wrong."); });
}

function openEditSaleModal(saleId) { 
    // Fetch data before opening
    fetchSaleData(saleId);
    document.getElementById('editSaleModal').style.display = 'flex'; 
}

// Fetch Sale Data function
function fetchSaleData(saleId) {
    const formData = new FormData();
    formData.append("sale_id", saleId);

    fetch('actions/fetch_sales.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            const sale = data.sale;
            
            // Calculate price per unit (since it might not be stored directly)
            currentEditPrice = sale.total_amount / sale.quantity_sold;

            // Populate the modal fields
            document.getElementById('editSaleId').value = sale.sale_id;
            document.getElementById('editMedicineId').value = sale.medicine_id;
            document.getElementById('editOriginalQuantity').value = sale.quantity_sold; // Keep original qty for rollback math
            document.getElementById('editProductName').value = sale.medicine_name;
            document.getElementById('editPricePerUnit').value = currentEditPrice.toFixed(2);
            document.getElementById('editQuantity').value = sale.quantity_sold;
            document.getElementById('editTotalAmount').value = sale.total_amount.toFixed(2);
        } else {
            alert('Error fetching sale data: ' + data.message);
        }
    })
    .catch(err => console.error("Fetch Error:", err));
}

function resetSaleForm() {
    productsList.innerHTML = '';
    totalAmount = 0;
    updateTotals();
    document.getElementById('amountTendered').value = '';
    document.getElementById('change').value = '0';
}


window.onclick = function(event) {
    if(event.target.classList.contains('modal-overlay')) {
        event.target.style.display = 'none';
    }
}

// Search
document.getElementById('searchProduct').addEventListener('keyup', function() {
    const val = this.value.toLowerCase();
    document.querySelectorAll('.sales-table tbody tr').forEach(row => {
        const name = row.cells[2].textContent.toLowerCase();
        row.style.display = name.includes(val) ? '' : 'none';
    });
});

function updateSaleRecord() {
    const saleId = document.getElementById('editSaleId').value;
    const medicineId = document.getElementById('editMedicineId').value;
    const originalQty = parseInt(document.getElementById('editOriginalQuantity').value);
    const newQty = parseInt(document.getElementById('editQuantity').value);
    const totalAmount = parseFloat(document.getElementById('editTotalAmount').value);

    if (newQty <= 0) {
        return alert("Quantity must be greater than zero.");
    }
    
    // Calculate new total amount here
    const pricePerUnit = parseFloat(document.getElementById('editPricePerUnit').value);
    const newTotalAmount = newQty * pricePerUnit;
    // Calculate the difference in quantity (positive if increased, negative if decreased)
    const qtyChange = newQty - originalQty;

    const formData = new FormData();
    formData.append("sale_id", saleId);
    formData.append("medicine_id", medicineId);
    formData.append("new_quantity", newQty);
    formData.append("total_amount", newTotalAmount.toFixed(2));
    formData.append("quantity_change", qtyChange); // Critical for inventory update

    fetch('actions/update_sales.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(response => {
        if (response.status === 'success') {
            alert("Sale record updated successfully!");
            closeEditSaleModal();
            window.location.reload(); 
        } else {
            alert('Update failed: ' + response.message);
        }
    })
    .catch(err => console.error("Update Fetch Error:", err));
}

function loadSales() {
    fetch('actions/load_sales.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector('.sales-table tbody');
            tbody.innerHTML = ''; // Clear existing rows

            if (!data || data.length === 0) {
                tbody.innerHTML = `<tr>
                    <td colspan="6" class="text-center">No sales found.</td>
                </tr>`;
                return;
            }

            data.forEach((sale, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>
                        ${new Date(sale.sale_date).toLocaleDateString('en-US', { 
                            year: 'numeric', 
                            month: 'long', 
                            day: 'numeric' 
                        })}
                    </td>
                    <td>${sale.medicine_name || 'Unknown'}</td>
                    <td>${sale.quantity_sold}</td>
                    <td>₱ ${parseFloat(sale.total_amount).toFixed(2)}</td>
                    <td>
                        Username: ${sale.username || 'Unknown'}<br>
                        Role: ${sale.role || 'Unknown'}
                    </td>
                    <td>
                        <button class="action-btn edit-btn" title="Edit" onclick="openEditSaleModal(${sale.sale_id})">
                            <img src="assets/images/edit_icon.png" alt="Edit">
                        </button>
                        <button class="action-btn delete-btn" title="Delete" onclick="deleteSale(${sale.sale_id})">
                            <img src="assets/images/delete_icon.png" alt="Delete">
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(err => {
            console.error('Failed to load sales:', err);
            const tbody = document.querySelector('.sales-table tbody');
            tbody.innerHTML = `<tr>
                <td colspan="6" class="text-center text-danger">Failed to load sales.</td>
            </tr>`;
        });
}

function deleteSale(saleId) {
    if (!confirm("Are you sure you want to rollback this sale? This will ADD the stock back to inventory.")) {
        return;
    }

     const formData = new FormData();
    formData.append("sale_id", saleId);

    fetch('actions/delete_sales.php', {
        method: 'POST',
        body: formData,
    })
    .then(res => res.json())
    .then(response => {
        if (response.status === "success") {
            alert("Sale successfully rolled back. Inventory stock has been restored.");
            window.location.reload(); 
        } else {
            alert('Rollback failed: ' + (response.message || 'Unknown error.'));
        }
    })
    .catch(err => {
        console.error("Fetch Error:", err);
        alert('A network error occurred during rollback. Check console.');
    });
}

// sales.js (ADD THIS NEW FUNCTION)
function calculateEditTotal() {
    const quantity = parseInt(document.getElementById('editQuantity').value) || 0;
    const price = parseFloat(document.getElementById('editPricePerUnit').value) || 0;
    const newTotal = quantity * price;
    
    // Update the display field
    document.getElementById('editTotalAmount').value = newTotal.toFixed(2);
}

$(document).ready(function() {
    // --- CLIENT-SIDE SORTING FOR SALES ---
    function sortSalesTable(sortBy, sortOrder) {
        const $tbody = $('#salesTableBody');
        
        // Get all rows, filtering out the "No sales found" row
        const rows = $tbody.find('tr').filter(function() {
            return $(this).find('td').length > 1; 
        }).get();

        if (rows.length === 0) {
            console.warn("No sales rows found to sort.");
            return;
        }

        rows.sort(function(a, b) {
            let cellIndex = -1;
            
            // Map the "sortBy" key to the correct Table Column Index
            switch (sortBy) {
                case 'sale_date':     cellIndex = 1; break; 
                case 'medicine_name': cellIndex = 2; break; 
                case 'quantity_sold': cellIndex = 3; break; 
                case 'total_amount':  cellIndex = 4; break; 
                default: return 0;
            }

            const valA = $(a).find('td').eq(cellIndex).text().trim();
            const valB = $(b).find('td').eq(cellIndex).text().trim();
            let comparison;

            if (sortBy === 'medicine_name') {
                comparison = valA.localeCompare(valB);
            } else if (sortBy === 'sale_date') {
                // Parses "January 10, 2026" into a sortable number
                comparison = new Date(valA) - new Date(valB);
            } else {
                // Numeric comparison: remove currency symbols and commas
                const numA = parseFloat(valA.replace(/[₱,]/g, '')) || 0;
                const numB = parseFloat(valB.replace(/[₱,]/g, '')) || 0;
                comparison = numA - numB;
            }
            
            return sortOrder === 'asc' ? comparison : -comparison;
        });

        // Re-attach rows and fix the '#' numbering
        let newIndex = 1;
        $.each(rows, function(index, row) {
            $tbody.append(row);
            $(row).find('td:first').text(newIndex++); 
        });
    }

    // --- SINGLE EVENT LISTENER ---
    // This handles the click for the dropdown items
    $(document).on('click', '.sort-action', function(e) {
        e.preventDefault(); 
        
        const sortBy = $(this).data('sort-by');
        const sortOrder = $(this).data('sort-order');
        
        console.log("Sort Sales triggered:", sortBy, sortOrder);

        // Execute the sort
        sortSalesTable(sortBy, sortOrder);
    });
});