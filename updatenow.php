<?php
require 'configer.php';

// Fetch the data from the POST request
$U_id = $_POST["id"];  // Fetching the hidden id field
$U_fname = $_POST["fullname"];
$U_email = $_POST["email"];
$U_number = $_POST["contactnumber"];
$U_errorT = $_POST["errortype"];
$U_description = $_POST["description"];

// Validate that all fields are not empty
if(empty($U_id) || empty($U_fname) || empty($U_email) || empty($U_number) || empty($U_errorT) || empty($U_description)) {
    echo "All fields are required";
} 
else{

    $sql="UPDATE report_to_technician set fullname='$U_fname',email='$U_email',contactnumber='$U_number',errortype='$U_errorT',description='$U_description' WHERE id='$U_id'";

    if($conn->query($sql))
    {
        echo "Updated";
        header("Location:page2.php");
    }

    else{
        echo "Not updated";
    }
}

$con->close();

?>
