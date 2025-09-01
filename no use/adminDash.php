<?php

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