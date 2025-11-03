<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) 
 {
    header("Location: login.php");
    exit();
}

// Get event ID
if (!isset($_GET['event_id'])) {
    header("Location: index.php");
    exit();
}

$event_id = intval($_GET['event_id']);

// Fetch event details
$query = $conn->prepare("SELECT * FROM events WHERE id = ?");
$query->bind_param("i", $event_id);
$query->execute();
$event = $query->get_result()->fetch_assoc();

if (!$event) {
    echo "<h2 style='text-align:center;color:red;'>Event not found!</h2>";
    exit();
}

// Handle registration submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_SESSION['user_name'];
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

  $user_id = $_SESSION['user_id'];
$insert = $conn->prepare("INSERT INTO registrations (user_id, event_id, email, phone) VALUES (?, ?, ?, ?)");
$insert->bind_param("iiss", $user_id, $event_id, $email, $phone);



    if ($insert->execute()) {
        $message = "<div style='color:green;font-weight:bold;margin-top:10px;'>🎉 You have successfully registered for this event!</div>";
    } else {
        $message = "<div style='color:red;'>❌ Something went wrong. Try again.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register for <?php echo htmlspecialchars($event['name']); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .register-container {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            width: 80%;
            margin: 60px auto;
            background: rgba(255,255,255,0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }
        .event-details {
            flex: 1;
            padding: 20px;
            border-right: 2px solid #ddd;
        }
        .event-details h2 {
            color: #007bff;
        }
        .event-details p {
            margin: 10px 0;
        }
        .form-section {
            flex: 1;
            padding: 20px;
        }
        .form-section input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        .form-section button {
            width: 100%;
            background: linear-gradient(45deg, #007bff, #00c6ff);
            color: white;
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        .form-section button:hover {
            background: linear-gradient(45deg, #0056b3, #0091ea);
        }
    </style>
</head>
<body>

<header class="fade-in">
    <h1>🎟 Register for <?php echo htmlspecialchars($event['title']); ?></h1>
    <a href="index.php" class="btn">⬅ Back to Events</a>
</header>

<div class="register-container fade-in">
    <div class="event-details">
        <h2><?php echo htmlspecialchars($event['title']); ?></h2>
        <p><strong>📅 Date:</strong> <?php echo htmlspecialchars($event['date']); ?></p>
        <p><strong>📍 Venue:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
        <p><strong>💰 Price:</strong> $<?php echo htmlspecialchars($event['price']); ?></p>
        <p><strong>📝 Description:</strong><br><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
    </div>

    <div class="form-section">
        <h3>🧾 Registration Form</h3>
        <form method="POST">
             <label>Name:</label>
            <input type="text" name="name" required>
            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Phone Number:</label>
            <input type="text" name="phone" required>
            

            <button type="submit">Register Now</button>
        </form>
        <?php echo $message; ?>
    </div>
</div>

</body>
</html>
