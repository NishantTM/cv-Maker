<?php
session_start();
include 'connection.php'; // Adjust the path as necessary

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect data from the form
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $designation = $_POST['designation'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $phoneno = $_POST['phoneno'];
    $summary = $_POST['summary'];

    // Prepare SQL statement to insert data
    $sql = "INSERT INTO cvs (firstname, middlename, lastname, designation, address, email, phoneno, summary) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $firstname, $middlename, $lastname, $designation, $address, $email, $phoneno, $summary);

    if ($stmt->execute()) {
        echo "<p style='color: green; text-align: center;'>CV saved successfully!</p>";
    } else {
        echo "<p style='color: red; text-align: center;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create CV</title>
    <link rel="stylesheet" href="style_1.css"> <!-- Include your CSS file -->
</head>
<body>
    <h2>Create Your CV</h2>
    <form action="save_cv.php" method="POST">
        <label>First Name:</label>
        <input type="text" name="firstname" required>
        
        <label>Middle Name:</label>
        <input type="text" name="middlename">
        
        <label>Last Name:</label>
        <input type="text" name="lastname" required>
        
        <label>Designation:</label>
        <input type="text" name="designation" required>
        
        <label>Address:</label>
        <input type="text" name="address" required>
        
        <label>Email:</label>
        <input type="email" name="email" required>
        
        <label>Phone No:</label>
        <input type="text" name="phoneno" required>
        
        <label>Summary:</label>
        <input type="text" name="summary" required>
        
        <button type="submit">Save CV</button>
    </form>
</body>
</html>