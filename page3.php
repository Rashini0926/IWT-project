<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Crown Inn Hotel - Technician Dashboard</title>
     <link rel = "stylesheet" type = "text/css" href = "styles/page3.css">
     <link rel = "stylesheet" type = "text/css" href = "styles/headerStyle.css">
     <link rel = "stylesheet" type = "text/css" href = "styles/footerStyle.css">
     <link rel = "stylesheet" type = "text/css" href = "styles/GKStyle.css">


	<script src="js/page3.js"></script>
</head>
<body>
   
    <?php
    include "header2.php";
     ?>


    <!---<nav>
        <ul>
            <li><a href="#">Tickets</a></li>
            <li><a href="#">Messages</a></li>
            <li><a href="#">Database</a></li>
            <li><a href="#">Settings</a></li>
        </ul>
    </nav>--->

    <main>
        <section class="technician-section">
            <div class="technician-info">
                <h2>TECHNICIAN</h2>
                <div class="profile-pic">
                    <img src="img/profile.jpg" alt="Technician Profile">
                    <button class="Technician_btn">Edit Profile Picture</button>
                </div>
                <h3>Kavindu Chamodya</h3>
                <button class="Technician_btn">Edit Profile</button>
                <button class="Technician_btn"id="logout">Logout</button>
            </div>

            <div class="troubleshoot">
            <?php
            require 'configer.php';

            
    /*<style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        th {
            background-color: gray;
            color: white;
        }
        </style>";*/

            $sql = "select*from report_to_technician";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table border='1'>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Error Type</th>
                            <th>Description</th>
                           
                        </tr>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row["id"]."</td>
                            <td>".$row["fullname"]."</td>
                            <td>".$row["email"]."</td>
                            <td>".$row["contactnumber"]."</td>
                            <td>".$row["errortype"]."</td>
                            <td>".$row["description"]."</td>
                            
                        </tr>";
                }

                echo "</table>";
            } else {
                echo "No Result";
            }
            ?>
            </div>
        </section>


?>

    </main>
    <?php
         include "footer2.php";

         ?>
     


    
</body>
</html>
