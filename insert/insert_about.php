<?php
session_start();
include '../connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id']; // Ensure user is logged in
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $designation = $_POST['designation'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $summary = $_POST['summary'];

    // Handling Image Upload
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_path = "uploads/" . basename($image);
    move_uploaded_file($image_tmp, $image_path);

    $sql = "INSERT INTO about (id, firstName, middleName, lastName, image, designation, address, email, phone, summary) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            firstname = VALUES(firstname), middlename = VALUES(middlename), lastname = VALUES(lastname), 
            image = VALUES(image), designation = VALUES(designation), address = VALUES(address), 
            email = VALUES(email), phone = VALUES(phone), summary = VALUES(summary)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $firstname, $middlename, $lastname, $image_path, $designation, $address, $email, $phone, $summary]);

    header("Location: education.php");
    exit();
}
?>
