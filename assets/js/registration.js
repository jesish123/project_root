/**
 * Registration form JavaScript
 * Handles live username availability check
 */

document.addEventListener('DOMContentLoaded', function () {
    const usernameInput = document.getElementById('username');
    const usernameCheck = document.getElementById('usernameCheck');

    if (usernameInput && usernameCheck) {
        let timeout = null;

        usernameInput.addEventListener('input', function () {
            clearTimeout(timeout);
            const username = this.value.trim();

            if (username.length < 3) {
                usernameCheck.textContent = '';
                usernameCheck.className = 'username-check';
                return;
            }

            usernameCheck.textContent = 'Checking...';
            usernameCheck.className = 'username-check checking';

            timeout = setTimeout(() => {
                checkUsernameAvailability(username);
            }, 500);
        });
    }

    // Password confirmation validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
        });
    }
});

function checkUsernameAvailability(username) {
    const usernameCheck = document.getElementById('usernameCheck');

    fetch(`api/check_username.php?username=${encodeURIComponent(username)}`)
        .then(response => response.json())
        .then(data => {
            if (data.available) {
                usernameCheck.textContent = '✓ Available';
                usernameCheck.className = 'username-check available';
            } else {
                usernameCheck.textContent = '✗ ' + data.message;
                usernameCheck.className = 'username-check unavailable';
            }
        })
        .catch(error => {
            usernameCheck.textContent = '';
            usernameCheck.className = 'username-check';
        });
}
