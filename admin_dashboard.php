<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #ffd6d6, #ffbaba);
            font-family: 'Poppins', sans-serif;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        header {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin: 40px auto 20px;
            width: 80%;
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            margin-bottom: 10px;
            color: #333;
        }

        header p {
            color: #666;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            background: white;
            width: 80%;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #00aaff, #0088ff);
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 15px 25px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 16px;
            box-shadow: 0 5px 10px rgba(0, 136, 255, 0.3);
        }

        .btn:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #0088ff, #0066ff);
            box-shadow: 0 8px 20px rgba(0, 136, 255, 0.4);
        }
    </style>
</head>
<body>
    <header>
        <h1>👩‍💻 Welcome, Admin!</h1>
        <p>Manage Events and Users</p>
    </header>

    <div class="container fade-in">
        <a href="veiw_registrations.php" class="btn">📋 View Registrations</a>
        <a href="add_event.php" class="btn">➕ Add Event</a>
        <a href="manage_events.php" class="btn">⚙️ Manage Events</a>
        <a href="logout.php" class="btn">🚪 Logout</a>
    </div>
</body>
</html>


