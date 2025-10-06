document.addEventListener("DOMContentLoaded", function () {
    // Form submit handler
    const submitButton = document.querySelector('button[type="submit"]');
    const resetButton = document.querySelector('button[type="reset"]');
    
    submitButton.addEventListener('click', function (event) {
        event.preventDefault(); // Prevent form from submitting the default way
        
        // Get form values
        const fullName = document.getElementById('full-name').value;
        const email = document.getElementById('email').value;
        const date = document.getElementById('date').value;
        const contact = document.getElementById('contact').value;
        const location = document.getElementById('location').value;
        const time = document.getElementById('time').value;
        const adults = document.getElementById('adults').value;
        const children = document.getElementById('children').value;
        const paymentMethod = document.querySelector('input[name="payment"]:checked');
        
        // Basic validation
        if (!fullName || !email || !date || !contact || location === "Select Location" || !paymentMethod) {
            alert("Please fill out all required fields.");
            return;
        }

        // Display success message
        alert(`Reservation Submitted!\n
        Name: ${fullName}
        Email: ${email}
        Date: ${date}
        Contact: ${contact}
        Location: ${location}
        Time: ${time}
        Adults: ${adults}
        Children: ${children}
        Payment: ${paymentMethod.value}`);

        // Optionally, submit the form data
        // form.submit(); Uncomment this to actually submit the form
    });

    // Reset button listener (optional)
    resetButton.addEventListener('click', function () {
        // Clear all input fields
        alert("Form reset!");
    });
});