<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

if (isset($_POST['add_event'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $price = $_POST['price']; // ✅ added
    $image = $_POST['image'];


    $query = "INSERT INTO events (title, category, descri./p;ption, date, location, price, image)
              VALUES ('$title', '$category', '$description', '$date', '$location', '$price', '$image')";

    if (mysqli_query($conn, $query)) {
        $success = "✅ Event added successfully!";
    } else {
        $error = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container fade-in">
    <h2>➕ Add New Event</h2>
    <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" action="">
        <label>Event Title:</label>
        <input type="text" name="title" required>

        <label>Category:</label>
        <select name="category" required>
            <option value="Music">Music</option>
            <option value="Tech">Tech</option>
            <option value="Sports">Sports</option>
            <option value="Art">Art</option>
        </select>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Date:</label>
        <input type="date" name="date" required>

        <label>Location:</label>
        <input type="text" name="location" required>

        <!-- ✅ New Price Field -->
        <label>Price (in Rs):</label>
        <input type="number" name="price" min="0"  required>

        <label>Event Image Path/Link:</label>
<input type="text" name="image" placeholder="e.g. images/concert.jpg or https://example.com/pic.jpg">


        <button type="submit" name="add_event">Add Event</button>
    </form>

    <br><a href="admin_dashboard.php">⬅️ Back to Dashboard</a>
</div>
</body>
</html>
