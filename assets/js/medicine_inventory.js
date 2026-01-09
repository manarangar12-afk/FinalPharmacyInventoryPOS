document.addEventListener("DOMContentLoaded", () => {
    const medicineSearchInput = document.getElementById('medicineSearchInput');
    const inventoryTableRows = document.querySelectorAll('.inventory-table tbody tr');

    if (medicineSearchInput) {
        medicineSearchInput.addEventListener('keyup', function () {
            const query = medicineSearchInput.value.toLowerCase();

            inventoryTableRows.forEach(row => {
                const medName = row.cells[1].textContent.toLowerCase();
                row.style.display = medName.includes(query) ? "" : "none";
            });
        });
    }
});

$(document).ready(function() {
    
    // --- YOUR EXISTING SEARCH FUNCTION ADAPTED FOR JQUERY ---
    const $medicineSearchInput = $('#medicineSearchInput');
    
    $medicineSearchInput.on('keyup', function () {
        const query = $medicineSearchInput.val().toLowerCase();
        
        // Target all rows in the table body
        $('#inventoryTableBody tr').each(function() {
            // Check the Medicine Name cell (index 1)
            const medName = $(this).find('td').eq(1).text().toLowerCase();
            
            if (medName.includes(query)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
    // --- END SEARCH FUNCTION ---
    
    
    // --- START: CLIENT-SIDE SORTING FUNCTION ---
    function sortInventoryTable(sortBy, sortOrder) {
        const $tbody = $('#inventoryTableBody'); // Make sure your <tbody> has this ID
        
        // Get all visible data rows
        const rows = $tbody.find('tr:visible').filter(function() {
            // Exclude the "No sales/medicines" row and any other non-data rows
            return $(this).find('td').length > 1; 
        }).get();

        if (rows.length === 0) {
        console.warn("No rows found to sort.");
        return;
    }

        rows.sort(function(a, b) {
            let cellIndex = -1;
            
            switch (sortBy) {
                case 'medicine_name':
                    cellIndex = 1; 
                    break;
                case 'stock_in_total':
                    cellIndex = 2; // Stock In
                    break;
                case 'sold_total':
                    cellIndex = 3; // Quantity Sold
                    break;
                case 'expired_total':
                    cellIndex = 4; // Expired
                    break;
                default:
                    return 0;
            }

            // --- 2. Data Extraction ---
            // Use plain text content for comparison
            const valA = ($(a).find('td').eq(cellIndex).text() || "").trim();
            const valB = ($(b).find('td').eq(cellIndex).text() || "").trim();
            let comparison ;

            // --- 3. Data Type Conversion and Comparison ---
            if (sortBy === 'medicine_name') {
            comparison = valA.localeCompare(valB);
        } else {
            // Numeric comparison for all quantity fields
            const numA = parseFloat(valA) || 0;
            const numB = parseFloat(valB) || 0;
            comparison = numA - numB;
        }
        
        return sortOrder === 'asc' ? comparison : -comparison;
    });

        // 4. Re-attach the sorted rows to the table body
        let newIndex = 1;
        $.each(rows, function(index, row) {
            $tbody.append(row);
            // Update the '#' column (index 0)
            $(row).find('td:first').text(newIndex++); 
        });
    }
    // --- END SORTING FUNCTION ---


    // --- EVENT LISTENER ---
    // Listen for clicks on the sort dropdown items
    $('.sort-action').on('click', function(e) {
        e.preventDefault(); 
        
        const sortBy = $(this).data('sort-by');
        const sortOrder = $(this).data('sort-order');
        
        console.log("Sort clicked:", sortBy, sortOrder);
        // Add visual feedback (Optional)
        $('#sortDropdown .sort-action').removeClass('active');
        $(this).addClass('active');

        // Execute the client-side sort
        sortInventoryTable(sortBy, sortOrder);
    });

    // NOTE: Initial load is no longer needed since PHP loads the table by default.
    // However, the first column needs re-numbering if not done by PHP loop.
});