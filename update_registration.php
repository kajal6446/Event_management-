<?php
include 'db_connect.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$event_name = $_POST['event_name'];
$message = $_POST['message'];

$sql = "UPDATE registrations 
        SET name='$name', email='$email', phone='$phone', event_name='$event_name', message='$message' 
        WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Record Updated Successfully!</h2>";
    echo "<a href='view_registrations.php'>Back to List</a>";
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>
