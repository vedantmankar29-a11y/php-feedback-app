<?php
// delete.php
include "config.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Secure the ID

    // DELETE Query [cite: 188]
    $sql = "DELETE FROM feedback WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php"); // Redirect back to main page
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>