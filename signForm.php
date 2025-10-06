<?php
    include "configer.php";

    $message = ''; // Initialize the message variable

    if(isset($_POST['submit'])){

        $fName = $_POST['first_name'];
        $lName = $_POST['last_name'];
        $email = $_POST['email'];
        $pass = $_POST['password'];

        $select = mysqli_query($conn, "SELECT * FROM `user_form` WHERE email = '$email'") or die('query failed');

        if(mysqli_num_rows($select) > 0){
            $message = 'User already exists';  // Store message if user exists
        } else {
            $insert = mysqli_query($conn, "INSERT INTO `user_form`(first_name, last_name, email, password) VALUES('$fName', '$lName', '$email', '$pass')") or die('query failed');

            if($insert){
                $message = 'Registered successfully!';
                header('location:login.php');
            } else {
                $message = 'Registration failed!';
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css' rel='stylesheet'>
    <link rel="StyleSheet" href="styles/footerStyle.css">
    <link rel="StyleSheet" href="styles/login.css">
</head>
<body>
<!-----------------------form box------------------------------>
  <div class="from">
        <!------------sign up form--------------->   
        <form class="sign-form" action="" method="POST">
            <div>
                <h1>Sign Up</h1>
            </div>
            <div class="an-account">
                <span>Already have an account? <a href="login.php" class="sign">Sign In</a></span>
            </div><br>
            <div class="text">
                <input type="text" class="field" name="first_name" placeholder="First name">
                <i class='bx bx-user'></i>
            </div>
            <div class="text">
                <input type="text" class="field" name="last_name" placeholder="Last name">
                <i class='bx bx-user'></i>
            </div>
            <div class="text">
                <input type="email" class="field" name="email"placeholder="Email" required>
                <i class="bx bx-envelope"></i>
            </div>
            <div class="text">
                <input type="password" class="field" name="password" placeholder="password" required>
                <i class="bx bx-lock-alt"></i>
            </div>
            <div class="agree"> By signing up you agree to our <a href="#" class="link">Terms & Conditions</a></div>
            <br>
            <div class="register">
            <input type="submit" name="submit" value="Sign up" class="submit">
            </div>
        </form>
    </div>
    <hr>
    <?php include "footer.php";?>
</body>
</html>