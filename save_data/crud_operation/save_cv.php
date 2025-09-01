<?php
session_start();
include '../connection.php';

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO about (user_id, firstname, middlename, lastname, designation, summary) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $_POST['firstname'], $_POST['middlename'], $_POST['lastname'], $_POST['designation'], $_POST['summary']]);

        $pdo->commit();
        echo "<script>alert('CV Saved Successfully!'); window.location.href='profile.php';</script>";

    } catch (PDOException $e) {
        $pdo->rollBack();
        die("<script>alert('Database Error: " . addslashes($e->getMessage()) . "');</script>");
    }
}
?>
