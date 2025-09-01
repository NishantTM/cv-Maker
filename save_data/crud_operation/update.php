// update.php
session_start();
include 'connection.php';

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update about section
    $stmt = $pdo->prepare("UPDATE about SET FirstName = ?, MiddleName = ?, LastName = ?, Designation = ?, Address = ?, Email = ?, Phone = ?, Summary = ? WHERE user_id = ?");
    $stmt->execute([
        $_POST['firstname'], $_POST['middlename'], $_POST['lastname'],
        $_POST['designation'], $_POST['address'], $_POST['email'],
        $_POST['phoneno'], $_POST['summary'], $user_id
    ]);

    // Similar update queries for education, experience, etc.

    echo "<script>alert('CV Updated Successfully!'); window.location.href='profile.php';</script>";
}

// Fetch current data to pre-fill the form
$stmt = $pdo->prepare("SELECT * FROM about WHERE user_id = ?");
$stmt->execute([$user_id]);
$about = $stmt->fetch(PDO::FETCH_ASSOC);

// Display the form with current data
?>
<form action="update.php" method="post">
    <input type="text" name="firstname" value="<?php echo $about['FirstName']; ?>">
    <input type="text" name="lastname" value="<?php echo $about['LastName']; ?>">
    <!-- Add other fields similarly -->
    <button type="submit">Update</button>
</form>