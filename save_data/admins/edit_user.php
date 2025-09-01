<?php
require '../connadmin.php'; // Ensure this file establishes the database connection
require '../dataSource.php'; // Include the DataSource class

$database = new DataSource();

if (isset($_GET["userId"])) {
    $sql = "SELECT * FROM users WHERE userId=?";
    $paramType = 'i';
    $paramValue = array($_GET["userId"]);
    $result = $database->select($sql, $paramType, $paramValue);
    $user = $result[0];
}

if (count($_POST) > 0) {
    $sql = "UPDATE users SET signup_name=?, userName=?, firstName=?, lastName=? WHERE userId=?";
    $paramType = 'ssssi';
    $paramValue = array(
        $_POST["signup-name"],
        $_POST["userName"],
        $_POST["firstName"],
        $_POST["lastName"],
        $_GET["userId"]
    );
    $database->execute($sql, $paramType, $paramValue);
    $message = "Record Modified Successfully";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4e54c8, #8f94fb);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }

        .form-container h1 {
            margin-bottom: 20px;
            color: #4e54c8;
        }

        .form-container input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-container input:focus {
            border-color: #4e54c8;
            outline: none;
            box-shadow: 0 0 5px rgba(78, 84, 200, 0.5);
        }

        .form-container button {
            width: 100%;
            padding: 12px;
            background: #4e54c8;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s, transform 0.3s;
        }

        .form-container button:hover {
            background: #3e44a8;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h1>Edit User</h1>
        <?php if(isset($message)) { echo "<p>$message</p>"; } ?>
        <form method="POST">
            <label for="signup-name">Name:</label>
            <input type="text" name="signup-name" value="<?php echo htmlspecialchars($user['signup_name']); ?>" required>
            
            <label for="userName">Username:</label>
            <input type="text" name="userName" value="<?php echo htmlspecialchars($user['userName']); ?>" required>
            
            <label for="firstName">First Name:</label>
            <input type="text" name="firstName" value="<?php echo htmlspecialchars($user['firstName']); ?>" required>
            
            <label for="lastName">Last Name:</label>
            <input type="text" name="lastName" value="<?php echo htmlspecialchars($user['lastName']); ?>" required>
            
            <button type="submit">Update User</button>
        </form>
    </div>

</body>
</html>