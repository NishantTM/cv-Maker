<?php
session_start();

// // Check if the user is logged in
// if (!isset($_SESSION['username'])) {
//     header("Location: login.php");
//     exit();
// }
// ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Templates</title>
    <style>
        /* Reset Styles /
        / * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        } */

        /* Navbar Styles /
        / 



.navbar-brand{
    display: flex;
    align-items: center;
    justify-content: flex-start;
    font-size: 1.8rem;
}
.navbar-brand-text{
    color: var(--clr-dark);
    font-weight: 600;
}
.navbar-brand-text span{
    color: var(--clr-blue);
}
.navbar-brand-icon{
    width: 25px;
    margin-right: 6px;
    opacity: 0.8;
} */

/* .brand-and-toggler{
    display: flex;
    align-items: center;
    justify-content: space-between;
} */

        /* Page Layout /
        / body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
            margin: 0;
        } */

        .navbar{
    height: 80px;
    display: flex;
    align-items: center;
    box-shadow: rgba(0, 0, 0, 0.08) 0px 3px 8px;
    margin-top: 5%;
}
        .container {
            width: 100%;
            max-width: 800px;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            /* background: white; */
            margin-top: 30px;
            margin-bottom: 100px;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .image-block {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            margin: 10px 0;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
            text-decoration: none;
            color: black;
        }

        .image-block:hover {
            transform: scale(1.02);
            background-color: #f8f9fa;
        }

        .image-block img {
            width: 150px;
            height: auto;
            border-radius: 5px;
        }

        .image-text {
            flex: 1;
            margin-left: 15px;
            text-align: left;
        }

        .image-text h3 {
            margin: 0;
            font-size: 18px;
        }

        .image-text p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #555;
        }

        .disabled {
            pointer-events: none;
            opacity: 0.7;
        }
    </style>
    <link rel="stylesheet" href="styles.css">
 <link rel="shortcut icon" href="logo1.png" />
</head>
<body style="background-color: white;">
<nav class = "navbar bg-white" style="width:100%; margin-top: -10px; margin-left: -2%; height:90px; margin-bottom:-3%" >
            <div class="container">
                <div class = "navbar-content">
                    <div class = "brand-and-toggler">
                        
                    <a href = "dashboard.php" class = "navbar-brand">
                            <img src = "logo1.png" alt = "" class = "navbar-brand-icon">
                            <span class = "navbar-brand-text">CV<span>Maker.</span>
                        </a>
                        
                    </div>
                </div>
            </div>
        </nav>

        <div class="container" style="height: 250px; margin-top: 3%;">
        <h1>Templates</h1>

        <?php


        $images = [
            ["src" => "images\sample1.jpeg", "title" => "Template 1", "description" => "Minimal Design", "url" => "preview1.php", "clickable" => true],
            ["src" => "images\sample2.jpeg", "title" => "Template 2", "description" => "Simple Design", "url" => "preview2.php", "clickable" => true],
            // ["src" => "", "title" => "Template 3", "description" => "Coming Soon...", "url" => "#", "clickable" => false],
        ];

        foreach ($images as $image) {
            if ($image["clickable"]) {
                echo '<a href="' . $image["url"] . '" class="image-block">';
            } else {
                echo '<div class="image-block disabled">';
            }
            
            echo '<img src="' . $image["src"] . '" alt="' . $image["title"] . '">';
            echo '<div class="image-text">';
            echo '<h3>' . $image["title"] . '</h3>';
            echo '<p>' . $image["description"] . '</p>';
            echo '</div>';
            
            if ($image["clickable"]) {
                echo '</a>';
            } else {
                echo '</div>';
            }
        }
        ?>

    </div>

        <footer class = "footer bg-dark" style="margin-top: 12%;">
            <div class="container" >
                <div class = "footer-content text-center">
                    <p class="fs-15">&copy;Copyright 2024. All Rights Reserved - <span>CV Maker</span></p>
                </div>
            </div>
        </footer>
  
</body>
</html>

