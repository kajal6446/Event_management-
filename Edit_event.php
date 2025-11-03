<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

include 'db_connect.php';

if (!isset($_GET['id'])) {
    die("❌ Event ID not provided.");
}

$id = intval($_GET['id']);

// Fetch current event details
$query = $conn->prepare("SELECT * FROM events WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$event = $result->fetch_assoc();

if (!$event) {
    die("❌ Event not found.");
}

// Handle update form submission
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $price = $_POST['price'];

    $update = $conn->prepare("UPDATE events SET title=?, description=?, date=?, location=?, price=? WHERE id=?");
    $update->bind_param("ssssdi", $title, $description, $date, $location, $price, $id);

    if ($update->execute()) {
        echo "<p style='color:green;text-align:center;'>✅ Event updated successfully!</p>";
        // Optional: Redirect back to manage events after a short delay
        header("Refresh:1; url=manage_events.php");
    } else {
        echo "<p style='color:red;text-align:center;'>❌ Error updating event!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container fade-in">
    <h2>✏️ Edit Event</h2>
    <form method="POST">
        <label>Event Title</label>
        <input type="text" name="title" value="<?= htmlspecialchars($event['title']) ?>" required>

        <label>Description</label>
        <textarea name="description" required><?= htmlspecialchars($event['description']) ?></textarea>

        <label>Date</label>
        <input type="date" name="date" value="<?= htmlspecialchars($event['date']) ?>" required>

        <label>Location</label>
        <input type="text" name="location" value="<?= htmlspecialchars($event['location']) ?>" required>

        <!-- ✅ Price field pre-filled -->
        <label>Price (Rs)</label>
        <input type="number" name="price" min="1" value="<?= htmlspecialchars($event['price']) ?>" required>
        
        <button type="submit" name="update">Update Event</button>
    </form>

    <a href="manage_events.php" class="btn">⬅ Back to Manage Events</a>
</div>
</body>
</html>
