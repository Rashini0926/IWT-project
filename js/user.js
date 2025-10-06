document.addEventListener("DOMContentLoaded", function () {

    // Function to toggle password visibility
    function togglePasswordVisibility(passwordId) {
        const passwordInput = document.getElementById(passwordId);
        const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
        passwordInput.setAttribute("type", type);
    }

    // Adding click event listeners for password toggle icons
    const oldPasswordToggle = document.querySelector(".password-group:nth-child(6) .toggle-password");
    const newPasswordToggle = document.querySelector(".password-group:nth-child(7) .toggle-password");

    oldPasswordToggle.addEventListener("click", function () {
        togglePasswordVisibility("old-password");
    });

    newPasswordToggle.addEventListener("click", function () {
        togglePasswordVisibility("new-password");
    });

    // Form validation function
    function validateForm() {
        const firstName = document.getElementById("first-name").value.trim();
        const lastName = document.getElementById("last-name").value.trim();
        const username = document.getElementById("username").value.trim();
        const email = document.getElementById("email").value.trim();
        const contact = document.getElementById("contact").value.trim();
        const oldPassword = document.getElementById("old-password").value.trim();
        const newPassword = document.getElementById("new-password").value.trim();

        if (firstName === "" || lastName === "" || username === "" || email === "" || contact === "" || oldPassword === "" || newPassword === "") {
            alert("All fields must be filled out.");
            return false;
        }

        if (!validateEmail(email)) {
            alert("Please enter a valid email address.");
            return false;
        }

        if (!validateContact(contact)) {
            alert("Please enter a valid contact number.");
            return false;
        }

        if (newPassword.length < 6) {
            alert("New password must be at least 6 characters long.");
            return false;
        }

        return true;
    }

    // Email validation function using a regular expression
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(String(email).toLowerCase());
    }

    // Contact number validation (basic example assuming contact is 10 digits)
    function validateContact(contact) {
        return /^[0-9]{10}$/.test(contact);
    }

    // Logout confirmation
    const logoutButton = document.querySelector(".log-out button");
    logoutButton.addEventListener("click", function () {
        if (confirm("Are you sure you want to log out?")) {
            alert("You have been logged out.");
            // Here you could redirect the user to a logout page or handle session logic.
        }
    });

    // Prevent form submission if validation fails
    const form = document.querySelector("form");
    form.addEventListener("submit", function (event) {
        if (!validateForm()) {
            event.preventDefault();  // Prevent form submission if validation fails
        }
    });
});