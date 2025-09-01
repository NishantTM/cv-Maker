<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CV Maker</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <form action="save_cv.php" method="POST" enctype="multipart/form-data">
        <h2>Personal Information</h2>
        <input type="text" name="firstname" placeholder="First Name" required>
        <input type="text" name="middlename" placeholder="Middle Name">
        <input type="text" name="lastname" placeholder="Last Name" required>
        <input type="file" name="image">
        <input type="text" name="designation" placeholder="Designation">
        <textarea name="summary" placeholder="Summary"></textarea>
        
        <h2>Education</h2>
        <input type="text" name="edu_school[]" placeholder="School">
        <input type="text" name="edu_degree[]" placeholder="Degree">
        
        <h2>Experience</h2>
        <input type="text" name="exp_title[]" placeholder="Job Title">
        <input type="text" name="exp_company[]" placeholder="Company">
        
        <button type="submit">Save CV</button>
    </form>
</body>
</html>
