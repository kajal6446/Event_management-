<?php
session_start();
include 'db_connect.php';

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name, email, password) VALUES('$name', '$email', '$pass')";
    if($conn->query($sql)){
        echo "<script>alert('✅ Registration Successful! Login Now'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('❌ Email already exists or error occurred');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container fade-in">
    <h2>Create Account</h2>
    
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="register" class="btn">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
