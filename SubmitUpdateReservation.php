<?php 
        require 'configer.php';

	  $id=$_POST["User_Id"];
	  $Hno = $_POST["Hall_no"];
	  $dat = $_POST["Date"];
	  $No_a = $_POST["No_adults"];
	  $No_c=$_POST["No_child"];
	  $price =$_POST["Price"];
	  
	 if(empty($id)||empty($Hno)||empty($dat)||empty($No_a)||empty($No_c)||empty($price)) 
	 {
		echo "All required";
	 }
	 else{

	 
	  $sql = "UPDATE weddinghall SET 
			Hall_no = '$Hno',
			Date='$dat',
			No_adults= '$No_a',
			No_child='$No_c',   
			Price='$price'
			WHERE User_Id='$id'";
	 }
     if (mysqli_query($conn, $sql)) {

		echo"<script>alert ('recode Updated!!')</script>";
		header ("Location:admin.php");
	}
	else{
		echo "<script>alert ('Error in update!!')</script>";
	}
	
	
	
	mysqli_close($conn);
	
