<?php
session_start();
include 'db_connect.php';

// Fetch all events from database
$query = "SELECT * FROM events ORDER BY date ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard — Upcoming Events</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .user-dashboard {
            width: 90%;
            margin: 50px auto;
            text-align: center;
        }

        h1 {
            color: #333;
        }

        .events-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            margin-top: 30px;
        }

        .event-card {
            background: white;
            border-radius: 15px;
            width: 280px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .event-card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .event-card h3 {
            margin: 10px 0;
            color: #007bff;
        }

        .event-card p {
            color: #555;
            font-size: 14px;
        }

        .event-card .date {
            color: #222;
            font-weight: bold;
        }

        .logout-btn {
            background: linear-gradient(45deg, #007bff, #00c6ff);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 20px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: linear-gradient(45deg, #0056b3, #0091ea);
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="user-dashboard fade-in">
        <h1>🎉 Upcoming Events</h1>
        <p>Check out all events added by admin</p>

        <div class="events-grid">
            <?php while ($event = mysqli_fetch_assoc($result)) { ?>
                <div class="event-card">
                    <h3><?= htmlspecialchars($event['name']); ?></h3>
                    <p><?= htmlspecialchars($event['description']); ?></p>
                    <p class="date">📅 <?= htmlspecialchars($event['date']); ?></p>
                    <p>📍 <?= htmlspecialchars($event['venue']); ?></p>
                </div>
            <?php } ?>
        </div>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</body>
</html>
