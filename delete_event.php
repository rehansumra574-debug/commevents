<?php
include 'db.php';

// CHECK IF ID EXISTS
if(isset($_GET['id'])) {

    $id = $_GET['id'];

    // DELETE QUERY
    $delete = "DELETE FROM events WHERE id='$id'";

    if(mysqli_query($conn, $delete)) {

        // REDIRECT BACK TO EVENTS PAGE
        header("Location: events.php?message=deleted");
        exit();

    } else {

        echo "Error deleting event: " . mysqli_error($conn);

    }

} else {

    echo "Invalid Event ID";

}
?>