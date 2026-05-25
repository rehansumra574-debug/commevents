<?php
$conn = new mysqli("localhost", "root", "", "commevents");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* =========================
   INSERT FEEDBACK
========================= */
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $message = $_POST['message'];
    $rating = $_POST['rating'];

    $sql = "INSERT INTO feedback (name, message, rating)
            VALUES ('$name', '$message', '$rating')";

    if (!$conn->query($sql)) {
        die("Error: " . $conn->error);
    }
}

/* =========================
   GET FEEDBACK
========================= */
$result = $conn->query("SELECT * FROM feedback ORDER BY id DESC");
$summary = $conn->query("SELECT COUNT(*) AS count, AVG(rating) AS average FROM feedback");
$summaryData = $summary ? $summary->fetch_assoc() : ['count' => 0, 'average' => 0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Feedback Page</title>

<style>
body {
    margin: 0;
    font-family: Arial;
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
    width: 80%;
    margin: auto;
    padding: 30px;
}

h1 {
    text-align: center;
}

/* FORM */
form {
    background: rgba(255,255,255,0.1);
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}

input, textarea, select {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border-radius: 5px;
    border: none;
}

button {
    margin-top: 15px;
    padding: 10px;
    width: 100%;
    background: #00c6ff;
    border: none;
    cursor: pointer;
}

/* CARDS */
.card {
    background: rgba(255,255,255,0.1);
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 10px;
}

.stars {
    color: gold;
}
</style>

</head>

<body>

<div class="container">

<h1>💬 Feedback System</h1>

<div style="display:flex; gap:20px; flex-wrap:wrap; margin-bottom:25px;">
    <div style="background:rgba(255,255,255,0.15); padding:20px; border-radius:12px; min-width:180px;">
        <strong>Total feedback</strong>
        <div style="font-size:32px; margin-top:10px;"><?php echo $summaryData['count']; ?></div>
    </div>
    <div style="background:rgba(255,255,255,0.15); padding:20px; border-radius:12px; min-width:180px;">
        <strong>Average rating</strong>
        <div style="font-size:32px; margin-top:10px;"><?php echo $summaryData['count'] > 0 ? number_format($summaryData['average'], 1) : '0.0'; ?> / 5</div>
    </div>
</div>

<!-- FORM -->
<form method="POST">

    <input type="text" name="name" placeholder="Your Name" required>

    <textarea name="message" placeholder="Your Feedback" required></textarea>

    <select name="rating" required>
        <option value="">Select Rating</option>
        <option value="1">1 Star</option>
        <option value="2">2 Stars</option>
        <option value="3">3 Stars</option>
        <option value="4">4 Stars</option>
        <option value="5">5 Stars</option>
    </select>

    <button type="submit" name="submit">Submit Feedback</button>

</form>

<!-- DISPLAY FEEDBACK -->
<?php
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
?>

<div class="card">

    <h3><?= $row['name'] ?></h3>

    <p><?= $row['message'] ?></p>

    <div class="stars">
        <?php
        for ($i = 0; $i < $row['rating']; $i++) {
            echo "★";
        }
        ?>
    </div>

</div>

<?php
    }
} else {
    echo "<p>No feedback found</p>";
}
?>

</div>

</body>
</html>