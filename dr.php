<?php
  include_once 'configer.php';
 ?>
 
 <?php 
     $review_id=$_GET['RID'];
	  
	  
	  $query = "delete from reviews
	     where review_id= '$review_id'";
		 
			
			
	$data=mysqli_query($conn,$query);
 
	if($data){
		echo"<script>alert ('recode Updated!!')</script?>";
		header ("Location:reviws.php");
	}
	else{
		echo "<script>alert ('Error in update!!')</script>";
	}
	
	
	
	mysqli_close($conn);
	
?>