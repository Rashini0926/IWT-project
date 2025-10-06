<?php  
    include "configer.php";
    
    if(isset($_GET['delete'])){
        $id = $_GET['id'];

        $sql = "DELETE FROM reservation WHERE id = '$id'";

        $result = $conn->query($sql);

        if($result === TRUE){
            //echo "wwwwww";
            header("location:GKrooms.php");
        }
        else{
           // die(mysqli_query($conn));
        }


    };
    

    $conn->close();  // Close the database connection

?>