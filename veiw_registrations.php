<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

include 'db_connect.php';

// ✅ Correct query based on your database
$query = "
    SELECT 
        r.id, 
        u.name AS user_name, 
        e.title AS event_name, 
        e.date, 
        e.price, 
        r.registered_at
    FROM registrations r
    JOIN users u ON r.user_id = u.id
    JOIN events e ON r.event_id = e.id
    ORDER BY r.id DESC
";


$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Registrations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>📋 View Event Registrations</h1>
    <a href="admin_dashboard.php" class="btn">⬅ Back to Dashboard</a>
</header>

<div class="admin-table fade-in">
    <table border="1" cellpadding="8" cellspacing="0" align="center">
        <thead style="background-color:#009688; color:white;">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Event</th>
                <th>Date</th>
                <th>Price</th>
                <th>Registered At</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['user_name']) ?></td>
                        <td><?= htmlspecialchars($row['event_name']) ?></td>
                        <td><?= htmlspecialchars($row['date']) ?></td>
                        <td>$<?= htmlspecialchars($row['price']) ?></td>
                        <td><?= htmlspecialchars($row['registered_at']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No registrations found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
