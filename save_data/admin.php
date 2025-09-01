<?php
session_start();
include 'connection.php';

// **Admin credentials**
$admin_username = "admin";
$admin_password = "admin";

// **Admin Login Check**
if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if ($_POST['username'] === $admin_username && $_POST['password'] === $admin_password) {
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin.php");
            exit();
        } else {
            echo "Invalid Admin Credentials";
        }
    }
?>

<!-- Admin Login Form -->
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="logo1.png" />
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
    exit();
}

// **Fetch Login Activity**
$stmt = $pdo->query("SELECT users.username, users.email FROM users");
$logins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Admin Dashboard</h2>
    <a href="logout.php">Logout</a>
    <h3>Recent Logins</h3>
    <table border="1">
        <tr>
            <th>Username</th>
            <th>Email</th>
        </tr>
        <?php foreach ($logins as $login): ?>
        <tr>
            <td><?= htmlspecialchars($login['username']) ?></td>
            <td><?= htmlspecialchars($login['email']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>