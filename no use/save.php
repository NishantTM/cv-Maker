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

        /** ==================== INSERT INTO ABOUT TABLE ==================== */
        $about_id = insertIntoAbout($pdo, $_POST, $_FILES);

        /** ==================== INSERT INTO EDUCATION TABLE ==================== */
        if (!empty($_POST['edu_school'])) {
            insertIntoEducation($pdo, $user_id, $_POST);
        }

        /** ==================== INSERT INTO EXPERIENCE TABLE ==================== */
        if (!empty($_POST['exp_title'])) {
            insertIntoExperience($pdo, $user_id, $_POST);
        }

        /** ==================== INSERT INTO ACHIEVEMENTS TABLE ==================== */
        if (!empty($_POST['achieve_title'])) {
            insertIntoAchievements($pdo, $user_id, $_POST);
        }

        /** ==================== INSERT INTO PROJECTS TABLE ==================== */
        if (!empty($_POST['proj_title'])) {
            insertIntoProjects($pdo, $user_id, $_POST);
        }

        /** ==================== INSERT INTO SKILLS TABLE ==================== */
        if (!empty($_POST['skill'])) {
            insertIntoSkills($pdo, $user_id, $_POST);
        }

        $pdo->commit(); // Commit transaction
        echo "<script>alert('CV Saved Successfully!'); window.location.href='profile.php';</script>";

    } catch (PDOException $e) {
        $pdo->rollBack();
        die("<script>alert('Database Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>");
    }
}

function insertIntoAbout($pdo, $data, $files)
{
    $image_path = "";
    if (!empty($files['image']['name'])) {
        $image_name = time() . "_" . basename($files["image"]["name"]);
        $image_path = "uploads/" . $image_name;

        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        if (!move_uploaded_file($files["image"]["tmp_name"], $image_path)) {
            die("<script>alert('Image upload failed!'); window.history.back();</script>");
        }
    }
    $stmt = $pdo->prepare("INSERT INTO about (FirstName, MiddleName, LastName, Image, Designation, Address, Email, Phone, Summary) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['firstname'],
        $data['middlename'],
        $data['lastname'],
        $image_path,
        $data['designation'],
        $data['address'],
        $data['email'],
        $data['phoneno'],
        $data['summary']
    ]);

    return $pdo->lastInsertId();
}
function insertIntoEducation($pdo, $uid, $data)
{
    $stmt = $pdo->prepare("INSERT INTO education (user_id, School, Degree, City, StartDate, EndDate, Description) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
    for ($i = 0; $i < count($data['edu_school']); $i++) {
        $stmt->execute([
            $uid,
            $data['edu_school'][$i],
            $data['edu_degree'][$i],
            $data['edu_city'][$i],
            $data['edu_start_date'][$i],
            $data['edu_graduation_date'][$i],
            $data['edu_description'][$i]
        ]);
    }
}
function insertIntoExperience($pdo, $uid, $data)
{
    $stmt = $pdo->prepare("INSERT INTO experience (user_id, Title, Company, Location, StartDate, EndDate, Description) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
    for ($i = 0; $i < count($data['exp_title']); $i++) {
        $stmt->execute([
            $uid,
            $data['exp_title'][$i],
            $data['exp_organization'][$i],
            $data['exp_location'][$i],
            $data['exp_start_date'][$i],
            !empty($data['exp_end_date'][$i]) ? $data['exp_end_date'][$i] : null,
            $data['exp_description'][$i]
        ]);
    }
}
function insertIntoAchievements($pdo, $uid, $data)
{
    $stmt = $pdo->prepare("INSERT INTO achievements (ach_id, Title, Description) VALUES (?, ?, ?)");
    for ($i = 0; $i < count($data['achieve_title']); $i++) {
        $stmt->execute([
            $uid,
            $data['achieve_title'][$i],
            $data['achieve_description'][$i]
        ]);
    }
}
function insertIntoProjects($pdo, $user_id, $data)
{
    $stmt = $pdo->prepare("INSERT INTO Project (id, Name, Link, Description) VALUES (?, ?, ?, ?)");

    foreach ($data['proj_title'] as $key => $title) {
        if (!empty($title)) {  // Ensure title is not empty
            $stmt->execute([
                $user_id,  // Pass user_id to link the project with the user
                $title,
                $data['proj_link'][$key] ?? null,
                $data['proj_description'][$key] ?? null
            ]);
        }
    }
}


// function insertIntoSkills($pdo, $user_id, $data)
// {
//     $stmt = $pdo->prepare("INSERT INTO skill (user_id, Skill) VALUES (?, ?)");

//     foreach ($data['skill'] as $skill) {
//         if (!empty($skill)) { // Ensure skill is not empty
//             $stmt->execute([$user_id, $skill]);
//         }
//     }
// }


?>