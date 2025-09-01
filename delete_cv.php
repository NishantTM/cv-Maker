<?php
session_start();
include 'connection.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $pdo->beginTransaction(); // Start transaction

    // Delete records from related tables
    $tables = ['achievements', 'skill', 'project', 'education', 'experience', 'about'];

    foreach ($tables as $table) {
        $stmt = $pdo->prepare("DELETE FROM $table WHERE user_id = ?");
        $stmt->execute([$user_id]);
    }

    $pdo->commit(); // Commit transaction

    // Log out the user after deleting CV
    session_destroy();

    echo "<script>alert('CV deleted successfully!'); window.location.href='index.php';</script>";
} catch (PDOException $e) {
    $pdo->rollBack();
    die("<script>alert('Database Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>");
}
?>
