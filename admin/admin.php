<?php
session_start();
require '../connection.php';

// Ensure the admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle delete request
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    header("Location: admin.php");
    exit();
}

// Handle update request
if (isset($_POST['update'])) {
    $user_id = $_POST['user_id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    
    // Update user info in the database
    $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE user_id = ?");
    $stmt->execute([$username, $email, $user_id]);

    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <a href="admin_logout.php" class="logout-btn">Logout</a>
        
        <h3>Manage Users</h3>

        <!-- User Table -->
        <table>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td>
                    <!-- Update Button (Modal Trigger) -->
                    <a href="#" onclick="openUpdateForm(<?= $user['user_id'] ?>, '<?= htmlspecialchars($user['username']) ?>', '<?= htmlspecialchars($user['email']) ?>')">Update</a>
                    <!-- Delete Button -->
                    <a href="admin.php?delete=<?= $user['user_id'] ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <!-- Update User Form (Modal) -->
        <div id="updateModal" style="display:none;">
            <h3>Update User</h3>
            <form method="POST">
                <input type="hidden" name="user_id" id="user_id">
                <input type="text" name="username" id="username" placeholder="Username" required>
                <input type="email" name="email" id="email" placeholder="Email" required>
                <button type="submit" name="update">Update User</button>
                <button type="button" onclick="closeUpdateForm()">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        // Open Update Form with pre-filled data
        function openUpdateForm(user_id, username, email) {
            document.getElementById('updateModal').style.display = 'block';
            document.getElementById('user_id').value = user_id;
            document.getElementById('username').value = username;
            document.getElementById('email').value = email;
        }

        // Close Update Form
        function closeUpdateForm() {
            document.getElementById('updateModal').style.display = 'none';
        }
    </script>
</body>
</html>
