<?php

include "configer.php";
session_start();
$user_id = $_SESSION['user_id'];

$message = [];

if(isset($_POST['update_profile'])){
   $update_fname = mysqli_real_escape_string($conn, $_POST['update_fname']);
   $update_lname = mysqli_real_escape_string($conn, $_POST['update_lname']);
   $update_email = mysqli_real_escape_string($conn, $_POST['update_email']);
  
   mysqli_query($conn, "UPDATE `user_form` SET first_name = '$update_fname', last_name = '$update_lname', email='$update_email' WHERE id = '$user_id'") or die('query failed');

   $update_success = true;

   // Password update section
   if(!empty($_POST['old_pass']) || !empty($_POST['new_pass']) || !empty($_POST['confirm_pass'])){
      $old_pass = $_POST['old_pass'];
      $new_pass = $_POST['new_pass'];
      $confirm_pass = $_POST['confirm_pass'];
   
      // Fetch the stored password from the database
      $result = mysqli_query($conn, "SELECT password FROM `user_form` WHERE id = '$user_id'");
      $user = mysqli_fetch_assoc($result);
      
      if ($old_pass != $user['password']) {
         $message[] = 'Old password not matched!';
         $update_success = false;
      } elseif ($new_pass != $confirm_pass) {
         $message[] = 'Confirm password not matched!';
         $update_success = false;
      } elseif (empty($new_pass)) {
         $message[] = 'New password cannot be empty!';
         $update_success = false;
      } else {
         // Hash the new password
         $hashed_new_pass = $new_pass;
         
         // Update password only if the checks pass
         mysqli_query($conn, "UPDATE `user_form` SET password = '$hashed_new_pass' WHERE id = '$user_id'") or die('query failed');
         $message[] = 'Password updated successfully!';
         
      }
   }
   
  

   

   if ($update_success && empty($message)) {
      $message[] = 'Profile updated successfully!';
   }
}

// Handle account deletion
if(isset($_POST['delete_account'])){
   // Delete the user from the database
   $delete_query = mysqli_query($conn, "DELETE FROM `user_form` WHERE id = '$user_id'") or die('query failed');
   
   if($delete_query){
      // Destroy the session and redirect to the login page after deletion
      session_destroy();
      header('location: login.php');
      exit();
   } else {
      $message[] = 'Account deletion failed!';
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Profile</title>

   <!-- Custom CSS file link -->
   <link rel="stylesheet" href="styles/style.css">
   <link rel="stylesheet" href="styles/footerStyle.css">
   <link rel="stylesheet" href="styles/headerStyle.css">
   <link rel="stylesheet" href="styles/editDetails.css">


</head>
<body>
<?php include "header2.php"; ?>


<div class="update-profile">

   <?php
      $select = mysqli_query($conn, "SELECT * FROM `user_form` WHERE id = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select) > 0){
         $fetch = mysqli_fetch_assoc($select);
      }
   ?>

   <form action="" method="post" enctype="multipart/form-data">
     
               
      <div class="flex">
          <div class="inputBox">
              <span>First name:</span>
              <input type="text" name="update_fname" value="<?php echo $fetch['first_name']; ?>" class="box">
              <span>Last name:</span>
              <input type="text" name="update_lname" value="<?php echo $fetch['last_name']; ?>" class="box">
              <span>Your Email:</span>
              <input type="email" name="update_email" value="<?php echo $fetch['email']; ?>" class="box">
              
          </div>
          <div class="inputBox">
              
              <span>Old Password:</span>
              <input type="password" name="old_pass" placeholder="Enter current password" class="box">
              <span>New Password:</span>
              <input type="password" name="new_pass" placeholder="Enter new password" class="box">
              <span>Confirm Password:</span>
              <input type="password" name="confirm_pass" placeholder="Confirm new password" class="box">
          </div>
      </div>
      <input type="submit" value="Update Profile" name="update_profile" class="btn">
      <input type="submit" value="Delete Your Account" name="delete_account" class="delete-btn" onclick="return confirmDelete();">
      <a href="NWuserAccount.php" class="delete-btn">Go Back</a>
   </form>

</div>

<script>
function confirmDelete() {
    return confirm("Are you sure you want to delete your account? This action cannot be undone.");
}

<?php
if(!empty($message)){
   echo "alert('".implode("\\n", $message)."');";
   if ($update_success) {
      echo "window.location.href = 'NWuserAccount.php';";
   }
}
?>
</script>

<?php include "footer2.php"; ?>
</body>
</html>