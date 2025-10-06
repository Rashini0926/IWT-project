function submitReport() {
    const fullName = document.getElementById('fullName').value;
    const email = document.getElementById('email').value;
    const contactNumber = document.getElementById('contactNumber').value;
    const errorType = document.getElementById('errorType').value;
    const description = document.getElementById('description').value;
    const attachment = document.getElementById('attachment').value;

    if (fullName && email && contactNumber && errorType && description) {
        alert(`Thank you, ${fullName}. Your report has been submitted.\nError Type: ${errorType}\nDescription: ${description}`);
    } else {
        alert('Please fill in all the required fields.');
    }
}
