<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM posts WHERE id = $id";
    $conn->query($sql);
}

// After deleting, go back to homepage
header("Location: index.php");
exit();
?>