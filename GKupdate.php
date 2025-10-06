<?php
    include "configer.php";
        $id = $_POST['id'];
        $fName = $_POST['first_name'];
        $sName = $_POST['second_name'];
        $email = $_POST['email'];
        $cNo = $_POST['contact_no'];
        $checkIn = $_POST['check_in'];
        $checkOut = $_POST['check_out'];
        $type = $_POST['room_type'];
        $package = $_POST['room_packages'];

        if(empty($id)||empty($fName) || empty($sName) || empty($email)||empty($cNo)||empty($checkIn)||empty($checkOut)||empty($type)||empty($package)){
            echo "All required";
        }
        else{
            $sql = "UPDATE reservation SET first_name='$fName',`second_name`='$sName',`email`='$email',`contact_no`='$cNo', check_in='$checkIn',`check_out`='$checkOut',`room_type`='$type',`room_packages`='$package' WHERE id = '$id'";
            if(mysqli_query($conn,$sql)){
                header("location:GKrooms.php");
                //echo "succsses";
            }
            else{
                echo "not update";
            }
        }

?>