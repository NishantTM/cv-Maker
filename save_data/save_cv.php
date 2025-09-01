<?php
require 'connection.php';

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Insert About Section
        if (isset($_POST['firstname'])) {
            $firstname = trim($_POST['firstname']);
            $middlename = trim($_POST['middlename']);
            $lastname = trim($_POST['lastname']);
            $designation = trim($_POST['designation']);
            $address = trim($_POST['address']);
            $email = trim($_POST['email']);
            $phoneno = trim($_POST['phoneno']);
            $summary = trim($_POST['summary']); // Changed from 'summary' to 'salary'

            $imagePath = ""; // Default empty image path

            // Handling Image Upload
            if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
                $targetDir = "uploads/";
                $imagePath = $targetDir . basename($_FILES["image"]["name"]);
                move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath);
            }

            // ✅ FIXED: Corrected placeholders and removed 'aid' if it's AUTO_INCREMENT
            $stmt = $pdo->prepare("INSERT INTO About (FirstName, MiddleName, LastName, Image, Designation, Address, Email, Phone, Summary) 
                                   VALUES (:FirstName, :MiddleName, :LastName, :Image, :Designation, :Address, :Email, :Phone, :Summary)");

            $stmt->execute([
                ':FirstName' => $firstname,    // ✅ Matching case-sensitive placeholders
                ':MiddleName' => $middlename,
                ':LastName' => $lastname,
                ':Image' => $imagePath,
                ':Designation' => $designation,
                ':Address' => $address,
                ':Email' => $email,
                ':Phone' => $phoneno,
                ':Summary' => $summary // ✅ Corrected from ':summary'
            ]);
        }

        // Insert Achievements
        if (isset($_POST['achieve_title'])) {
            $stmt = $pdo->prepare("INSERT INTO achievements (AchievementID, id, Title, Description	) VALUES (:AchievementID, :id, :title, :description)");
            foreach ($_POST['achieve_title'] as $key => $title) {
                $description = $_POST['achieve_description'][$key];
                $stmt->execute([':AchievementID'=>$:AchievementID,':id'=>$id ':title' => $title, ':description' => $description]);
            }
        }

        // Insert Experience
        if (isset($_POST['exp_title'])) {
            $stmt = $pdo->prepare("INSERT INTO experience (exp_title, exp_organization, exp_location, exp_start_date, exp_end_date, exp_description) 
                                   VALUES (:title, :organization, :location, :start_date, :end_date, :description)");
            foreach ($_POST['exp_title'] as $key => $title) {
                $organization = $_POST['exp_organization'][$key];
                $location = $_POST['exp_location'][$key];
                $start_date = $_POST['exp_start_date'][$key];
                $end_date = $_POST['exp_end_date'][$key];
                $description = $_POST['exp_description'][$key];

                $stmt->execute([
                    ':title' => $title,
                    ':organization' => $organization,
                    ':location' => $location,
                    ':start_date' => $start_date,
                    ':end_date' => $end_date,
                    ':description' => $description
                ]);
            }
        }

        // Insert Education
        if (isset($_POST['edu_school'])) {
            $stmt = $pdo->prepare("INSERT INTO education (edu_school, edu_degree, edu_city, edu_start_date, edu_graduation_date, edu_description) 
                                   VALUES (:school, :degree, :city, :start_date, :graduation_date, :description)");
            foreach ($_POST['edu_school'] as $key => $school) {
                $degree = $_POST['edu_degree'][$key];
                $city = $_POST['edu_city'][$key];
                $start_date = $_POST['edu_start_date'][$key];
                $graduation_date = $_POST['edu_graduation_date'][$key];
                $description = $_POST['edu_description'][$key];

                $stmt->execute([
                    ':school' => $school,
                    ':degree' => $degree,
                    ':city' => $city,
                    ':start_date' => $start_date,
                    ':graduation_date' => $graduation_date,
                    ':description' => $description
                ]);
            }
        }

        // Insert Projects
        if (isset($_POST['proj_title'])) {
            $stmt = $pdo->prepare("INSERT INTO Project (proj_title, proj_link, proj_description) VALUES (:title, :link, :description)");
            foreach ($_POST['proj_title'] as $key => $title) {
                $link = $_POST['proj_link'][$key];
                $description = $_POST['proj_description'][$key];

                $stmt->execute([
                    ':title' => $title,
                    ':link' => $link,
                    ':description' => $description
                ]);
            }
        }

        // Insert Skills
        if (isset($_POST['skill'])) {
            $stmt = $pdo->prepare("INSERT INTO skill (skill) VALUES (:skill)");
            foreach ($_POST['skill'] as $skill) {
                $stmt->execute([':skill' => $skill]);
            }
        }
        echo "<script>window.onload = function() { alert('CV Saved Successfully!'); };</script>";


    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
