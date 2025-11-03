<?php
include('db_connect.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM events WHERE id = $id";
    if ($conn->query($query)) {
        header("Location: manage_events.php?msg=deleted");
    } else {
        echo "Error deleting event.";
    }
}
?>
