<?php
session_start();

// Check who is logged in
if (isset($_SESSION['admin'])) {
    // Destroy admin session
    session_destroy();
    header("Location: index.php");
    exit();
} elseif (isset($_SESSION['user'])) {
    // Destroy normal user session
    session_destroy();
    header("Location: login.php");
    exit();
} else {
    // If no one is logged in
    header("Location: login.php");
    exit();
}
?>
