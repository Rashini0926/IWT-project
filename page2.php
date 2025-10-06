<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Crown Inn Hotel - Report to Technician</title>
    <link rel="stylesheet" type="text/css" href="styles/page2.css">
    <link rel="stylesheet" type="text/css" href="styles/headerStyle.css">
    <link rel="stylesheet" type="text/css" href="styles/footerStyle.css">
    <link rel="stylesheet" type="text/css" href="styles/GKStyle.css">
    <link rel="stylesheet" type="text/css" href="styles/styles.css">


</head>
<body>
    <?php
        include "header2.php";
    ?>

    <main>
    
 
        <section class="support-section">
            <h2>Support</h2>
            <form id="reportForm">
                
            </form>

            <div class="report-form">
                <form action="report_to_technician.php" method="POST">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="fullname" placeholder="Enter your name">

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email">

                    <label for="contactNumber">Contact Number</label>
                    <input type="tel" id="contactNumber" name="contactnumber" placeholder="Enter your contact number">

                    <label for="errortype">Error Type</label>
                    <select id="errortype" name="errortype">
                        <option value="Booking Issue">Booking Issue</option>
                        <option value="Payment Issue">Payment Issue</option>
                        <option value="Other">Other</option>
                    </select>

                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Describe the issue"></textarea>

                    <button type="submit" onclick="submitReport()">Submit</button>
                </form>
            </div>

            <?php
            require 'configer.php';

            $sql = "SELECT id, fullname, email, contactnumber, errortype, description FROM report_to_technician";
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
                            <th>Action</th>
                        </tr>";

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row["id"]."</td>
                            <td>".$row["fullname"]."</td>
                            <td>".$row["email"]."</td>
                            <td>".$row["contactnumber"]."</td>
                            <td>".$row["errortype"]."</td>
                            <td>".$row["description"]."</td>
                            <td>
                                <div class='action-btns'>
                                    <form action='update.php' method='POST'>
                                        <input type='hidden' name='id' value='".$row["id"]."'>
                                        <input type='submit' class='act' value='Edit'>
                                    </form>

                                    <form action='delete.php' method='POST'>
                                        <input type='hidden' name='id' value='".$row["id"]."'>
                                        <input type='submit' class='dec' value='Delete' onclick='return confirm(\"Are you sure you want to delete this?\");'>
                                    </form>
                                </div>
                            </td>
                        </tr>";
                }

                echo "</table>";
            } else {
                echo "No Result";
            }
            ?>
        </section>
    </main>
    <?php
         include "footer2.php";

         ?>
</body>
</html>
