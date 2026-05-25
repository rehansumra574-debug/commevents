<?php
include 'db.php';

$message = "";
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");
$volunteers = mysqli_query($conn, "SELECT * FROM volunteers ORDER BY id DESC");

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    $event = $_POST['event'];

    mysqli_query($conn, "INSERT INTO volunteers (name, email, phone, role, event) VALUES ('$name', '$email', '$phone', '$role', '$event')");

    $message = "Thank you, $name! Your volunteer role for $event has been confirmed.";
    $volunteers = mysqli_query($conn, "SELECT * FROM volunteers ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Signup</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        .header {
            background: #1e3c72;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            width: 90%;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .form-grid input,
        .form-grid select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            grid-column: span 2;
            min-height: 100px;
            resize: vertical;
        }

        button {
            background: #1e3c72;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #2a5298;
        }

        .alert {
            background: #2ecc71;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1e3c72;
            color: white;
            padding: 12px;
            text-transform: uppercase;
            font-size: 14px;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        tr:hover {
            background: #f1f5ff;
            transition: 0.3s;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: gray;
        }
    </style>

</head>
<body>

<div class="header">
    Volunteer Sign-up & Availability
</div>

<div class="container">

    <h2>Sign up for a volunteer role</h2>
    <p>Choose a role and confirm your availability for an event.</p>

    <?php if ($message != "") { ?>
        <div class="alert"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">
        <div class="form-grid">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="Event Coordinator">Event Coordinator</option>
                <option value="Registration Assistant">Registration Assistant</option>
                <option value="Setup Crew">Setup Crew</option>
                <option value="Tech Support">Tech Support</option>
                <option value="Usher">Usher</option>
            </select>
            <select name="event" required>
                <option value="">Select Event</option>
                <?php if ($events && mysqli_num_rows($events) > 0) {
                    while ($event = mysqli_fetch_assoc($events)) { ?>
                        <option value="<?php echo $event['event_name']; ?>"><?php echo $event['event_name']; ?></option>
                    <?php }
                } else { ?>
                    <option value="" disabled>No upcoming events</option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" name="submit">Confirm Volunteer Availability</button>
    </form>

    <h2>Volunteer roster</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Event</th>
        </tr>

        <?php if ($volunteers && mysqli_num_rows($volunteers) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($volunteers)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['role']; ?></td>
                    <td><?php echo $row['event']; ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="6" class="empty">No volunteer sign-ups yet</td>
            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
