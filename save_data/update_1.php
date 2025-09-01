<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

include 'connection.php';
$user_id = $_SESSION['user_id']; // Assuming the user_id is stored in the session

// Fetch current CV data from the database
$stmt = $pdo->prepare("SELECT * FROM about WHERE user_id = ?");
$stmt->execute([$user_id]);
$currentData = $stmt->fetch(PDO::FETCH_ASSOC);

// If no data found, redirect to profile page
if (!$currentData) {
    header("Location: profile.php");
    exit();
}

// Fetch achievements, skills, projects, education, and experience
$achievements = $pdo->prepare("SELECT * FROM achievements WHERE user_id = ?");
$achievements->execute([$user_id]);
$achievementData = $achievements->fetchAll(PDO::FETCH_ASSOC);

$skills = $pdo->prepare("SELECT * FROM skill WHERE user_id = ?");
$skills->execute([$user_id]);
$skillData = $skills->fetchAll(PDO::FETCH_ASSOC);

$projects = $pdo->prepare("SELECT * FROM project WHERE user_id = ?");
$projects->execute([$user_id]);
$projectData = $projects->fetchAll(PDO::FETCH_ASSOC);

$education = $pdo->prepare("SELECT * FROM education WHERE user_id = ?");
$education->execute([$user_id]);
$educationData = $education->fetchAll(PDO::FETCH_ASSOC);

$experience = $pdo->prepare("SELECT * FROM experience WHERE user_id = ?");
$experience->execute([$user_id]);
$experienceData = $experience->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo->beginTransaction(); // Start transaction

        // Process the image upload
        $image_path = $currentData['Image']; // Keep the old image by default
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

        // Update about table
        $stmt = $pdo->prepare("UPDATE about SET FirstName = ?, MiddleName = ?, LastName = ?, Image = ?, Designation = ?, Address = ?, Email = ?, Phone = ?, Summary = ? WHERE user_id = ?");
        $stmt->execute([
            $_POST['firstname'],
            $_POST['middlename'],
            $_POST['lastname'],
            $image_path,
            $_POST['designation'],
            $_POST['address'],
            $_POST['email'],
            $_POST['phoneno'],
            $_POST['summary'],
            $user_id
        ]);

        // Update achievements
        if (!empty($_POST['achieve_title'])) {
            // Delete existing achievements
            $stmt = $pdo->prepare("DELETE FROM achievements WHERE user_id = ?");
            $stmt->execute([$user_id]);

            // Insert updated achievements
            $stmt = $pdo->prepare("INSERT INTO achievements (user_id, Title, Description) VALUES (?, ?, ?)");
            for ($i = 0; $i < count($_POST['achieve_title']); $i++) {
                $stmt->execute([
                    $user_id,
                    $_POST['achieve_title'][$i],
                    $_POST['achieve_description'][$i]
                ]);
            }
        }

        // Update skills
        if (!empty($_POST['skills'])) {
            // Delete existing skills
            $stmt = $pdo->prepare("DELETE FROM skill WHERE user_id = ?");
            $stmt->execute([$user_id]);

            // Insert updated skills
            $stmt = $pdo->prepare("INSERT INTO skill (user_id, Skill, Description) VALUES (?, ?, ?)");
            for ($i = 0; $i < count($_POST['skills']); $i++) {
                $stmt->execute([
                    $user_id,
                    $_POST['skills'][$i],
                    $_POST['skill_description'][$i]
                ]);
            }
        }

        // Update projects
        if (!empty($_POST['proj_title'])) {
            // Delete existing projects
            $stmt = $pdo->prepare("DELETE FROM project WHERE user_id = ?");
            $stmt->execute([$user_id]);

            // Insert updated projects
            $stmt = $pdo->prepare("INSERT INTO project (user_id, Name, Link, Description) VALUES (?, ?, ?, ?)");
            for ($i = 0; $i < count($_POST['proj_title']); $i++) {
                $stmt->execute([
                    $user_id,
                    $_POST['proj_title'][$i],
                    $_POST['proj_link'][$i],
                    $_POST['proj_description'][$i]
                ]);
            }
        }

        // Update education
        if (!empty($_POST['edu_school'])) {
            // Delete existing education records
            $stmt = $pdo->prepare("DELETE FROM education WHERE user_id = ?");
            $stmt->execute([$user_id]);

            // Insert updated education records
            $stmt = $pdo->prepare("INSERT INTO education (user_id, School, Degree, City, StartDate, EndDate, Description) VALUES (?, ?, ?, ?, ?, ?, ?)");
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

        // Update experience
        if (!empty($_POST['exp_title'])) {
            // Delete existing experience records
            $stmt = $pdo->prepare("DELETE FROM experience WHERE user_id = ?");
            $stmt->execute([$user_id]);

            // Insert updated experience records
            $stmt = $pdo->prepare("INSERT INTO experience (user_id, Title, Company, Location, StartDate, EndDate, Description) VALUES (?, ?, ?, ?, ?, ?, ?)");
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

        $pdo->commit(); // Commit transaction
        echo "<script>alert('CV Updated Successfully!'); window.location.href='profile.php';</script>";
    } catch (PDOException $e) {
        $pdo->rollBack();
        die("<script>alert('Database Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>");
    }
}

// Validate a date of the experience
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    foreach ($_POST['edu_start_date'] as $key => $startDate) {
        $endDate = $_POST['edu_end_date'][$key];

        if (empty($startDate) || empty($endDate)) {
            $errors[] = "Both Start Date and Graduation Date are required.";
        } elseif (strtotime($endDate) < strtotime($startDate)) {
            $errors[] = "Graduation Date must be after or equal to Start Date.";
        }
    }

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
    } else {
      
    }

}


?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Resume Page</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- custom css -->
        <link rel="stylesheet" href="styles.css">
        <link rel="shortcut icon" href="logo1.png" />

<style>
    .save-btn {
        background-color: #28a745; /* Green color */
        color: white;
        font-size: 14px;
        margin: 2% 0 0 4%;
        font-weight: bold;
        padding: 15px 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease-in-out;
    }

    .save-btn:hover {
        background-color: #218838; /* Darker green */
    }

    .save-btn:active {
        background-color:rgb(29, 109, 48); /* Even darker green when clicked */
    }
</style>

    </head>
    <body>
        <nav class = "navbar bg-white">
            <div class="container">
                <div class = "navbar-content">
                    <div class = "brand-and-toggler">
                        <a href = "home.php" class = "navbar-brand">
                            <img src = "logo1.png" alt = "" class = "navbar-brand-icon">
                            <span class = "navbar-brand-text">CV<span>Maker.</span>
                        </a>
                        <button type = "button" class = "navbar-toggler-btn">
                            <div class = "bars">
                                <div class = "bar"></div>
                                <div class = "bar"></div>
                                <div class = "bar"></div>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <section id = "about-sc" class = "about-section" style="margin-top: -6%;">
            <div class = "container">
                <div class = "about-cnt">
                    <form action="update.php" class="cv-form" id = "cv-form">
                        <div class = "cv-form-blk">
                            <div class = "cv-form-row-title">
                                <h3>about section</h3>
                            </div>
                            <div class = "cv-form-row cv-form-row-about">
                                <div class = "cols-3">
                                    <div class = "form-elem">
                                        <label for = "firstname" class = "form-label">First Name</label>
                                        <input name = "firstname" type = "text" class = "form-control firstname" id = "firstname" onkeyup="generateCV()" placeholder="" value="<?php echo htmlspecialchars($currentData['FirstName']); ?>" required>
                                        <span class="form-text"></span>
                                    </div>
                                    <div class = "form-elem">
                                        <label for = "middlename" class = "form-label">Middle Name <span class = "opt-text">(optional)</span></label>
                                        <input name = "middlename" type = "text" class = "form-control middlename" id = "middlename"  onkeyup="generateCV()" placeholder="" value="<?php echo htmlspecialchars($currentData['MiddleName']); ?>">
                                        <span class="form-text"></span>
                                    </div>
                                    <div class = "form-elem">
                                        <label for = "lastname" class = "form-label">Last Name</label>
                                        <input name = "lastname" type = "text" class = "form-control lastname" id = "lastname"  onkeyup="generateCV()" placeholder="" value="<?php echo htmlspecialchars($currentData['LastName']); ?>" required>
                                        <span class="form-text"></span>
                                    </div>
                                </div>

                                <div class="cols-3">
                                    <div class = "form-elem">
                                        <label for = "image" class = "form-label">Your Image</label>
                                        <input name = "image" type = "file" class = "form-control image" id = "image" accept = "image/*" onchange="previewImage()">
                                    </div>
                                    <div class = "form-elem">
                                        <label for = "designation" class = "form-label">Designation</label>
                                        <input name = "designation" type = "text" class = "form-control designation" id = "designation" onkeyup="generateCV()" placeholder="" value="<?php echo htmlspecialchars($currentData['Designation']); ?>" required>
                                        <span class="form-text"></span>
                                    </div>
                                    <div class = "form-elem">
                                        <label for = "address" class = "form-label">Address</label>
                                        <input name = "address" type = "text" class = "form-control address" id = "address" onkeyup="generateCV()" placeholder="" >
                                        <span class="form-text"> <?php echo htmlspecialchars($currentData['Address']); ?></span>
                                    </div>
                                </div>

                                <div class = "cols-3">
                                    <div class = "form-elem">
                                        <label for = "email" class = "form-label">Email</label>
                                        <input name = "email" type = "text" class = "form-control email" id = "email" onkeyup="generateCV()" placeholder="" value="<?php echo htmlspecialchars($currentData['Email']); ?>" required>
                                        <span class="form-text"></span>
                                    </div>
                                    <div class = "form-elem">
                                        <label for = "phoneno" class = "form-label">Phone No:</label>
                                        <input name = "phoneno" type = "text" class = "form-control phoneno" id = "phoneno" onkeyup="generateCV()" placeholder="" value="<?php echo htmlspecialchars($currentData['Phone']); ?>" required>
                                        <span class="form-text"></span>
                                    </div>
                                    <div class = "form-elem">
                                        <label for = "summary" class = "form-label">Summary</label>
                                        <input name = "summary" type = "text" class = "form-control summary" id = "summary" onkeyup="generateCV()" placeholder="">
                                        <span class="form-text"><?php echo htmlspecialchars($currentData['Summary']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="cv-form-blk">
                            <div class = "cv-form-row-title">
                                <h3>achievements</h3>
                            </div>

                            <div class = "row-separator repeater">
                                <div class = "repeater" data-repeater-list = "group-a">
                                    <div data-repeater-item>
                                        <div class = "cv-form-row cv-form-row-achievement">
                                            <div class = "cols-2">
                                                <div class = "form-elem">
                                                    <label for = "achieve_title" class = "form-label">Title</label>
                                                    <input name = "achieve_title" type = "text" class = "form-control achieve_title" id = "achieve_title" onkeyup="generateCV()" placeholder="">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "achieve_description" class = "form-label">Description</label>
                                                    <input name = "achieve_description" type = "text" class = "form-control achieve_description" id = "achieve_description" onkeyup="generateCV()" placeholder="">
                                                    <span class="form-text"></span>
                                                </div>
                                            </div>
                                            <button data-repeater-delete type = "button" class = "repeater-remove-btn">-</button>
                                        </div>
                                    </div>
                                </div>
                                <button type = "button" data-repeater-create value = "Add" class = "repeater-add-btn">+</button>
                            </div>
                        </div>

                        <div class="cv-form-blk">
                            <div class = "cv-form-row-title">
                                <h3>experience</h3>
                            </div>

                            <div class = "row-separator repeater">
                                <div class = "repeater" data-repeater-list = "group-b">
                                    <div data-repeater-item>
                                        <div class = "cv-form-row cv-form-row-experience">
                                            <div class = "cols-3">
                                                <div class = "form-elem">
                                                    <label for = "exp_title" class = "form-label">Title</label>
                                                    <input name = "exp_title" type = "text" class = "form-control exp_title" id = "exp_title" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "exp_organization" class = "form-label">Company / Organization</label>
                                                    <input name = "exp_organization" type = "text" class = "form-control exp_organization" id = "exp_organization" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "exp_location" class = "form-label">Location</label>
                                                    <input name = "exp_location" type = "text" class = "form-control exp_location" id = "exp_location" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                            </div>

                                            <div class = "cols-3">
                                                <div class = "form-elem">
                                                    <label for = "exp_start_date" class = "form-label">Start Date</label>
                                                    <input name = "exp_start_date" type = "date" class = "form-control exp_start_date" id = "exp_start_date" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "exp_end_date" class = "form-label">End Date</label>
                                                    <input name = "exp_end_date" type = "date" class = "form-control exp_end_date" id = "exp_end_date" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "exp_description" class = "form-label">Description</label>
                                                    <input name = "exp_description" type = "text" class = "form-control exp_description" id = "exp_description" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                            </div>

                                            <button data-repeater-delete type = "button" class = "repeater-remove-btn">-</button>
                                        </div>
                                    </div>
                                </div>
                                <button type = "button" data-repeater-create value = "Add" class = "repeater-add-btn">+</button>
                            </div>
                        </div>

                        <div class="cv-form-blk">
                            <div class = "cv-form-row-title">
                                <h3>education</h3>
                            </div>

                            <div class = "row-separator repeater">
                                <div class = "repeater" data-repeater-list = "group-c">
                                    <div data-repeater-item>
                                        <div class = "cv-form-row cv-form-row-experience">
                                            <div class = "cols-3">
                                                <div class = "form-elem">
                                                    <label for = "edu_school" class = "form-label">School</label>
                                                    <input name = "edu_school" type = "text" class = "form-control edu_school" id = "edu_school" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "edu_degree" class = "form-label">Degree</label>
                                                    <input name = "edu_degree" type = "text" class = "form-control edu_degree" id = "edu_degree" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "edu_city" class = "form-label">City</label>
                                                    <input name = "edu_city" type = "text" class = "form-control edu_city" id = "edu_city" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                            </div>

                                            <div class = "cols-3">
                                                <div class = "form-elem">
                                                    <label for = "edu_start_date" class = "form-label">Start Date</label>
                                                    <input name = "edu_start_date" type = "date" class = "form-control edu_start_date" id = "edu_start_date" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "edu_graduation_date" class = "form-label">End Date</label>
                                                    <input name = "edu_graduation_date" type = "date" class = "form-control edu_graduation_date" id = "edu_graduation_date" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "edu_description" class = "form-label">Description</label>
                                                    <input name = "edu_description" type = "text" class = "form-control edu_description" id = "edu_description" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                            </div>

                                            <button data-repeater-delete type = "button" class = "repeater-remove-btn">-</button>
                                        </div>
                                    </div>
                                </div>
                                <button type = "button" data-repeater-create value = "Add" class = "repeater-add-btn">+</button>
                            </div>
                        </div>

                        <div class="cv-form-blk">
                            <div class = "cv-form-row-title">
                                <h3>projects</h3>
                            </div>

                            <div class = "row-separator repeater">
                                <div class = "repeater" data-repeater-list = "group-d">
                                    <div data-repeater-item>
                                        <div class = "cv-form-row cv-form-row-experience">
                                            <div class = "cols-3">
                                                <div class = "form-elem">
                                                    <label for = "proj_title" class = "form-label">Project Name</label>
                                                    <input name = "proj_title" type = "text" class = "form-control proj_title" id = "proj_title" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "proj_link" class = "form-label">Project link</label>
                                                    <input name = "proj_link" type = "text" class = "form-control proj_link" id = "proj_link" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                                <div class = "form-elem">
                                                    <label for = "proj_description" class = "form-label">Description</label>
                                                    <input name = "proj_description" type = "text" class = "form-control proj_description" id = "proj_description" onkeyup="generateCV()">
                                                    <span class="form-text"></span>
                                                </div>
                                            </div>
                                            <button data-repeater-delete type = "button" class = "repeater-remove-btn">-</button>
                                        </div>
                                    </div>
                                </div>
                                <button type = "button" data-repeater-create value = "Add" class = "repeater-add-btn">+</button>
                            </div>
                        </div>

                        <div class="cv-form-blk">
                            <div class = "cv-form-row-title">
                                <h3>skills</h3>
                            </div>

                            <div class = "row-separator repeater">
                                <div class = "repeater" data-repeater-list = "group-e">
                                    <div class="repaeter-item">
                                        <div class="cv-form-row cv-form-row-skills">
                                            <div class="form-elem">
                                                <label for="" class="form-label">Skill</label>
                                                <input name="skills[]" type="text" class="form-control skill" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
    
                                            <div class="form-elem">
                                                <label for="" class="form-label">Description</label>
                                                <input name="skill_description[]" type="text" class="form-control description" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            
                                            <button data-repeater-delete type="button" id="hideButton" class="repeater-remove-btn">-</button>
                                        </div>
                                    </div>

                                </div>
                                <button type = "button" data-repeater-create value = "Add" class = "repeater-add-btn">+</button>
                            </div>
                        </div>
                        <button type="submit" class="save-btn">Update CV</button>
                    </form>
                </div>
            </div>
        </section>

        <section id = "preview-sc" class = "print_area">
            <div class = "container">
                <div class = "preview-cnt">
                    <div class = "preview-cnt-l bg-green text-white">
                        <div class = "preview-blk">
                            <div class = "preview-image">
                                <img src = "" alt = "" id = "image_dsp"> 
                            </div>
                            <div class = "preview-item preview-item-name">
                                <span class = "preview-item-val fw-6" id = "fullname_dsp"></span>
                            </div>
                            <div class = "preview-item">
                                <span class = "preview-item-val text-uppercase fw-6 ls-1" id = "designation_dsp"></span>
                            </div>
                        </div>

                        <div class = "preview-blk">
                            <div class = "preview-blk-title">
                                <h3>about</h3>
                            </div>
                            <div class = "preview-blk-list">
                                <div class = "preview-item">
                                    <span class = "preview-item-val" id = "phoneno_dsp"></span>
                                </div>
                                <div class = "preview-item">
                                    <span class = "preview-item-val" id = "email_dsp"></span>
                                </div>
                                <div class = "preview-item">
                                    <span class = "preview-item-val" id = "address_dsp"></span>
                                </div>
                                <div class = "preview-item">
                                    <span class = "preview-item-val" id = "summary_dsp"></span>
                                </div>
                            </div>
                        </div>

                        <div class = "preview-blk">
                            <div class = "preview-blk-title">
                                <h3>skills</h3>
                            </div>
                            <div class = "skills-items preview-blk-list" id = "skills_dsp">
                                <!-- skills list here -->
                            </div>
                        </div>
                    </div>

                    <div class = "preview-cnt-r bg-white">
                        <div class = "preview-blk">
                            <div class = "preview-blk-title">
                                <h3>Achievements</h3>
                            </div>
                            <div class = "achievements-items preview-blk-list" id = "achievements_dsp"></div>
                        </div>

                        <div class = "preview-blk">
                            <div class = "preview-blk-title">
                                <h3>educations</h3>
                            </div>
                            <div class = "educations-items preview-blk-list" id = "educations_dsp"></div>
                        </div>

                        <div class = "preview-blk">
                            <div class = "preview-blk-title">
                                <h3>experiences</h3>
                            </div>
                            <div class = "experiences-items preview-blk-list" id = "experiences_dsp"></div>
                        </div>

                        <div class = "preview-blk">
                            <div class = "preview-blk-title">
                                <h3>projects</h3>
                            </div>
                            <div class = "projects-items preview-blk-list" id = "projects_dsp"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class = "print-btn-sc">
            <div class = "container">
                <button type = "button" class = "print-btn btn btn-primary"  onclick="printCV()">Print CV</button>
            </div>
        </section>

        <!-- jquery cdn -->
        <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
        <!-- jquery repeater cdn -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.repeater/1.2.1/jquery.repeater.js" integrity="sha512-bZAXvpVfp1+9AUHQzekEZaXclsgSlAeEnMJ6LfFAvjqYUVZfcuVXeQoN5LhD7Uw0Jy4NCY9q3kbdEXbwhZUmUQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <!-- custom js -->
        <script src = "script.js"></script>
        <!-- app js -->
        <script src="app.js"></script>
    </body>
</html>