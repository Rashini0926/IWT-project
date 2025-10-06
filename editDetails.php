
<?php
   include_once 'configer.php';
?>
<!DOCTYPE html>

<html lang="en">
<head>
   
    <title>The Crown Inn Hotel</title>
    
    <link rel="stylesheet" href="styles/editD.css">
    
</head>
<body>

<form action="submitDetails.php" method="post">


<div class="reset password">
            <h3>Creat your account</h3>
            
                id:
                <input type="text"name="field1" id="currentUsername" placeholder="id"><br>
                username:
                <input type="text"name="field2" id="currentUsername" placeholder="Current Username"><br>
                password:
                <input type="password"name="field3" id="currentPassword" placeholder="Current Password"><br>
                age:
                <input type="text"name="field4" id="newUsername" placeholder="age"><br>
                gender:
                <input type="text"name="field5" id="newPassword" placeholder="gender"><br>
                status:
                <input type="text"name="field6"id="confirmPassword" placeholder="status"><br>
                role:
                <input type="text"name="field7"id="role" placeholder="role"><br>
                email:
                <input type="text"name="field8"id="confirmPassword" placeholder="email"><br>
                contact:
                <input type="text"name="field9"id="confirmPassword" placeholder="contact"><br>

                <input type="submit" value="submit">
            
        </div>

</form>

</body>

</html>