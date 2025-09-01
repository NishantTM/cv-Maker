<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="shortcut icon" href="logo1.png" />

    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    
    padding: 50px;
}

.profile-container {
    background: white;
    padding: 20px;
    border-radius: 10px;
    width: 300px;
    margin: auto;
    text-align: center;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
}

h2 {
    color: #333;
}

.logout-btn {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 20px;
    background: red;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
.logout-btn:hover {
    background: darkred;
}

        /* General button styling */
        .btn {
            text-decoration: none;
            padding: 10px 15px;
            font-size: 16px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: 0.3s ease;
        }

        /* Update button styling */
        .btn-update {
            background-color: #28a745;
            color: white;
        }
        .btn-update:hover {
            background-color: #218838;
        }

        /* Delete button styling */
        .btn-delete {
            background-color: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
        .navbar{
    height: 80px;
    display: flex;
    align-items: center;
    box-shadow: rgba(0, 0, 0, 0.08) 0px 3px 8px;
    margin-top: 1%;
}
        .container {
            width: 100%;
            max-width: 800px;
            padding: 80px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin-top: 5px;
            background-color: #f4f4f4;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

    </style>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<nav class = "navbar bg-white" style="margin-top: -5px; margin-left: -2%; height:90px; margin-bottom:3%; background-color: white">
            <div class="container"  style="background-color: #f4f4f4;">
                <div class = "navbar-content">
                    <div class = "brand-and-toggler">
                        
                    <a href = "dashboard.php" class = "navbar-brand">
                            <img src = "logo1.png" alt = "" class = "navbar-brand-icon">
                            <span class = "navbar-brand-text" >CV<span>Maker.</span>
                        </a>
                        <a href="templatePage.php" style="margin-right: 70%;">Templates</a>
                        <button type = "button" class = "navbar-toggler-btn">
                        <div class = "bars">
                            <a href="dashboard.php" style="font-size: medium;" class="logout">Back</a>
                            </div>
                        </button>
                        
                    </div>
                </div>
            </div>
        </nav><br><br>
    <div class="profile-container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <br>
        <h2>Your CV</h2>
        <table border="0" style="width: 250px; border: 1px solid black;">
            <th>Resume</th>
            <th>Actions</th>
            <tr>
            <td> Resume1</td>
        <td><br>
        <a href="update.php" class="btn btn-update">Edit</a>
        <a href="delete_cv.php" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete your CV? This action cannot be undone.');">Delete</a><br><br>
        </td>
        </tr>
        </table>
        
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</body>
</html>
