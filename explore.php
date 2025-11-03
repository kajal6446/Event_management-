<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$category = isset($_GET['category']) ? $_GET['category'] : '';
// Category Background Images
$bg = "images/default_bg.jpg"; 

if ($category == "Music") {
    $bg = "images/music_bg.jpeg";
}
elseif ($category == "Tech") {
    $bg = "images/tech_bg.jpeg";
}
elseif ($category == "Sports") {
    $bg = "images/sports_bg.jpeg";
}
elseif ($category == "Art") {
    $bg = "images/art_bg.jpeg";
}

if (!$category) {
    header("Location: index.php");
    exit();
}

$query = "SELECT * FROM events WHERE category = '$category' ORDER by date Limit 4";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($category); ?> Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<style>
.bg-full {
    background: url('<?php echo $bg; ?>') no-repeat center center fixed;
    background-size: cover;
    width: 100%;
    min-height: 100vh;
}
</style>

<div class="bg-full">


<header class="fade-in">
    <h1><?php echo htmlspecialchars($category); ?> Events</h1>
    <a href="index.php" class="btn">⬅ Back to Categories</a>
</header>

<section class="events fade-in">
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '
            <div class="event-card">
            <img src="' . $row['image'] . '" alt="' . htmlspecialchars($row['title']) . '" style="width:100%; height:180px; object-fit:cover;">
    <h2>' . htmlspecialchars($row['title']) . '</h2>
    <p>' . htmlspecialchars($row['description']) . '</p>
    <p><strong>Date:</strong> ' . htmlspecialchars($row['date']) . '</p>
    <p><strong>Location:</strong> ' . htmlspecialchars($row['location']) . '</p>
    <a href="register.php?event_id=' . $row['id'] . '" class="btn">Register Now</a>
           
            </div>';
        }
    } else {
        echo "<p style='width:100%;text-align:center;'>No events available in this category yet.</p>";
    }
    ?>
</section>

</body>
</html>
