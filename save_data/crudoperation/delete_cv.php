<?php
require '../db.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare SQL statement to delete data
    $sql = "DELETE FROM cvs WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<p style='color: green;'>CV deleted successfully!</p>";
    } else {
        echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<p style='color: red;'>No CV ID provided!</p>";
}
?>