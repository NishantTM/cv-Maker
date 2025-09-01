
<?php
session_start();
include '../connection.php'; // Include your database connection file

// Check if the user is logged in
// if (!isset($_SESSION['user_id'])) {
//     die("<script>alert('You must be logged in to submit data.'); window.history.back();</script>");
// }

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo->beginTransaction(); // Start transaction

        /** ==================== INSERT INTO ABOUT TABLE ==================== */
        $image_path = "";
        if (!empty($_FILES['image']['name'])) {
            $image_name = time() . "_" . basename($_FILES["image"]["name"]);
            $image_path = "uploads/" . $image_name;

            if (!is_dir("uploads")) {
                mkdir("uploads", 0777, true);
            }

            if (!move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {
                die("<script>alert('Image upload failed!'); window.history.back();</script>");
            }
        }

        $stmt = $pdo->prepare("INSERT INTO about (aid, FirstName, MiddleName, LastName, Image, Designation, Address, Email, Phone, Summary) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $user_id, $_POST['firstname'], $_POST['middlename'], $_POST['lastname'],
            $image_path, $_POST['designation'], $_POST['address'],
            $_POST['email'], $_POST['phoneno'], $_POST['summary']
        ]);

        $pdo->commit(); // Commit transaction
        echo "<script>alert('CV Created Successfully!'); window.location.href='profile.php';</script>";

    } catch (PDOException $e) {
        $pdo->rollBack();
        die("<script>alert('Database Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create CV</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Create Your CV</h1>
    <form action="create.php" method="post" enctype="multipart/form-data">
        <label for="firstname">First Name:</label>
        <input type="text" name="firstname" required>

        <label for="middlename">Middle Name (optional):</label>
        <input type="text" name="middlename">

        <label for="lastname">Last Name:</label>
        <input type="text" name="lastname" required>

        <label for="image">Your Image:</label>
        <input type="file" name="image" accept="image/*">

        <label for="designation">Designation:</label>
        <input type="text" name="designation" required>

        <label for="address">Address:</label>
        <input type="text" name="address" required>

        <label for="email">Email:</label>
        <input type="email" name="email" required>

        <label for="phoneno">Phone No:</label>
        <input type="text" name="phoneno" required>

        <label for="summary">Summary:</label>
        <textarea name="summary" required></textarea>

        <button type="submit" name="create_cv">Create CV</button>
    </form>
</body>
</html>
