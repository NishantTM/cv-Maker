<?php
session_start();

// Dummy credentials for demonstration
$valid_username = "user";
$valid_password = "pass";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate credentials
    if ($username === $valid_username && $password === $valid_password) {
        // Set session variable
        $_SESSION['username'] = $username;

        // Redirect to home page
        header("Location: home.php");
        exit();
    } else {
        echo "Invalid username or password.";
    }
}
?>