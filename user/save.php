<?php
session_start();
include 'connection.php';

// Check if the user is logged in
// if (!isset($_SESSION['user_id'])) {
//     die("<script>alert('You must be logged in to submit data.'); window.history.back();</script>");
// }

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // print_r();

    try {
        $pdo->beginTransaction(); // Start transaction

        /** ==================== INSERT INTO ABOUT TABLE ==================== */
        $image_path = "";
        if (!empty($_FILES['image']['name'])) {
            $image_name = time() . "_" . basename($_FILES["image"]["name"]);
            $image_path = "uploads/" . $image_name;

            if (!is_dir("uploads")) {
                mkdir("uploads", 0777, true);
            }

            if (!move_uploaded_file($_FILES["image"]["tmp_name"], $image_path)) {
                die("<script>alert('Image upload failed!'); window.history.back();</script>");
            }
        }

        $stmt = $pdo->prepare("INSERT INTO about (FirstName, MiddleName, LastName, Image, Designation, Address, Email, Phone, Summary) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['firstname'], $_POST['middlename'], $_POST['lastname'],
            $image_path, $_POST['designation'], $_POST['address'],
            $_POST['email'], $_POST['phoneno'], $_POST['summary']
        ]);

        /** ==================== INSERT INTO EDUCATION TABLE ==================== */
        if (!empty($_POST['edu_school'])) {
            $stmt = $pdo->prepare("INSERT INTO education (user_id, School, Degree, City, StartDate, EndDate, Description) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            for ($i = 0; $i < count($_POST['edu_school']); $i++) {
                $stmt->execute([
                    $user_id, $_POST['edu_school'][$i], $_POST['edu_degree'][$i],
                    $_POST['edu_city'][$i], $_POST['edu_start_date'][$i],
                    $_POST['edu_graduation_date'][$i], $_POST['edu_description'][$i]
                ]);
            }
        }

        /** ==================== INSERT INTO EXPERIENCE TABLE ==================== */
        if (!empty($_POST['exp_title'])) {
            $stmt = $pdo->prepare("INSERT INTO experience (user_id, Title, Company, Location, StartDate, EndDate, Description) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            for ($i = 0; $i < count($_POST['exp_title']); $i++) {
                $stmt->execute([
                    $user_id, $_POST['exp_title'][$i], $_POST['exp_organization'][$i],
                    $_POST['exp_location'][$i], $_POST['exp_start_date'][$i],
                    !empty($_POST['exp_end_date'][$i]) ? $_POST['exp_end_date'][$i] : null,
                    $_POST['exp_description'][$i]
                ]);
            }
        }

        /** ==================== INSERT INTO ACHIEVEMENTS TABLE ==================== */
        if (!empty($_POST['achieve_title'])) {
            $stmt = $pdo->prepare("INSERT INTO achievements (ach_id, Title, Description) VALUES (?, ?, ?)");
            for ($i = 0; $i < count($_POST['achieve_title']); $i++) {
                $stmt->execute([
                    $user_id, $_POST['achieve_title'][$i], $_POST['achieve_description'][$i]
                ]);
            }
        }

        /** ==================== INSERT INTO PROJECTS TABLE ==================== */
        if (!empty($_POST['proj_title'])) {
            $stmt = $pdo->prepare("INSERT INTO project (user_id, Name, Link, Description) 
                                   VALUES (?, ?, ?, ?)");
            for ($i = 0; $i < count($_POST['proj_title']); $i++) {
                $stmt->execute([
                    $user_id, $_POST['proj_title'][$i], $_POST['proj_link'][$i], $_POST['proj_description'][$i]
                ]);
            }
        }

        /** ==================== INSERT INTO SKILLS TABLE ==================== */
        if (!empty($_POST['skill'])) {
            $stmt = $pdo->prepare("INSERT INTO skills (user_id, skill) VALUES (?, ?)");
            for ($i = 0; $i < count($_POST['skill']); $i++) {
                $stmt->execute([$user_id, $_POST['skill'][$i]]);
            }
        }

        $pdo->commit(); // Commit transaction
        echo "<script>alert('CV Saved Successfully!'); window.location.href='profile.php';</script>";

    } catch (PDOException $e) {
        $pdo->rollBack();
        die("<script>alert('Database Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>");
    }
}
?>
