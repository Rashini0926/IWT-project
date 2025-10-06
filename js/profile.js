// Add event listener for the Save button in the reset form
document.getElementById('saveBtn').addEventListener('click', function() {
    // Get input values
    const currentUsername = document.getElementById('currentUsername').value;
    const currentPassword = document.getElementById('currentPassword').value;
    const newUsername = document.getElementById('newUsername').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    // Basic validation: Check if all fields are filled
    if (!currentUsername || !currentPassword || !newUsername || !newPassword || !confirmPassword) {
        alert('Please fill out all fields.');
        return;
    }

    // Check if new password matches the confirmed password
    if (newPassword !== confirmPassword) {
        alert('New password and confirmed password do not match.');
        return;
    }

    // Simulate a successful update (you can add actual backend integration here)
    alert('Username and password successfully updated!');
    // Reset form fields after successful update
    document.getElementById('resetForm').reset();
});

// Event listener for submitting reservation orders
const submitButtons = document.querySelectorAll('.order button');

submitButtons.forEach(button => {
    button.addEventListener('click', function() {
        // Get customer instruction and input total related to this order
        const orderSection = this.closest('.order');
        const customerInstruction = orderSection.querySelector('input[type="text"]').value;
        const inputTotal = orderSection.querySelector('input[type="text"]:nth-of-type(2)').value;

        // Validation for order input fields
        if (!inputTotal) {
            alert('Please input the total amount for the reservation.');
            return;
        }

        // Simulate a successful reservation submission
        alert('Reservation submitted to admin with special instructions: ' + customerInstruction + ', and total: ' + inputTotal);

        // Reset input fields after submission
        orderSection.querySelector('input[type="text"]').value = '';
        orderSection.querySelector('input[type="text"]:nth-of-type(2)').value = '';
    });
});
