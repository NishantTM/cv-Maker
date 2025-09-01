<?php
session_start();
include '../connection.php';

// **Hardcoded Admin Credentials (for demo purposes, but in real production, use a database)**
$admin_username = "admin";
$admin_password_hash = password_hash("admin", PASSWORD_DEFAULT); // Admin password hash (replace this in real app)

// **Admin Login Check**
if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if ($_POST['username'] === $admin_username && password_verify($_POST['password'], $admin_password_hash)) {
            $_SESSION['admin_logged_in'] = true; // Set session for admin
            header("Location: admin_dashboard.php"); // Redirect to dashboard
            exit();
        } else {
            echo "<script>alert('Invalid Admin Credentials');</script>"; // Error message
        }
    }
    // Admin Login Form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <title>Admin Login</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <form method="POST">
            <h2>Admin Login</h2>
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
    </body>
    </html>
    <?php
    exit(); // Stop further execution if not logged in
}
?>
