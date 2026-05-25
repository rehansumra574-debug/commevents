<?php
$conn = new mysqli("localhost", "root", "", "commevents");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* DELETE FUNCTION */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $conn->query("DELETE FROM events WHERE id=$id");

    header("Location: events.php");
    exit();
}

/* GET EVENTS */
$result = $conn->query("SELECT * FROM events");

if (!$result) {
    die("Query Failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Events List</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(-45deg, #141e30, #243b55, #0f2027, #1c92d2);
    background-size: 400% 400%;
    animation: bg 10s ease infinite;
    color: white;
}

@keyframes bg {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

.container {
    width: 90%;
    margin: auto;
    padding: 30px;
}

h1 {
    text-align: center;
    font-size: 40px;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 12px;
    text-align: center;
}

th {
    background: rgba(0,0,0,0.5);
}

tr:hover {
    background: rgba(255,255,255,0.15);
}

/* Buttons */
.edit-btn {
    background: #3498db;
    color: white;
    padding: 6px 12px;
    text-decoration: none;
    border-radius: 5px;
    margin-right: 6px;
}

.delete-btn {
    background: #e74c3c;
    color: white;
    padding: 6px 12px;
    text-decoration: none;
    border-radius: 5px;
}
</style>

</head>

<body>

<div class="container">

<h1>📅 Event List</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Event Name</th>
        <th>Description</th>
        <th>Date</th>
        <th>Location</th>
        <th>Capacity</th>
        <th>Actions</th>
    </tr>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['event_name'] ?></td>
    <td><?= $row['description'] ?></td>
    <td><?= $row['event_date'] ?></td>
    <td><?= $row['location'] ?></td>
    <td><?= isset($row['capacity']) ? $row['capacity'] : 'N/A' ?></td>

    <!-- ACTIONS (EDIT + DELETE SIDE BY SIDE) -->
    <td>

        <!-- EDIT BUTTON -->
        <a href="edit_event.php?id=<?= $row['id'] ?>" class="edit-btn">
            Edit
        </a>

        <!-- DELETE BUTTON -->
        <a href="events.php?delete=<?= $row['id'] ?>"
           onclick="return confirm('Are you sure you want to delete this event?')"
           class="delete-btn">
            Delete
        </a>

    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>