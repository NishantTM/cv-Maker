<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    foreach ($_POST['projects'] as $proj) {
        $sql = "INSERT INTO projects (user_id, name, link, description) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $proj['name'], $proj['link'], $proj['description']]);
    }

    header("Location: profile.php");
    exit();
}
?>
