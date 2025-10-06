// JavaScript for Accept Terms Button
document.querySelector('.accept-btn').addEventListener('click', function() {
    // Check if the checkbox is checked
    var agreeCheckbox = document.getElementById('agree');
    
    if (agreeCheckbox.checked) {
        alert("Thank you for accepting the terms and conditions.");
        // Redirect to another page or perform any other action
        // window.location.href = "next_page.html";
    } else {
        alert("Please agree to the terms and conditions before proceeding.");
    }
});
