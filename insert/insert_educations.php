<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    foreach ($_POST['education'] as $edu) {
        $sql = "INSERT INTO education (user_id, school, degree, city, start_date, end_date, description) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $edu['school'], $edu['degree'], $edu['city'], $edu['start_date'], $edu['end_date'], $edu['description']]);
    }

    header("Location: profile.php");
    exit();
}
?>
