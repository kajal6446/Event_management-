<?php
include 'db_connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$event_name = $_POST['event_name'];
$message = $_POST['message'];

$sql = "INSERT INTO registrations (name, email, phone, event_name, message)
        VALUES ('$name', '$email', '$phone', '$event_name', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Registration Successful!</h2>";
    echo "<a href='index.html'>Go Back</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
