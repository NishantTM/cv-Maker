<?php
require '../db.php'; // Ensure this file establishes $conn (MySQLi connection)
session_start();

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
    <style>
        /* General Page Styling */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #6e8efb, #a777e3);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }

        /* Form Container */
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
        }

        .form-container h2 {
            margin-bottom: 20px;
            color: #6e8efb;
        }

        /* Form Fields */
        .form-container label {
            display: block;
            margin: 10px 0 5px;
            text-align: left;
        }

        .form-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        /* Submit Button */
        .form-container button {
            width: 100%;
            padding: 10px;
            background: #6e8efb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            transition: background 0.3s;
        }

        .form-container button:hover {
            background: #5a7ce7;
        }

        /* Responsive Design */
        @media (max-width: 500px) {
            .form-container {
                width: 90%;
            }
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Create Your CV</h2>
        <form action="create_cv.php" method="POST">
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
    </div>

</body>
</html>