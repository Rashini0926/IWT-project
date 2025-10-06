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
    <link rel="stylesheet" href="styles/GKStyle.css">

</head>
<body>
    <hr>
    <?php
  require 'configer.php';
 ?>  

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

    <button> <a href="reservation.php">Add new</a> </button>

    <div class="Hall">
        <table border="1" class="admintb">
            <tr>
                <th></i>Name</th>
                <th>Hall Number </th>
                <th>Date</th>
                <th>NO.of Adults</th>
                <th>NO.of Children</th>
                <th>Price</th>
                <th>Edit</th>
                <th>Accept</th>
                <th>Cancel</th>
                

            </tr>
            <tbody>
            <?php
	    
		$sql ="select*from weddinghall";
		$result = $conn->query($sql);
		
		if($result -> num_rows>0){
			while($row=$result->fetch_assoc()){
				echo"<tr>
				<td>".$row["User_Id"]."</td> 
				<td>".$row["Hall_no"]."</td>
				<td>".$row["Date"]."</td>
				<td>".$row["No_adults"]."</td>
				<td>".$row["No_child"]."</td>
				<td>".$row["Price"]."</td>";

            echo"<td><input type='submit'>";
            
            
            echo"<td><a href='editReservation.php?
			&id =$row[User_Id]
			&Hno= $row[Hall_no]
			&dat= $row[Date]
			&No_a= $row[No_adults]
			&No_c= $row[No_child]
		    &price = $row[Price]'><button class='act'>edit</button><a/></td>";
			


                echo "<td> <a href = 'deletereq.php? 
			  id=$row[User_Id]' ><button class='dec'>delete </button></a> </td> </tr>"; 
            }
        }else 
        {
            echo "Empty rows"; 
        }
           
?>
            </tbody> 
        </table> 
    </div>
        <br>



    <hr>

        <script>
    document.querySelector('input[type="submit"]').addEventListener('click', function() {
        alert("Reservation Accepted");
    });
</script>

            
   
    <?php

    include 'footer.php';
    ?>
        

        
   






</body>
</html>