<?php

include "configer.php";
session_start();

if(isset($_POST['submit'])){

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, $_POST['password']);

   $select = mysqli_query($conn, "SELECT * FROM `user_form` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $row = mysqli_fetch_assoc($select);
      $_SESSION['user_id'] = $row['id'];
      header('location:NWuserAccount.php');
   }else{
      $message[] = 'incorrect email or password!';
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
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="StyleSheet" href="styles/footerStyle.css">
    <link rel="StyleSheet" href="styles/login.css">
    
   
</head>
<body>
    
<!-----------------------form box------------------------------>

    <div class="from">
        <!------------Sign In form--------------->   
        <form class="sign-form" action="" method="POST">
            <div>
                <h1>Sign In</h1>
                <?php
                    if(isset($error)){
                        foreach($error as $error){
                            echo"$error";
                        }
                    }
                ?>
            </div>
            <div class="an-account">
                <span>Do not have an account? <a href="signForm.php" class="sign">Sign up</a></span><br>
                <button><a href="adminlogin.php" style=" text-decoration:none; cursor: pointer; " >log as Managment</a></button>
            </div><br>
            <div class="text">
                <input type="email" class="field" name="email" placeholder="Email" required>
                <i class="bx bx-envelope"></i>
            </div>
            <div class="text">
                <input type="password" class="field" name="password" placeholder="password" required>
                <i class="bx bx-lock-alt"></i>
            </div>
            <div class="agree"> By signing up you agree to our <a href="termsCondition.php" class="link">Terms & Conditions</a></div>
            <br>
            <div class="">
                <p>-----or-----<p>
                <a href="https/www.facebook.com" class=""><i class='bx bxl-google'></i></a>
                <a href="https/www.google.com" class=""><i class='bx bxl-facebook-circle' ></i></a>
            </div>
            <div class="register">
            <input type="submit" value="Sign In" class="submit" name="submit">
            </div>
        </form>
    </div>
    <hr>

    <?php include "footer.php";?>

</body>
</html>