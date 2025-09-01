<?php
session_start();
include 'connection.php'; // Adjust the path as necessary

$sql = "SELECT * FROM cvs";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div>";
        echo "<h3>" . $row['firstname'] . " " . $row['lastname'] . "</h3>";
        echo "<p>Designation: " . $row['designation'] . "</p>";
        echo "<p>Email: " . $row['email'] . "</p>";
        echo "<p>Phone: " . $row['phoneno'] . "</p>";
        // Add other fields as necessary
        echo "<a href='edit_cv.php?id=" . $row['id'] . "'>Edit</a> | ";
        echo "<a href='delete_cv.php?id=" . $row['id'] . "'>Delete</a>";
        echo "</div>";
    }
} else {
    echo "No CVs found.";
}

$conn->close();
?>