<?php
require '../db.php'; // Ensure this file establishes $conn (MySQLi connection)
session_start();

// Check if the ID is provided in the URL
if (!isset($_GET['id'])) {
    echo "<p style='color: red;'>No CV ID provided!</p>";
    exit();
}

$id = $_GET['id'];

// Fetch the current CV data
$sql = "SELECT * FROM cvs WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p style='color: red;'>CV not found!</p>";
    exit();
}

$cv = $result->fetch_assoc();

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

    // Prepare SQL statement to update data
    $sql = "UPDATE cvs SET firstname = ?, middlename = ?, lastname = ?, designation = ?, address = ?, email = ?, phoneno = ?, summary = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssi", $firstname, $middlename, $lastname, $designation, $address, $email, $phoneno, $summary, $id);

    if ($stmt->execute()) {
        echo "<p style='color: green;'>CV updated successfully!</p>";
    } else {
        echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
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
    <title>Update CV</title>
    
</head>
<body>
    <h2>Update Your CV</h2>
    <form action="update_cv.php?id=<?php echo $id; ?>" method="POST">
        <label>First Name:</label>
        <input type="text" name="firstname" value="<?php echo htmlspecialchars($cv['firstname']); ?>" required>
        
        <label>Middle Name:</label>
        <input type="text" name="middlename" value="<?php echo htmlspecialchars($cv['middlename']); ?>">
        
        <label>Last Name:</label>
        <input type="text" name="lastname" value="<?php echo htmlspecialchars($cv['lastname']); ?>" required>
        
        <label>Designation:</label>
        <input type="text" name="designation" value="<?php echo htmlspecialchars($cv['designation']); ?>" required>
        
        <label>Address:</label>
        <input type="text" name="address" value="<?php echo htmlspecialchars($cv['address']); ?>" required>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($cv['email']); ?>" required>
        
        <label>Phone No:</label>
        <input type="text" name="phoneno" value="<?php echo htmlspecialchars($cv['phoneno']); ?>" required>
        
        <label>Summary:</label>
        <input type="text" name="summary" value="<?php echo htmlspecialchars($cv['summary']); ?>" required>
        
        <button type="submit">Update CV</button>
    </form>
</body>
</html>