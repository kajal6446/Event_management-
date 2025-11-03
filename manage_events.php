<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

include 'db_connect.php';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $deleteQuery = $conn->prepare("DELETE FROM events WHERE id = ?");
    $deleteQuery->bind_param("i", $id);
    $deleteQuery->execute();
    header("Location: manage_events.php?deleted=1");
    exit();
}

// Fetch all events
$result = $conn->query("SELECT * FROM events ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>⚙️ Manage Events</h1>
        <p>View, Edit, or Delete Events</p>
        <a href="admin_dashboard.php" class="btn">🏠 Back to Dashboard</a>
    </header>

    <div class="admin-table fade-in">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Category</th>
                    <th>Price</th>
                     <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= htmlspecialchars($row['date']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <td><?= htmlspecialchars($row['category']) ?></td>
                        <td><?= htmlspecialchars($row['price']) ?></td>
                        
                        <td>
    <a href="edit_event.php?id=<?= $row['id'] ?>" class="btn edit">✏️ Edit</a>
    <a href="delete_event.php?id=<?= $row['id'] ?>" class="btn delete"
       onclick="return confirm('Are you sure you want to delete this event?');">🗑 Delete</a>
</td>

                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
