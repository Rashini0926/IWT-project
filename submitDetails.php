<?php
include_once'configer.php';
?>

<?php
$Id = $_POST["field1"];
$Uname = $_POST["field2"];
$Pswd = $_POST["field3"];
$Age = $_POST["field4"];
$Gen = $_POST["field5"];
$Sts = $_POST["field6"];
$Rle = $_POST["field7"];
$Email = $_POST["field8"];
$Cntct = $_POST["field9"];



$sql = "INSERT INTO profile(id, username, password, age, gender, status, role, email, contact) 
        VALUES (' ', '$Uname', '$Pswd', '$Age', '$Gen', '$Sts', '$Rle', '$Email', '$Cntct')";

if(mysqli_query($conn,$sql)){
    echo "<script> alert ('Record inserted sucssfully') </script>";
    header ("Location:profile.php");
}
else{
    echo"<script> alert ('Error in insertion') </script>";
}

//close the connetion 

mysqli_close($conn);

//close the connetion 

mysqli_close($conn);
