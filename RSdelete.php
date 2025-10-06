<?php
   include_once 'configer.php';


?>
<?php 
        $id = $_GET['id'];

        $sql = "DELETE FROM profile WHERE id = '$id'";

        $result = mysqli_query($conn,$sql);

        if($result){
            //echo "wwwwww";
            header("location:profile.php");
        }
        else{
            die(mysqli_query($conn));
        }
	
	
	
	mysqli_close($conn);
	
?>
