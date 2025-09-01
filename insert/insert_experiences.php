<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    foreach ($_POST['experience'] as $exp) {
        $sql = "INSERT INTO experience (user_id, title, company, location, start_date, end_date, description) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $exp['title'], $exp['company'], $exp['location'], $exp['start_date'], $exp['end_date'], $exp['description']]);
    }

    header("Location: profile.php");
    exit();
}
?>
