<?php
    include "configer.php";

    if(isset($_POST['confirm'])){
        $fName = $_POST['first_name'];
        $sName = $_POST['second_name'];
        $email = $_POST['email'];
        $cNo = $_POST['contact_no'];
        $checkIn = $_POST['check_in'];
        $checkOut = $_POST['check_out'];
        $type = $_POST['room_type'];
        $package = $_POST['room_packages'];

        $sql = "INSERT INTO reservation(id,first_name, second_name, email, contact_no, check_in, check_out, room_type, room_packages) VALUES (' ','$fName','$sName','$email','$cNo','$checkIn','$checkOut','$type','$package')";
        
        
        if(mysqli_query( $conn,$sql)){
            ///echo "insert success";
            header("location:GKroomDetails.php");
        }
        else{
            die(mysqli_error($conn));
        }

    }
    mysqli_close ($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Crown Inn Hotel |Room Reservation|</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css' rel='stylesheet'>
    <link rel="StyleSheet" href="styles/GKStyle.css">
    <script src="js/GKScript.js"></script>

</head>
<body>
    <?php include "header2.php"; ?>

    <div class="Booking-header">
        <hr><h4>Booking your stay with Experience the best of Crown Inn</h4><hr>
    </div>
<!----------------resevation details------------------->
    <section class="reservation"> 
        <!---------------guest information------------------>
        <form class="information" action="" method="POST">
            <div class="information-flex">
                <div class="information-flex1">
                    First Name<br>
                    <input type="text" name="first_name">
                </div>
                <div class="information-flex1">
                    Second Name<br>
                    <input type="text" name="second_name">
                </div>
            </div>
            <div class="information-flex">
                <div class="information-flex1">
                    Email<br>
                    <input type="email" name="email"><br>
                </div>
                <div class="information-flex1">
                    Contact No<br>
                    <input type="tel"  name="contact_no">
                </div>
            </div>
            <div class="information-flex">
                <div class="information-flex1">
                    Check In<br>
                    <input type="date" name="check_in" required><br>
                </div>
                <div class="information-flex1">
                    Check Out<br>
                    <input type="date" name="check_out" required>
                </div>
            </div>
            <div class="information-flex">
                <div class="information-flex1">
                    Room Type<br>
                    <input type="text" name="room_type"><br>
                </div>
                <div class="information-flex1">
                    Room Packages<br>
                    <input type="text" name="room_packages">
                </div>
            </div>
            <div class="confirm-btns">
                <button type="button"><a href="GKRoomDetails.php">Cancel</a> </button>
                <button type="submit" name="confirm" onclick="Reservation()"> Confirm </button> 
            </div> 
        </form>  
        
    </section>

    
    <hr>
    <?php include "footer2.php"; ?>
</body>
</html>