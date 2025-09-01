<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    foreach ($_POST['skills'] as $skill) {
        $sql = "INSERT INTO skills (user_id, skill) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $skill]);
    }

    header("Location: profile.php");
    exit();
}
?>
