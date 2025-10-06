<?php
include 'configer.php'; // Include database connection

// Check if 'id' is set in the query string
if (isset($_GET['id'])) {
    $id = $_GET['id']; // Get the ID from the URL

    // Sanitize the ID to prevent SQL Injection
    $id = mysqli_real_escape_string($conn, $id);

    // SQL query to delete the record
    $sql = "DELETE FROM user_form WHERE id = '$id'";

    // Execute the query
    if (mysqli_query($conn, $sql)) {
        header("Location: signForm.php"); // Redirect to the success page
        exit; // Always exit after header redirection
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request. No ID specified.";
}

// Close the database connection
mysqli_close($conn);
?>