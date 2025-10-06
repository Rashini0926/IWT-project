<?php
include "configer.php";
session_start(); // Ensure session is started

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:login.php');
    exit(); // Stop further script execution
}

if (isset($_GET['logout'])) {
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    header('location:login.php'); // Redirect to login page
    exit(); // Stop further script execution
}

// Fetch user info from database
$select = mysqli_query($conn, "SELECT * FROM `user_form` WHERE id = '$user_id'") or die('query failed');
if (mysqli_num_rows($select) > 0) {
    $fetch = mysqli_fetch_assoc($select);
} else {
    header('location:login.php'); // Redirect if user not found
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Information</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="styles/footerStyle.css">
    <link rel="stylesheet" href="styles/login.css">
    <link rel="stylesheet" href="styles/headerStyle.css">
    <link rel="stylesheet" href="styles/profile2.css">
</head>
<body>
    <?php include "header2.php"; ?>

    <div class="background-blur"></div>
    <main>
        <aside>
            <div class="profile-picture">
                <label for="profile-upload" class="profile-upload-lable">
                <img src="https://th.bing.com/th/id/OIP.25iSkbJTm4F-Rq0g1JR8NgHaHa?w=219&h=219&c=77&r=0&o=5&dpr=1.3&pid=1." alt="Profile Picture" style="width: 100%; height: auto; border-radius:50%;">                </label>
                <input type="file" id="upload-pic" style="display: none;">
                <!-- Ensure the logout link points to the same page with ?logout -->
                <a href="?logout" class="upload-btn">Logout</a>
            </div>
            <h1 style="color: #2596be; font-size: 24px; text-align: center;"><b>My Account</b></h1>
        </aside>

        <div class="container">
            <section class="personal-info">
                <h2>Personal Information</h2>
                <div class="personal-info-container">
                    <div class="info-group">
                        <label>First Name:</label>
                        <span id="fullname-display"><?php echo $fetch['first_name']; ?></span>
                    </div>
                    <div class="info-group">
                        <label>Last Name:</label>
                        <span id="fullname-display"><?php echo $fetch['last_name']; ?></span>
                    </div>
                    <div class="info-group">
                        <label>Email:</label>
                        <span id="email-display"><?php echo $fetch['email']; ?></span>
                    </div>
                    
                    <button type="button" class="edit-btn"><a href="update_profile.php" class="update-btn">Edit</a></button>
                </div>
            </section>
        </div>
    </main>

    <?php
    mysqli_close($conn); // Close the database connection
    ?>
    
    <?php include "footer2.php"; ?>
</body>
</html>
