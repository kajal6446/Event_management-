<?php
session_start();
include 'db_connect.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
      if (password_verify($password, $user['password'])) {

    $_SESSION['user_id'] = $user['id'];   // ✅ Add this line
    $_SESSION['user_name'] = $user['name'];
    header("Location: index.php");
    exit();
}
else {
            echo "<script>alert('Incorrect password!');</script>";
        }
    } else {
        echo "<script>alert('User not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container fade-in">
    <h1>Event Management System<h1>
    <h2>Login</h2>
    <form method="POST" action="">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login" class="btn">Login</button>
    </form>
    <p>Don’t have an account? <a href="user_register.php">Register</a></p>
</div>
<footer>
    <p>&copy; 2025 Event Registration Management System</p>
    <a href="admin.php" class="admin-link">Admin Panel</a>
</footer>
</body>
</html>
