<?php
include 'db.php';

$message = "";

// GET EVENT ID
$id = $_GET['id'];

// FETCH EVENT DATA
$result = mysqli_query($conn, "SELECT * FROM events WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

// UPDATE EVENT
if(isset($_POST['update_event'])) {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $capacity = $_POST['capacity'];

    $update = "UPDATE events 
               SET 
               event_name='$title',
               description='$description',
               event_date='$event_date',
               location='$location',
               capacity='$capacity'
               WHERE id='$id'";

    if(mysqli_query($conn, $update)) {
        $message = "Event updated successfully!";
        
        // REFRESH DATA
        $result = mysqli_query($conn, "SELECT * FROM events WHERE id='$id'");
        $row = mysqli_fetch_assoc($result);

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
    <title>Edit Event - CommEvents</title>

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

        .header-box {
            background: linear-gradient(135deg, #00b894, #0984e3);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .header-box h2 {
            margin: 0;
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
            background: #0984e3;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        button:hover {
            background: #0652DD;
        }

    </style>

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="main">

    <div class="header-box">
        <h2>✏️ Edit Event</h2>
        <p>Update event information and details.</p>
    </div>

    <div class="form-container">

        <?php if($message != "") { ?>
            <div class="message">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label>Event Title</label>
            <input 
                type="text" 
                name="title" 
                value="<?php echo $row['event_name']; ?>" 
                required
            >

            <label>Description</label>
            <textarea name="description"><?php echo $row['description']; ?></textarea>

            <label>Event Date</label>
            <input 
                type="date" 
                name="event_date" 
                value="<?php echo $row['event_date']; ?>" 
                required
            >

            <label>Location</label>
            <input 
                type="text" 
                name="location" 
                value="<?php echo $row['location']; ?>"
            >

            <label>Capacity</label>
            <input 
                type="number" 
                name="capacity" 
                value="<?php echo isset($row['capacity']) ? $row['capacity'] : '1'; ?>" 
                min="1" 
                required
            >

            <button type="submit" name="update_event">
                💾 Update Event
            </button>

        </form>

    </div>

</div>

</body>
</html>