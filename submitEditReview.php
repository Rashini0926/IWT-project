<?php
  require 'configer.php';
 
    $RID = $_POST["review_id"];
   $name=$_POST["user_name"];
   $rew=$_POST["user_review"];


 
   if(empty($RID)||empty($name)||empty($rew)) 
	 {
		echo "All required";
	 }
	 
	 else{
		$sql = "UPDATE reviews SET 
		user_name = '$name',
		user_review='$rew'
		WHERE review_id='$RID'";

 }
	 
	  
	  
			
     if (mysqli_query($conn, $sql))
    {
		echo"<script> alert ('recode Updated!!');</script>";
		header ("Location:reviws.php");
	}
	else{
		echo "<script>alert ('Error in update!!');</script>";
	}
//close the connection
   
  
	mysqli_close($conn);
	

?>






	  
	  