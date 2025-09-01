// delete.php
session_start();
include 'connection.php';

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete from about table
    
    $stmt = $pdo->prepare("DELETE FROM about WHERE user_id = ? AND id = ?");
    $stmt->execute([$user_id, $id]);

    // Similar delete queries for education, experience, etc.

    echo "<script>alert('Record Deleted Successfully!'); window.location.href='profile.php';</script>";
}