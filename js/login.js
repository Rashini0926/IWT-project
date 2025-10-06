function validateLogin() {
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const rememberMe = document.getElementById('remember');

    const email = emailInput.value;
    const password = passwordInput.value;

    // Basic email validation (checks if the email contains "@" and ".")
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailRegex.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }

    // Remember me functionality
    if (rememberMe.checked) {
        console.log("Remember me checked. Email will be remembered.");
    } else {
        console.log("Remember me not checked.");
    }

    // For demonstration, alert the user that login was successful
    alert(`Login successful for: ${email}`);

    // Normally, here you would send the form data to the server using fetch or AJAX.
    return true;
}

// Event listener for login button
document.querySelector('.login-btn').addEventListener('click', function(event) {
    event.preventDefault(); // Prevent form submission for demonstration
    validateLogin();
});