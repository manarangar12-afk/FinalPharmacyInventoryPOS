// Search functionality
document.getElementById('searchProduct').addEventListener('keyup', function() {
    const val = this.value.toLowerCase();
    document.querySelectorAll('.sales-table tbody tr').forEach(row => {
        const text = row.cells[1].textContent.toLowerCase();
        row.style.display = text.includes(val) ? '' : 'none';
    });
});

function openMedicineModal(medicineId = null) {
    document.getElementById('medicineModal').style.display = 'flex';

    // Reset modal content
    document.getElementById('medicineId').value = '';
    document.getElementById('medicineName').value = '';
    document.getElementById('category').value = '';
    document.getElementById('type').value = '';
    document.getElementById('measurement').value = '';
    document.getElementById('price').value = '';

    // Check if it's a new or editing mode
    if (medicineId) {
        // Editing an existing medicine
        fetch(`actions/get_medicine.php?id=${medicineId}`)
            .then(res => res.json())
            .then(data => {
                // Populate the form with existing data for update
                document.getElementById('medicineId').value = data.medicine_id;
                document.getElementById('medicineName').value = data.medicine_name;
                document.getElementById('category').value = data.category_id;
                document.getElementById('type').value = data.type_id;
                document.getElementById('measurement').value = data.measurement;
                document.getElementById('price').value = data.price;

                document.getElementById('saveButton').style.display = 'none';
                document.getElementById('updateButton').style.display = 'inline-block';
            })
            .catch(err => console.error('Error fetching medicine:', err));
    } else {
        // Adding new medicine
        document.getElementById('saveButton').style.display = 'inline-block';
        document.getElementById('updateButton').style.display = 'none';

        // Fetch the next available medicine_id
        fetch('actions/get_next_medicine_id.php')
            .then(res => res.json())
            .then(data => {
                if (data.next_id) {
                    document.getElementById('medicineId').value = data.next_id; // Set the next medicine_id
                } else {
                    console.error('Error fetching next medicine ID.');
                }
            })
            .catch(err => console.error('Error:', err));
    }
}

function saveMedicine(event) {
    event.preventDefault();  // Prevent form submission

    const medicineName = document.getElementById('medicineName').value;
    const categoryId = document.getElementById('category').value;
    const typeId = document.getElementById('type').value;
    const measurement = document.getElementById('measurement').value;
    const price = document.getElementById('price').value;

    // Validate input fields
    if (!medicineName || !categoryId || !typeId || !measurement || !price) {
        alert('Please fill all fields.');
        return;
    }

    const data = {
        medicine_name: medicineName,
        category_id: categoryId,
        type_id: typeId,
        measurement: measurement,
        price: price
    };

    // Perform the save operation
    fetch('actions/save_medicine.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            closeMedicineModal();
            loadMedicines();  // Refresh the list of medicines
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Failed to save medicine.');
    });
}

function updateMedicine(event) {
    event.preventDefault();  // Prevent form submission

    const medicineId = document.getElementById('medicineId').value;
    const medicineName = document.getElementById('medicineName').value;
    const categoryId = document.getElementById('category').value;
    const typeId = document.getElementById('type').value;
    const measurement = document.getElementById('measurement').value;
    const price = document.getElementById('price').value;

    // Validate input fields
    if (!medicineName || !categoryId || !typeId || !measurement || !price) {
        alert('Please fill all fields.');
        return;
    }

    const data = {
        medicine_id: medicineId,  // Must include medicine_id for updating
        medicine_name: medicineName,
        category_id: categoryId,
        type_id: typeId,
        measurement: measurement,
        price: price
    };

    // Perform the update operation
    fetch('actions/update_medicine.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            closeMedicineModal();
            loadMedicines();  // Refresh the list of medicines
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Failed to update medicine.');
    });
}


// Load the list of medicines
// Function to load medicines and populate the table
function loadMedicines() {
    fetch("actions/load_medicine.php")
        .then(res => res.json())
        .then(medicines => {
            const tbody = document.querySelector('.sales-table tbody');
            tbody.innerHTML = "";  // Clear current rows

            if (medicines.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; font-style:italic;">No medicines found.</td></tr>`;
                return;
            }

            medicines.forEach((medicine, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td>
                        <div class="product-sku">MID: ${medicine.medicine_id}</div>
                        <div class="product-name">Name: ${medicine.medicine_name} ${medicine.measurement}</div>
                    </td>
                    <td>${medicine.category_name}</td>
                    <td>${medicine.type_name}</td>
                    <td>${medicine.price}</td>
                    <td>
                        <button class="action-btn edit-btn" title="Edit" onclick="openMedicineModal(${medicine.medicine_id})">
                            <img src="assets/images/edit_icon.png" alt="Edit">
                        </button>
                        <button class="action-btn delete-btn" title="Delete" onclick="deleteMedicine(${medicine.medicine_id})">
                            <img src="assets/images/delete_icon.png" alt="Delete">
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        })
        .catch(err => console.error("Error loading medicines:", err));
}


// Load medicines when the page is ready
document.addEventListener('DOMContentLoaded', function() {
    loadMedicines();
});


// Delete Medicine
function deleteMedicine(medicineId) {
    if (!confirm("Are you sure you want to delete this medicine?")) return;

    // Send GET request to delete the medicine
    fetch(`actions/delete_medicine.php?id=${medicineId}`, { method: "GET" })
        .then(res => res.text())  // Get the response as plain text
        .then(data => {
            if (data.trim() === "success") {
                alert("Medicine deleted successfully!");
                loadMedicines();  // Reload the medicine list
            } else {
                alert("Error: " + data);  // Show the error message if any
            }
        })
        .catch(err => console.error("Error deleting medicine:", err));
}


function closeMedicineModal() {
    document.getElementById('medicineModal').style.display = 'none'; // Hide modal
}

$(document).ready(function() {
    // Sorting Logic for Medicines
    $(document).on('click', '.sort-action', function(e) {
        e.preventDefault();

        const sortBy = $(this).data('sort-by');
        const sortOrder = $(this).data('sort-order');

        console.log("Sorting triggered:", sortBy, sortOrder);

        sortMedicineList(sortBy, sortOrder);
    });

    function sortMedicineList(sortBy, sortOrder) {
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
                case 'product_info':  cellIndex = 1; break;
                case 'category':      cellIndex = 2; break;
                case 'type':          cellIndex = 3; break;
                case 'price':         cellIndex = 4; break;
                default: return 0;
            }

            valA = $(a).find('td').eq(cellIndex).text().trim();
            valB = $(b).find('td').eq(cellIndex).text().trim();

            let comparison;

            if (sortBy === 'product_info' || sortBy === 'category' || sortBy === 'type') {
                // Alphabetical sorting for Product Name, Category, and Type
                comparison = valA.localeCompare(valB);
            } else if (sortBy === 'price') {
                // Numeric sorting for Price
                const numA = parseFloat(valA.replace(/[₱,]/g, '')) || 0;
                const numB = parseFloat(valB.replace(/[₱,]/g, '')) || 0;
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
