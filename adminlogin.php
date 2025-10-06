<?php
session_start();

// Sample users with roles
$users = [
    ['username' => 'admin', 'password' => 'admin123', 'role' => 'admin'],
    ['username' => 'event_coordinator', 'password' => 'event123', 'role' => 'event_coordinator'],
    ['username' => 'technician', 'password' => 'tech123', 'role' => 'technician'],
];

// Check if form is submitted
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate user credentials
    foreach ($users as $user) {
        if ($user['username'] === $username && $user['password'] === $password) {
            // Set session variables
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin.php");
            } elseif ($user['role'] === 'event_coordinator') {
                header("Location: profile.php");
            } elseif ($user['role'] === 'technician') {
                header("Location: page3.php");
            }
            exit();
        }
    }

    // If login fails
    $error = "Invalid username or password";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
    <form method="post" action="">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>