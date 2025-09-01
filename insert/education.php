<?php
session_start();
$user_id = $_SESSION['user_id'];?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Maker</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
</head>
<body>
<nav class = "navbar bg-white">
            <div class="container">
                <div class = "navbar-content">
                    <div class = "brand-and-toggler">
                        <a href = "dashboard.php" class = "navbar-brand">
                            <img src = "logo1.png" alt = "" class = "navbar-brand-icon">
                            <span class = "navbar-brand-text">CV<span>Maker.</span>
                        </a>
                        <a href="templatePage.php" style="margin-right: 70%;">Templates</a>
                        <button type = "button" class = "navbar-toggler-btn">
                        <div class = "bars">
                            <a href="profile.php" style="font-size: medium;" class="logout">Profile</a>
                            </div>
                        </button>
                       
                    
                    </div>
                </div>
            </div>
        </nav>
    <div class="container">
        <h2>CV Maker</h2>

        <h3>Education</h3>
        <form action="insert_education.php" method="POST">
            <div id="education-fields">
                <div class="education-group">
                    <label>School: <input type="text" name="education[0][school]" required></label>
                    <label>Degree: <input type="text" name="education[0][degree]" required></label>
                    <label>City: <input type="text" name="education[0][city]" required></label>
                    <label>Start Date: <input type="date" name="education[0][start_date]" required></label>
                    <label>End Date: <input type="date" name="education[0][end_date]" required></label>
                    <label>Description: <textarea name="education[0][description]"></textarea></label>
                </div>
            </div>
            <button type="button" onclick="addEducation()">+ Add Education</button>
            <button type="submit">Next</button>
        </form>
    </div>
        
    </body>
    </html>