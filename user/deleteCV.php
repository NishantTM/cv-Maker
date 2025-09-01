<?php
session_start();
include 'connection.php';

$user_id = $_SESSION['user_id'];

try {
    if (isset($_POST['delete_about'])) {
        // **Delete Image File Before Deleting the Record**
        $sql = "SELECT image FROM about WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && file_exists("uploads/" . $row['image'])) {
            unlink("uploads/" . $row['image']); // Delete the file from server
        }

        // **Delete About Section**
        $sql = "DELETE FROM about WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
    }

    // **Delete Record from Multiple Sections**
    $tables = ['achievements', 'experience', 'education', 'project', 'skill'];

    foreach ($tables as $table) {
        if (isset($_POST["delete_$table"])) {
            $record_id = $_POST["record_id"][$table] ?? null;
            if ($record_id) {
                $sql = "DELETE FROM $table WHERE id = ? AND user_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$record_id, $user_id]);
            }
        }
    }

    header("Location: profile.php");
    exit();
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
