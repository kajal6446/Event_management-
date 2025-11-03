<?php
session_start();
include 'db_connect.php'; // make sure this connects to your database

if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

// Fetch events from the database
$query = "SELECT * FROM events ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Registration Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="fade-in">
    <h1>🎉 Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
    <p>Join our exciting upcoming events!</p>
    <a href="logout.php" class="btn">Logout</a>
</header>

<section class="events fade-in" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 25px;">

    <?php
    $categories = [
        ['name' => 'Music', 'icon' => '🎵', 'img' => 'images/music.jpeg', 'desc' => 'Feel the rhythm and enjoy live performances.'],
        ['name' => 'Tech', 'icon' => '💻', 'img' => 'images/tech.jpeg', 'desc' => 'Innovations and workshops for tech enthusiasts.'],
        ['name' => 'Sports', 'icon' => '⚽', 'img' => 'images/sports.jpeg', 'desc' => 'Exciting games and outdoor competitions.'],
        ['name' => 'Art', 'icon' => '🎨', 'img' => 'images/art.jpeg', 'desc' => 'Exhibitions and creative art displays.']
    ];

    foreach ($categories as $cat) {
        echo '
        <div class="event-card" style="width: 260px; background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); text-align:center;">
            <img src="' . $cat['img'] . '" alt="' . $cat['name'] . ' Events" style="width:100%; height:160px; object-fit:cover; border-top-left-radius:15px; border-top-right-radius:15px;">
            <h2 style="margin-top:10px;">' . $cat['icon'] . ' ' . $cat['name'] . ' Events</h2>
            <p style="padding:0 10px;">' . $cat['desc'] . '</p>
            <a href="explore.php?category=' . urlencode($cat['name']) . '" class="btn" style="margin-bottom:15px;">Explore Events</a>
        </div>';
    }
    ?>

</section>

</body>
</html>
