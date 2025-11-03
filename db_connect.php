<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "events_db";

$conn = new mysqli('localhost', 'root', '', 'events_db');


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
