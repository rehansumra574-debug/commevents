<?php
include 'db.php';

$message = "";

if (isset($_POST['add_event'])) {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $capacity = $_POST['capacity'];

    $query = "INSERT INTO events(event_name, description, event_date, location, capacity)
              VALUES('$title', '$description', '$event_date', '$location', '$capacity')";

    if (mysqli_query($conn, $query)) {
        $message = "Event added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event - CommEvents</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            max-width: 700px;
        }

        h1 {
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .message {
            background: #2ecc71;
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            height: 120px;
            resize: none;
        }

        button {
            background: #3498db;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        button:hover {
            background: #2980b9;
        }

        .header-box {
            background: linear-gradient(135deg, #6c5ce7, #3498db);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .header-box h2 {
            margin: 0;
        }

        .header-box p {
            margin-top: 10px;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="main">

    <div class="header-box">
        <h2>📅 Add New Event</h2>
        <p>Create and manage community events easily.</p>
    </div>

    <div class="form-container">

        <h1>Add Event</h1>

        <?php if($message != "") { ?>
            <div class="message">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label>Event Title</label>
            <input type="text" name="title" placeholder="Enter event title" required>

            <label>Description</label>
            <textarea name="description" placeholder="Enter event description"></textarea>

            <label>Event Date</label>
            <input type="date" name="event_date" required>

            <label>Location</label>
            <input type="text" name="location" placeholder="Enter event location">

            <label>Capacity</label>
            <input type="number" name="capacity" placeholder="Enter event capacity" min="1" value="1" required>

            <button type="submit" name="add_event">
                ➕ Add Event
            </button>

        </form>

    </div>

</div>

</body>
</html>