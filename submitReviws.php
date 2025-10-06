<?php
  include_once 'configer.php' ;
  
 ?>
 <?php
    $name = $_POST ["field1"];
	$rew  = $_POST ["field2"];
	
	$sql = "INSERT INTO reviews (review_id,user_name,user_review) values ('$RID','$name','$rew')";
	
	
	
if(mysqli_query($conn,$sql)){
		echo "<script> alert ('Record inserted sucssfully') </script>";
		header ("Location:reviws.php");
	}
	else{
		echo"<script> alert ('Error in insertion') </script>";
	}
	
	//close the connetion 
	
	mysqli_close ($conn);
	
