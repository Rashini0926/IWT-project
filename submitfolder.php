<?php
  include_once 'configer.php' ;
  
 ?>
 <?php
    $name = $_POST ["field1"];
	$Ema  = $_POST ["field2"];
    $cont = $_POST ["field3"];
    $Err =  $_POST ["field4"];
    $Des =  $_POST ["field5"];

	
	$sql = "INSERT INTO report_to_technician (id,Full_Name,Email,Contact_Number,Error_Type,Description) values (' ','$name','$Ema','$cont','$Err','$Des')";
	
	
	
if(mysqli_query($conn,$sql)){
		echo "<script> alert ('Record inserted sucssfully') </script>";
		header ("Location:page2.php");
	}
	else{
		echo"<script> alert ('Error in insertion') </script>";
	}
	
	//close the connetion 
	
	mysqli_close ($conn);