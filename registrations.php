<?php
include 'db.php';

$message = "";
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $event = $_POST['event'];

    mysqli_query($conn, "INSERT INTO registrations (name, email, phone, event, event_name)
    VALUES ('$name', '$email', '$phone', '$event', '$event')");

    $message = "Registration successful! You are registered for $event.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
        }

        .container {
            background: #fff;
            padding: 30px;
            width: 380px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #1e3c72;
            margin-bottom: 20px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2a5298;
            box-shadow: 0 0 5px rgba(42,82,152,0.4);
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background: #1e3c72;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #2a5298;
        }

        .footer-text {
            text-align: center;
            font-size: 12px;
            margin-top: 15px;
            color: gray;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>Event Registration</h2>

    <?php if ($message != "") { ?>
        <div style="background:#2ecc71;color:white;padding:12px;border-radius:8px;margin-bottom:20px;">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="text" name="phone" placeholder="Phone Number" required>

        <select name="event" required>
            <option value="">Select Event</option>
            <?php if ($events && mysqli_num_rows($events) > 0) {
                while ($eventRow = mysqli_fetch_assoc($events)) { ?>
                    <option value="<?php echo $eventRow['event_name']; ?>"><?php echo $eventRow['event_name']; ?></option>
                <?php }
            } else { ?>
                <option value="" disabled>No upcoming events</option>
            <?php } ?>
        <button type="submit" name="submit">Register Now</button>

    </form>

    <div class="footer-text">
        Powered by Event Management System
    </div>

</div>

</body>
</html>