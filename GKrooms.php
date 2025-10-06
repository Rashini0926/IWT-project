<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>The Crown Inn Hotel |Room Reservation|</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css' rel='stylesheet'>
    <link rel='StyleSheet' href='styles/GKStyle.css'>
    <script src="js/GKScript.js"></script>

</head>
<body>
    <?php 
        include 'configer.php';
        include "header2.php";
    ?>
    
    <div class='Booking-header'>
        <hr><h4>Check Reservation Details</h4><hr>
        <button><a href='GKReservationDetails.php'> Add new </a></button>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>first name</th>
            <th>second name</th>
            <th>Email</th>
            <th>contact no</th>
            <th>check In</th>
            <th>check out</th>
            <th>room type</th>
            <th>room packages</th>
            <th>Action</th>   -
        </tr>
        <tbody>
            <?php 
                include 'configer.php';

                $sql = "SELECT * FROM reservation";
                $result = mysqli_query($conn,$sql);

                if($result){

                    while($row = mysqli_fetch_assoc($result)){
                        $id = $row['id'];
                        $fName = $row['first_name'];
                        $sName = $row['second_name'];
                        $email = $row['email'];
                        $cNo = $row['contact_no'];
                        $checkIn = $row['check_in'];
                        $checkIn = $row['check_out'];
                        $type = $row['room_type'];
                        $package = $row['room_packages'];

                        echo '<tr>
                                <td>'.$id.'</td> 
                                <td>'.$fName.'</td>
                                <td>'.$sName.'</td>
                                <td>'.$email.'</td>
                                <td>'.$cNo.'</td>
                                <td>'.$checkIn.'</td>
                                <td>'.$checkIn.'</td>
                                <td>'.$type.'</td>
                                <td>'.$package.'</td>
                                <td> 
                                    <a class="delete-icon" href="GKdelete.php?delete=true&id='.$id.'"> delete </a>
                                </td>
                            </tr> ';
                        
                    }
                }else{
                    echo"no result";
                }
                $conn->close();
            ?>   
        </tbody>
    </table>
    <a class="edit-icon" href="GKupdateForm.php"id="button"> update </a>
    
    <hr>
    <?php include "footer2.php";?>

</body>
</html>