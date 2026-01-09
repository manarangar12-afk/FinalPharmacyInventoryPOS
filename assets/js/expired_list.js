// Simple search functionality
document.getElementById('searchProduct').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const tableRows = document.querySelectorAll('.sales-table tbody tr');
    
    tableRows.forEach(row => {
        const productInfo = row.cells[3].textContent.toLowerCase();
        if (productInfo.includes(searchValue)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

$(document).ready(function() {
    // Sorting Logic for Expired Medicines
    $(document).on('click', '.sort-action', function(e) {
        e.preventDefault();

        const sortBy = $(this).data('sort-by');
        const sortOrder = $(this).data('sort-order');

        console.log("Sorting triggered:", sortBy, sortOrder);

        sortExpiredList(sortBy, sortOrder);
    });

    function sortExpiredList(sortBy, sortOrder) {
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
                case 'product_info':     cellIndex = 3; break;
                case 'date_received':    cellIndex = 1; break;
                case 'expiration_date':  cellIndex = 2; break;
                case 'quantity':         cellIndex = 4; break;
                default: return 0;
            }

            valA = $(a).find('td').eq(cellIndex).text().trim();
            valB = $(b).find('td').eq(cellIndex).text().trim();

            let comparison;

            if (sortBy === 'product_info') {
                // Alphabetical sorting for Product Information
                comparison = valA.localeCompare(valB);
            } else if (sortBy === 'date_received' || sortBy === 'expiration_date') {
                // Date sorting for Date Received and Expired Date
                const dateA = new Date(valA);
                const dateB = new Date(valB);
                comparison = dateA - dateB;
            } else if (sortBy === 'quantity') {
                // Numeric sorting for Quantity
                const numA = parseInt(valA) || 0;
                const numB = parseInt(valB) || 0;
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
