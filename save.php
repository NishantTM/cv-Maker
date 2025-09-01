<?php
session_start();
include 'connection.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    die("<script>alert('You must be logged in to submit data.'); window.history.back();</script>");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo->beginTransaction(); // Start transaction

        /** ==================== FILE UPLOAD ==================== */
        // $image_path = "";

        // if (!empty($_FILES['image']['name'])) {
        //     $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        //     $image_path = "uploads/" . $image_name;

        //     // Ensure 'uploads' directory exists
        //     if (!is_dir("uploads")) {
        //         mkdir("uploads", 0777, true);
        //     }

        //     // Handle upload errors properly
        //     if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        //         die("<script>alert('File upload error: " . $_FILES['image']['error'] . "'); window.history.back();</script>");
        //     }

        //     // Move file to uploads directory
        //     if (!move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {
        //         die("<script>alert('Image upload failed! Check folder permissions.'); window.history.back();</script>");
        //     }

        //     // Ensure file actually exists at the specified path
        //     if (!file_exists($image_path)) {
        //         die("<script>alert('Error: Image file does not exist after upload!'); window.history.back();</script>");
        //     }
        // } else {
        //     $image_path = ""; // Default to empty if no image is uploaded
        // }
        

        // Insert into the about table
        $stmt = $pdo->prepare("INSERT INTO about (user_id, FirstName, MiddleName, LastName, Designation, Address, Email, Phone, Summary) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $user_id,
            $_POST['firstname'],
            $_POST['middlename'],
            $_POST['lastname'],  // Ensure this path is correct
            $_POST['designation'],
            $_POST['address'],
            $_POST['email'],
            $_POST['phoneno'],
            $_POST['summary']
        ]);



        /** ==================== INSERT INTO EDUCATION TABLE ==================== */
        if (!empty($_POST['edu_school'])) {
            $stmt = $pdo->prepare("INSERT INTO education (user_id, School, Degree, City, StartDate, EndDate, Description) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            for ($i = 0; $i < count($_POST['edu_school']); $i++) {
                $stmt->execute([
                    $user_id,
                    $_POST['edu_school'][$i],
                    $_POST['edu_degree'][$i],
                    $_POST['edu_city'][$i],
                    $_POST['edu_start_date'][$i],
                    $_POST['edu_graduation_date'][$i],
                    $_POST['edu_description'][$i]
                ]);
            }
        }

        /** ==================== INSERT INTO EXPERIENCE TABLE ==================== */
        if (!empty($_POST['exp_title'])) {
            $stmt = $pdo->prepare("INSERT INTO experience (user_id, Title, Company, Location, StartDate, EndDate, Description) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            for ($i = 0; $i < count($_POST['exp_title']); $i++) {
                $stmt->execute([
                    $user_id,
                    $_POST['exp_title'][$i],
                    $_POST['exp_organization'][$i],
                    $_POST['exp_location'][$i],
                    $_POST['exp_start_date'][$i],
                    !empty($_POST['exp_end_date'][$i]) ? $_POST['exp_end_date'][$i] : null,
                    $_POST['exp_description'][$i]
                ]);
            }
        }

        /** ==================== INSERT INTO ACHIEVEMENTS TABLE ==================== */
        if (!empty($_POST['achieve_title'])) {
            $stmt = $pdo->prepare("INSERT INTO achievements (user_id, Title, Description) VALUES (?, ?, ?)");
            for ($i = 0; $i < count($_POST['achieve_title']); $i++) {
                $stmt->execute([
                    $user_id,
                    $_POST['achieve_title'][$i],
                    $_POST['achieve_description'][$i]
                ]);
            }
        }

        /** ==================== INSERT INTO PROJECTS TABLE ==================== */
        if (!empty($_POST['proj_title'])) {
            $stmt = $pdo->prepare("INSERT INTO project (user_id, Name, Link, Description) 
                                   VALUES (?, ?, ?, ?)");
            for ($i = 0; $i < count($_POST['proj_title']); $i++) {
                $stmt->execute([
                    $user_id,
                    $_POST['proj_title'][$i],
                    $_POST['proj_link'][$i],
                    $_POST['proj_description'][$i]
                ]);
            }
        }

        /** ==================== INSERT INTO SKILLS TABLE ==================== */
        if (!empty($_POST['skills'])) {
            $stmt = $pdo->prepare("INSERT INTO skill (user_id, Skill) VALUES (?, ?)");
            for ($i = 0; $i < count($_POST['skills']); $i++) {
                $stmt->execute([$user_id, $_POST['skills'][$i]]);
            }
        }

        $pdo->commit(); // Commit transaction
        echo "<script>alert('CV Saved Successfully!'); window.location.href='templatePage.php';</script>";
    } catch (PDOException $e) {
        $pdo->rollBack();
        die("<script>alert('Database Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>");
    }
}

echo "<script>alert('CV Saved Successfully!'); window.location.href='templatePage.php';</script>";
