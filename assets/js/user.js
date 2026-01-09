// ----------------------------
// Search Functionality
// ----------------------------
document.getElementById('searchUser').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const tableRows = document.querySelectorAll('.sales-table tbody tr');

    tableRows.forEach(row => {
        const accountName = row.cells[1].textContent.toLowerCase();
        const username = row.cells[3].textContent.toLowerCase();
        row.style.display = (accountName.includes(searchValue) || username.includes(searchValue)) ? '' : 'none';
    });
});

// ----------------------------
// Modal Functions
// ----------------------------
function openUserModal() { 
    document.getElementById('userModal').style.display = 'flex'; 
}
function closeUserModal() { 
    document.getElementById('userModal').style.display = 'none'; 
}
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.style.display = 'none';
    }
}

// user.js - updated saveUser function
function saveUser() {
    const userId = document.getElementById("userId").value; // Get the hidden ID
    const name = document.getElementById("name").value.trim();
    const username = document.getElementById("username").value.trim();
    const role = document.getElementById("role").value;
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    // VALIDATION LOGIC
    // Only require password if we are creating a NEW user (userId is empty)
    if (!name || !username || !role || (!userId && !password)) {
        alert("Please fill in all required fields.");
        return;
    }

    if (password && password.length < 6) {
        alert("Password must be at least 6 characters long!");
        return;
    }    

    if (password && password !== confirmPassword) {
        alert("Passwords do not match!");
        return;
    }

    const formData = new FormData();
    formData.append("name", name);
    formData.append("username", username);
    formData.append("role", role);
    
    // Only append password if the user actually typed one
    if (password) {
        formData.append("password", password);
    }

    let url = "actions/save_user.php";
    if (userId) {
        formData.append("user_id", userId); // This matches our PHP fix
        url = "actions/update_user.php";
    }

    fetch(url, { method: "POST", body: formData })
    .then(res => res.text())
    .then(data => {
        if (data.trim() === "success") {
            alert("User saved successfully!");
            closeUserModal();
            clearForm();
            loadUsers();
        } else {
            alert("Error: " + data);
        }
    })
    .catch(err => console.error(err));
}

function loadUsers() {
    fetch("actions/load_users.php")
    .then(res => res.json())
    .then(users => {
        const tbody = document.querySelector('.sales-table tbody');
        tbody.innerHTML = "";

        if (users.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; font-style:italic;">No users found.</td></tr>`;
            return;
        }

        users.forEach((user, index) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${index + 1}</td>
                <td>${user.account_name}</td>
                <td>${user.role}</td>
                <td>${user.username}</td>
                <td>
                    <button class="action-btn edit-btn" title="Edit" onclick="editUser(${user.user_id})">
                        <img src="assets/images/edit_icon.png" alt="Edit">
                    </button>
                    <button class="action-btn delete-btn" title="Delete" onclick="deleteUser(${user.user_id})">
                        <img src="assets/images/delete_icon.png" alt="Delete">
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    })
    .catch(err => console.error(err));
}

document.addEventListener("DOMContentLoaded", () => {
    loadUsers();
});

function deleteUser(userId) {
    if (!confirm("Are you sure you want to delete this user?")) return;

    fetch(`actions/delete_user.php?id=${userId}`, { method: "GET" })
    .then(res => res.text())
    .then(data => {
        if (data.trim() === "success") {
            alert("User deleted successfully!");
            loadUsers();
        } else {
            alert("Error: " + data);
        }
    })
    .catch(err => console.error(err));
}

function editUser(userId) {
    fetch(`actions/get_user.php?id=${userId}`)
    .then(res => res.json())
    .then(user => {
        // Populate the form with the user data
        document.getElementById("userId").value = user.user_id;
        document.getElementById("name").value = user.account_name;
        document.getElementById("username").value = user.username;
        document.getElementById("role").value = user.role;
        document.getElementById("password").value = '';  // Clear password field for edit
        document.getElementById("confirmPassword").value = '';  // Clear confirm password for edit

        // Open the modal
        openUserModal();
    })
    .catch(err => console.error("Error fetching user data:", err));
}

function clearForm() {
    document.getElementById("name").value = "";
    document.getElementById("username").value = "";
    document.getElementById("role").value = "";
    document.getElementById("password").value = "";
    document.getElementById("confirmPassword").value = "";
    document.getElementById("userId").value = ""; // Reset hidden user ID field
}

$(document).ready(function() {
    // Sorting Logic for User List
    $(document).on('click', '.sort-action', function(e) {
        e.preventDefault();

        const sortBy = $(this).data('sort-by');
        const sortOrder = $(this).data('sort-order');

        console.log("Sorting triggered:", sortBy, sortOrder);

        sortUserList(sortBy, sortOrder);
    });

    function sortUserList(sortBy, sortOrder) {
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
                case 'account_name': cellIndex = 1; break;
                case 'role':         cellIndex = 2; break;
                case 'username':     cellIndex = 3; break;
                default: return 0;
            }

            valA = $(a).find('td').eq(cellIndex).text().trim();
            valB = $(b).find('td').eq(cellIndex).text().trim();

            let comparison;

            // Alphabetical sorting for Account Name, Role, and Username
            comparison = valA.localeCompare(valB);

            return sortOrder === 'asc' ? comparison : -comparison;
        });

        // Re-append rows to the table body to reflect the new sorted order
        $.each(rows, function(index, row) {
            $tbody.append(row);
        });
    }
});
