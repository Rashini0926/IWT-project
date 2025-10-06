<?php   
  include_once 'configer.php' ;
  
 ?>
 <?php
    $Hno = $_POST ["field1"];
	$dat = $_POST ["field2"];
	$No_a = $_POST ["field3"];
	$No_c  = $_POST ["field4"];
	$price  = $_POST ["field5"];
	
	$sql = "INSERT INTO weddinghall (User_Id,Hall_no,Date,No_adults,No_child,Price) VALUES ('$id','$Hno','$dat','$No_a','$No_c','$price')";
	
	
	if(mysqli_query($conn,$sql)){
		echo "<script> alert ('Record inserted sucssfully') </script>";
		header ("Location:aboutUspage.php");
	}
	else{
		echo"<script> alert ('Error in insertion') </script>";
	}
	
	//close the connetion 
	
	mysqli_close ($conn);
	
  ?>