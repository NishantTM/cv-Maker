<?php
session_start();
include '../connection.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// **Fetch Users Who Created a Resume**
$stmt = $pdo->prepare("SELECT u.username, u.email, a.Designation, a.Phone FROM users u JOIN about a ON u.user_id = a.user_id");
$stmt->execute();
$logins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #34495e;
            color: white;
            text-align: center;
        }
        h2 {
            margin-top: 20px;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            color: black;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
        }
        th {
            background: #2980b9;
            color: white;
        }
        .logout-btn {
            padding: 10px 20px;
            background: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .logout-btn:hover {
            background: darkred;
        }
    </style>
</head>
<body>
    <h2>Admin Dashboard</h2>
    <a href="admin_logout.php" class="logout-btn">Logout</a>
    <h3>Users Who Created a Resume</h3>
    <table>
        <tr>
            <th>Username</th>
            <th>Email</th>
            <th>Designation</th>
            <th>Phone</th>
        </tr>
        <?php foreach ($logins as $login): ?>
        <tr>
            <td><?= htmlspecialchars($login['username']) ?></td>
            <td><?= htmlspecialchars($login['email']) ?></td>
            <td><?= htmlspecialchars($login['Designation']) ?></td>
            <td><?= htmlspecialchars($login['Phone']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
