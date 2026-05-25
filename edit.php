<?php
include 'db.php';

$id = $_GET['id'];

// Get existing data
$result = mysqli_query($conn, "SELECT * FROM registrations WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $event = $_POST['event'];

    mysqli_query($conn, "UPDATE registrations SET 
        name='$name',
        email='$email',
        phone='$phone',
        event='$event'
        WHERE id=$id
    ");

    header("Location: volunteers.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Registration</title>
</head>
<body>

<h2>Edit Volunteer</h2>

<form method="POST">
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required><br><br>

    <select name="event">
        <option><?php echo $row['event']; ?></option>
        <option>Community Meeting</option>
        <option>Sports Tournament</option>
        <option>Health Awareness Seminar</option>
        <option>Cleanup Drive</option>
    </select><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>