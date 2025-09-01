<?php
session_start();
$user_id = $_SESSION['user_id'];?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Maker</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="shortcut icon" href="../logo1.png" />
    <script src="script.js" defer></script>
</head>
<body>
<nav class = "navbar bg-white">
            <div class="container">
                <div class = "navbar-content">
                    <div class = "brand-and-toggler">
                        <a href = "dashboard.php" class = "navbar-brand">
                            <img src = "../logo1.png" alt = "" class = "navbar-brand-icon">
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
        <form action="insert_about.php" method="POST" enctype="multipart/form-data">
            <h3 style="text-align: left;">About</h3>
            <label>First Name: <input type="text" name="firstname" required></label>
            <label>Middle Name: <input type="text" name="middlename"></label>
            <label>Last Name: <input type="text" name="lastname" required></label><br><br>
            <label>Image: <input type="file" name="image" accept="image/*"></label>
            <label>Designation: <input type="text" name="designation" required></label>
            <label>Address: <input type="text" name="address" required></label><br><br>
            <label>Email: <input type="email" name="email" required></label>
            <label>Phone No: <input type="text" name="phone" required></label>
            <label>Summary: <textarea name="summary" required></textarea></label><br><br>
            <button class="about" type="submit">Next</button>
        </form>
        <footer class = "footer bg-dark" style="margin-top:19%; width: 100%; ">
            <div class="container">
                <div class = "footer-content text-center">
                    <p class="fs-15">&copy;Copyright 2024. All Rights Reserved - <span>CV Maker</span></p>
                </div>
            </div>
        </footer>
        <!-- <script>
    document.querySelectorAll("about").forEach(button => {
        button.addEventListener("click", function() {
            let page = this.getAttribute("data-page");
            fetch(page)
                .then(response => response.text())
                .then(html => document.getElementById("content").innerHTML = html);
        });
    });
</script>
 -->

</body>
</html>
