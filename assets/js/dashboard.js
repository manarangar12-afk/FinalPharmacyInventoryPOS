// assets/js/dashboard.js

$(document).ready(function() {
    
    // --- Configuration ---
    // The table body ID for the "Sales Today" table is confirmed from dashboard.php
    const tableBodyId = 'salesTodayBody'; 
    
    // --- 1. SEARCH FUNCTION ---
    const searchInput = document.getElementById('searchProduct'); 

    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll(`#${tableBodyId} tr`);

            rows.forEach(row => {
                // Search the Product Name column (Index 0)
                const productName = row.cells[0]?.textContent.toLowerCase() || "";
                
                // If the row has the "No sales for today" message, skip it
                if (row.cells.length <= 1) return;
                
                // Show row if product name contains the search term, otherwise hide it
                row.style.display = productName.includes(searchValue) ? "" : "none";
            });
        });

        let isAscending = true;

        // Listen for click on the sort button
        $(document).on('click', '#sortDropdownMenuButton', function() {
            // Toggle sorting order
            isAscending = !isAscending;
    
            // Sort the table by product name in the desired order
            sortTableByProductName(isAscending ? 'asc' : 'desc');
        });
    }


    // --- 2. SORT FUNCTION (Event Delegation) ---
    
    // Listen for clicks on the dropdown items with the class 'sort-action'
    $(document).on('click', '.sort-action', function(e) {
        e.preventDefault(); // Prevent page reload
        
        const sortBy = $(this).data('sort-by');    // e.g., 'product_name'
        const sortOrder = $(this).data('sort-order'); // e.g., 'asc'
        
        // Call the main sorting function using the table ID
        sortDashboardTable(sortBy, sortOrder, tableBodyId);
    });

}); // End of document.ready

/**
 * Main function to sort the dashboard table rows.
 */
function sortDashboardTable(sortBy, sortOrder, tbodyId) {
    const $tbody = $(`#${tbodyId}`);
    
    // Get all non-header rows that are currently visible (not filtered by search)
    const rows = $tbody.find('tr').filter(function() {
        // Exclude the "No sales for today" row and any other non-data rows
        return $(this).find('td').length > 1; 
    }).get();

    if (rows.length === 0) return; // Nothing to sort

    rows.sort(function(a, b) {
        let valA, valB;
        let cellIndex = -1;
        
        // --- 1. Map the HTML data attribute to the correct column index ---
        switch (sortBy) {
            case 'product_name':
                cellIndex = 0; // Product Name (Column 1)
                break;
            case 'quantity':
                cellIndex = 1; // Quantity (Column 2)
                break;
            case 'unit_cost':
                cellIndex = 2; // Price (Unit Cost) (Column 3)
                break;
            default:
                return 0;
        }

        // --- 2. Data Extraction ---
        valA = (a.cells[cellIndex]?.textContent || "").trim();
        valB = (b.cells[cellIndex]?.textContent || "").trim();

        // --- 3. Data Type Conversion and Comparison ---
        if (sortBy === 'product_name') {
            // String comparison (A-Z)
            const comparison = valA.localeCompare(valB);
            return sortOrder === 'asc' ? comparison : -comparison;
        } else {
            // Numeric comparison (Quantity or Price/Unit Cost)
            // Clean string by removing currency symbols (₱) and commas
            const numA = parseFloat(valA.replace(/[^\d.-]/g, '')) || 0;
            const numB = parseFloat(valB.replace(/[^\d.-]/g, '')) || 0;
            
            return sortOrder === 'asc' ? numA - numB : numB - numA;
        }
    });

    // Re-append the sorted rows to the tbody
    // This is how jQuery forces the browser to re-render the rows in the new order.
    $.each(rows, function(index, row) {
        $tbody.append(row);
    });
}