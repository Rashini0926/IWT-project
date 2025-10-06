
<?php
   include_once 'configer.php';

   // Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from POST request
    $id = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $status = $_POST['status'];
    $role = $_POST['role'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    
    // SQL query to update the profile
    $sql = "UPDATE profile SET 
            username = '$username',
            password = '$password',
            age = '$age',
            gender = '$gender',
            status = '$status',
            role = '$role',
            email = '$email',
            contact = '$contact'
            WHERE id = '$id'";

    // Check if the query was successful
    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully!";
        // Redirect or load the profile page
        header("Location: profile.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }}

    // Close the connection
    $conn->close();
?>