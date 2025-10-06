<!DOCTYPE html>
<html lang="en">
<head>
   <script>
     var Date
     document.write (Date())
   </script>
    <title>ADMIN</title>
 
    <link rel="stylesheet" href="styles/styles.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel='StyleSheet' href='styles/GKStyle.css'>

</head>
<body>
    <hr>
    <h3 class ="head" style="text-align: center;"> ADMIN PAGE</h3>
    <hr>

    <ul class ="Admin_menu">
        <li class = "Admin_menu"> <td><a href="about us page.html">Reservations</a> </li>    
        <li class ="Admin_menu"> <td><a href="staff.html">Staff</a> </li>
        <li class ="Admin_menu"> <td><a href="reviws.html">Account</a> </li>
        <li class ="Admin_menu"> <td><a href="reviws.html"><i class='bx bxs-user-rectangle'></i></a></li>
         
    </ul>
        
    <ul class="menu1">
         <li class = "menu1"> <td><a href="admin.php">Wedding Hall</a> </li>
         <li class ="menu1"> <td><a href="room.php">ROOMS</a> </li>
    </ul>
    <br>
  
    

    <?php 
    include 'configer.php';

?>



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

                        </tr> ';
                    
                }
            }else{
                echo"no result";
            }
            $conn->close();
        ?>   
    </tbody>
</table>






</body>
</html>