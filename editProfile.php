<!DOCTYPE html>
<html lang="en">
<head><?php
   include_once 'configer.php';
   ?>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="styles/Update.css">

</head>
<body>
    <div class="form-container">
        <h2>Update Profile</h2>
        <form method="POST" action="profileUpdate.php">
            <label for="id">ID:</label>
            <input type="text" name="id" id="id" required><br>
            
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required><br>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required><br>

            <label for="age">Age:</label>
            <input type="text" name="age" id="age" required><br>

            <label for="gender">Gender:</label>
            <input type="text" name="gender" id="gender" required><br>

            <label for="status">Status:</label>
            <input type="text" name="status" id="status" required><br>

            <label for="role">Role:</label>
            <input type="text" name="role" id="role" required><br>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required><br>

            <label for="contact">Contact:</label>
            <input type="text" name="contact" id="contact" required><br>

            <button type="submit"value="submit">Update</button>
        </form>
    </div>
</body>
</html>