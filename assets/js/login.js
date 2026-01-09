document.getElementById('loginForm').addEventListener('submit', function(e) {
    const username = document.querySelector('input[name="username"]').value;
    const password = document.querySelector('input[name="password"]').value;

    // Simple frontend validation (optional)
    if (!username || !password) {
        e.preventDefault();
        alert("Please enter both username and password.");
    }
});
