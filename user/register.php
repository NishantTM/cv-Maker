<?php
require_once 'connection.php'; // Include your database connection file
session_start();

// Function to register user
function registerUser($pdo, $name, $email, $password, $mobile, $address) {
    // Validate inputs
    if (empty($name) || empty($email) || empty($password) || empty($mobile) || empty($address)) {
        echo "<script>alert('All fields are required!');</script>";
        return;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!');</script>";
        return;
    }

    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters!');</script>";
        return;
    }

    try {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            echo "<script>alert('Email Address Already Exists!');</script>";
            return;
        }

        // Hash the password before storing it
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Insert the user into the database
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, mobile, address) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $hashedPassword, $mobile, $address])) {
            echo "<script>alert('Registration successful! Redirecting to login...'); window.location.href='index.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error: Could not register user.');</script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Function to log in user
function loginUser($pdo, $email, $password) {
    try {
        // Fetch user by email
        $stmt = $pdo->prepare("SELECT id, name, email, password, mobile, address FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify password
            if (password_verify($password, $row['password'])) {
                session_regenerate_id(true); // Prevent session fixation

                // Store session data
                $_SESSION['id'] = $row['id'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['phone'] = $row['mobile'];
                $_SESSION['address'] = $row['address'];

                // Redirect to home page after successful login
                header("Location: home.php");
                exit();
            } else {
                echo "<script>alert('Incorrect Email or Password.');</script>";
            }
        } else {
            echo "<script>alert('User not found.'); window.location.href='index.php';</script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Handle Signup Request
if (isset($_POST['signUp'])) {
    registerUser($pdo, $_POST['name'], $_POST['email'], $_POST['password'], $_POST['mobile'], $_POST['address']);
}

// Handle Login Request
if (isset($_POST['signIn'])) {
    loginUser($pdo, $_POST['email'], $_POST['password']);
}
?>
