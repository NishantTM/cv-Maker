<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    foreach ($_POST['achievements'] as $ach) {
        $sql = "INSERT INTO achievements (user_id, title, description) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $ach['title'], $ach['description']]);
    }

    header("Location: profile.php");
    exit();
}
?>
