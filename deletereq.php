<?php
  include_once 'configer.php';
 ?>
 
 <?php 
     $User_Id=$_GET['id'];
	  
	  
	  $query = "delete from weddinghall
	     where User_Id= '$User_Id'";
		 
			
			
	$data=mysqli_query($conn,$query);
 
	if($data){
		echo"<script>alert ('recode Updated!!')</script?>";
		header ("Location:admin.php");
	}
	else{
		echo "<script>alert ('Error in update!!')</script>";
	}
	
	
	
	mysqli_close($conn);
	
?>