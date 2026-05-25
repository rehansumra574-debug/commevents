<?php
include 'db.php';

$events = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM events"));
$registrations = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM registrations"));
$volunteers = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM volunteers"));
$feedback = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM feedback"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CommEvents</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .main {
            margin-left: 250px;
            padding: 20px;
        }

        .topbar {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h2 {
            margin: 0;
            font-size: 40px;
            color: #3498db;
        }

        .card p {
            margin-top: 10px;
            color: #555;
            font-size: 18px;
        }

        .welcome-box {
            background: linear-gradient(135deg, #3498db, #6c5ce7);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .welcome-box h1 {
            margin: 0;
            font-size: 36px;
        }

        .welcome-box p {
            margin-top: 10px;
            font-size: 18px;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="main">

    <div class="welcome-box">
        <h1>Welcome to CommEvents</h1>
        <p>Community Events Management Dashboard</p>
    </div>

    <div class="topbar">
        <h2>Dashboard Overview</h2>
        <p>Manage your events, registrations, volunteers, and feedback easily.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h2><?php echo $events; ?></h2>
            <p>📅 Total Events</p>
        </div>

        <div class="card">
            <h2><?php echo $registrations; ?></h2>
            <p>📝 Registrations</p>
        </div>

        <div class="card">
            <h2><?php echo $volunteers; ?></h2>
            <p>🙋 Volunteers</p>
        </div>

        <div class="card">
            <h2><?php echo $feedback; ?></h2>
            <p>💬 Feedback</p>
            <button onclick="window.location.href='logout.php'">Logout</button>
        </div>

    </div>

</div>

</body>
</html>