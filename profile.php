<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Crown Inn Hotel</title>
    <link rel="stylesheet" href="styles/footerStyle.css">
    <link rel="stylesheet" href="styles/headerStyle.css">
    <link rel="stylesheet" href="styles/profile.css">

    <?php
   include_once 'configer.php';
?>
    
</head>
<body>
<?php
   include_once 'header2.php';
?>

  <div class="page">
        <section class="profile">
            <div class="profile-info">
                 <img src="images/user.png" width="200px" height="200px" class="profile">
                 <?php
// Assuming $conn is your database connection
$sql = "SELECT * FROM profile";
$result = $conn->query($sql);

// Check if the query returned any rows
if ($result->num_rows > 0) {
    // Start the table
    echo '<table border="1" cellpadding="10" cellspacing="0">';
    // Create table header
    echo '<thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Status</th>
                <th>Role</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Action</th>
            </tr>
          </thead>';
    // Start the table body
    echo '<tbody>';
    // Fetch each row and display it in the table
    while ($row = $result->fetch_assoc()) {
        echo '<tr>
                <td>' . $row["id"] . '</td>
                <td>' . $row["username"] . '</td>
                <td>' . $row["password"] . '</td>
                <td>' . $row["age"] . '</td>
                <td>' . $row["gender"] . '</td>
                <td>' . $row["status"] . '</td>
                <td>' . $row["role"] . '</td>
                <td>' . $row["email"] . '</td>
                <td>' . $row["contact"] . '</td>';

                echo"<td><a href='RSdelete.php? id=$row[id]'>log out</a> </td> </tr>";
    }
    echo '</tbody>';
    echo '</table>'; // End the table
} else {
    echo 'No records found.';
}
?>

    <button type="button" id="saveBtn"><a href="editDetails.php">create</a></button>
    <button type="button" id="saveBtn"><a href="editProfile.php">update</a></button>
               
</div>
</section>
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


    

    <script src="js/profile.js"></script>

    <?php
   include_once 'footer2.php';
?>
</body>
</html>
