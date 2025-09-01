<?php
include 'connection.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    die("You must be logged in.");
}

$user_id = $_SESSION['user_id'];

// Deleting an education record
if (isset($_POST['delete_edu'])) {
    try {
        $edu_id = $_POST['edu_id'];
        $stmt = $pdo->prepare("DELETE FROM education WHERE edu_id = ? AND user_id = ?");
        $stmt->execute([$edu_id, $user_id]);

        echo "Education record deleted!";
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

// Similarly, handle delete for experience, skills, etc.
?>
