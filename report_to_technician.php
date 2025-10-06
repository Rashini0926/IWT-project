<?php
require 'configer.php';


$U_fname=$_POST["fullname"];
$U_email=$_POST["email"];
$U_number=$_POST["contactnumber"];
$U_errorT=$_POST["errortype"];
$U_description=$_POST["description"];

$sql="INSERT INTO report_to_technician VALUES ('','$U_fname','$U_email','$U_number','$U_errorT','$U_description')";
if($conn->query($sql))
{
    header("Location: page2.php");
    exit();
}
else{
    echo "Error".$conn->error;
}

   
$conn->close();
?>