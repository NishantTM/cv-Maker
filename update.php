<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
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

//form handling logic

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo->beginTransaction(); // Start transaction

        // Check if the new email already exists (except for the current user)
        $checkEmailStmt = $pdo->prepare("SELECT user_id FROM about WHERE Email = ? AND user_id != ?");
        $checkEmailStmt->execute([$_POST['email'], $user_id]);
        
        if ($checkEmailStmt->rowCount() > 0) {
            $errors[] = "Email already exists! Please use a different email.";
        }
        



        // Date validation for Education and Experience
        foreach ($_POST['edu_start_date'] as $key => $startDate) {
            $endDate = $_POST['edu_end_date'][$key];
            if (empty($startDate) || empty($endDate)) {
                $errors[] = "Both Start Date and Graduation Date are required for Education.";
            } elseif (strtotime($endDate) < strtotime($startDate)) {
                $errors[] = "Graduation Date must be after or equal to Start Date for Education.";
            }
        }

        // Date validation for Education and Experience
        foreach ($_POST['edu_start_date'] as $key => $startDate) {
            $endDate = $_POST['edu_end_date'][$key];
            if (empty($startDate) || empty($endDate)) {
                $errors[] = "Both Start Date and Graduation Date are required for Education.";
            } elseif (strtotime($endDate) < strtotime($startDate)) {
                $errors[] = "Graduation Date must be after or equal to Start Date for Education.";
            }
        }

        // If there are errors, store them in session and reload the form
        if (!empty($errors)) {
            $_SESSION['error_messages'] = $errors;
            header("Location: update.php");
            exit();
        }

        // Update about table
        $stmt = $pdo->prepare("UPDATE about SET FirstName = ?, MiddleName = ?, LastName = ?, Designation = ?, Address = ?, Email = ?, Phone = ?, Summary = ? WHERE user_id = ?");
        $stmt->execute([
            $_POST['firstname'],
            $_POST['middlename'],
            $_POST['lastname'],
            // $image_path,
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
            $stmt = $pdo->prepare("INSERT INTO skill (user_id, Skill) VALUES (?, ?)");
            for ($i = 0; $i < count($_POST['skills']); $i++) {
                $stmt->execute([
                    $user_id,
                    $_POST['skills'][$i],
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

         // Check if any row was updated
    if ($stmt->rowCount() === 0) {
        echo "<script>alert('No changes detected!');</script>";
    }

        $pdo->commit(); // Commit transaction

        // success message
        echo "<script>alert('CV Updated Successfully!'); window.location.href='profile.php';</script>";
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "<pre>Database Error: " . htmlspecialchars($e->getMessage()) . "</pre>";
    }
    
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update CV</title>
    <link rel="stylesheet" href="update.css"> <!-- Make sure to link the new CSS -->
</head>

<body>
    <div class="container">
        <h2>Update Your CV</h2>

        <form method="POST" enctype="multipart/form-data">
            <!-- Update About Section -->
            <div class="section">
                <h3>About</h3>
                <label for="firstname">First Name:</label>
                <input type="text" name="firstname" value="<?php echo htmlspecialchars($currentData['FirstName']); ?>" required><br>

                <label for="middlename">Middle Name:</label>
                <input type="text" name="middlename" value="<?php echo htmlspecialchars($currentData['MiddleName']); ?>"><br>

                <label for="lastname">Last Name:</label>
                <input type="text" name="lastname" value="<?php echo htmlspecialchars($currentData['LastName']); ?>" required><br>

                <label for="designation">Designation:</label>
                <input type="text" name="designation" value="<?php echo htmlspecialchars($currentData['Designation']); ?>" required><br>

                <label for="address">Address:</label>
                <textarea name="address" rows="4" required><?php echo htmlspecialchars($currentData['Address']); ?></textarea><br>

                <label for="email">Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($currentData['Email']); ?>" required><br>

                <label for="phoneno">Phone:</label>
                <input type="tel" name="phoneno" value="<?php echo htmlspecialchars($currentData['Phone']); ?>" required><br>

                <label for="summary">Summary:</label>
                <textarea name="summary" rows="5" required><?php echo htmlspecialchars($currentData['Summary']); ?></textarea><br>
            </div>
            <!-- Achievements Section -->
            <div class="section">
                <h3>Achievements</h3>
                <?php foreach ($achievementData as $achievement): ?>
                    <div>
                        <label for="achieve_title[]">Title:</label>
                        <input type="text" name="achieve_title[]" value="<?php echo htmlspecialchars($achievement['Title']); ?>">

                        <label for="achieve_description[]">Description:</label>
                        <textarea name="achieve_description[]"><?php echo htmlspecialchars($achievement['Description']); ?></textarea><br><br>
                    </div>
                <?php endforeach; ?>
                <div class="add-btn">
                    <button type="button" onclick="addAchievement()">Add Achievement</button>
                </div>
            </div>

            <!-- Skills Section -->
            <div class="section">
                <h3>Skills</h3>
                <?php foreach ($skillData as $skill): ?>
                    <div>
                        <label for="skills[]">Skill:</label>
                        <input type="text" name="skills[]" value="<?php echo htmlspecialchars($skill['Skill']); ?>">

                    </div>
                <?php endforeach; ?>
                <div class="add-btn">
                    <button type="button" onclick="addSkill()">Add Skill</button>
                </div>
            </div>

            <!-- Projects Section -->
            <div class="section">
                <h3>Projects</h3>
                <?php foreach ($projectData as $project): ?>
                    <div>
                        <label for="proj_title[]">Project Title:</label>
                        <input type="text" name="proj_title[]" value="<?php echo htmlspecialchars($project['Name']); ?>">

                        <label for="proj_link[]">Link:</label>
                        <input type="text" name="proj_link[]" value="<?php echo htmlspecialchars($project['Link']); ?>">

                        <label for="proj_description[]">Description:</label>
                        <textarea name="proj_description[]"><?php echo htmlspecialchars($project['Description']); ?></textarea><br><br>
                    </div>
                <?php endforeach; ?>
                <div class="add-btn">
                    <button type="button" onclick="addProject()">Add Project</button>
                </div>
            </div>

            <!-- Education Section -->
            <div class="section">
                <h3>Education</h3>
                <?php foreach ($educationData as $edu): ?>
                    <div>
                        <label for="edu_school[]">School Name:</label>
                        <input type="text" name="edu_school[]" value="<?php echo htmlspecialchars($edu['School']); ?>">

                        <label for="edu_degree[]">Degree:</label>
                        <input type="text" name="edu_degree[]" value="<?php echo htmlspecialchars($edu['Degree']); ?>">

                        <label for="edu_city[]">City:</label>
                        <input type="text" name="edu_city[]" value="<?php echo htmlspecialchars($edu['City']); ?>">

                        <label for="edu_start_date[]">Start Date:</label>
                        <input type="date" name="edu_start_date[]" value="<?php echo htmlspecialchars($edu['StartDate']); ?>">

                        <label for="edu_end_date[]">End Date:</label>
                        <input type="date" name="edu_end_date[]" value="<?php echo htmlspecialchars($edu['EndDate']); ?>">



                        <label for="edu_description[]">Description:</label>
                        <textarea name="edu_description[]"><?php echo htmlspecialchars($edu['Description']); ?></textarea><br><br>
                    </div>
                <?php endforeach; ?>
                <div class="add-btn">
                    <button type="button" onclick="addEducation()">Add Education</button>
                </div>
            </div>

            <!-- Experience Section -->
            <div class="section">
                <h3>Experience</h3>
                <?php foreach ($experienceData as $exp): ?>
                    <div>
                        <label for="exp_title[]">Job Title:</label>
                        <input type="text" name="exp_title[]" value="<?php echo htmlspecialchars($exp['Title']); ?>">

                        <label for="exp_organization[]">Company:</label>
                        <input type="text" name="exp_organization[]" value="<?php echo htmlspecialchars($exp['Company']); ?>">

                        <label for="exp_location[]">Location:</label>
                        <input type="text" name="exp_location[]" value="<?php echo htmlspecialchars($exp['Location']); ?>">

                        <label for="exp_start_date[]">Start Date:</label>
                        <input type="date" name="exp_start_date[]" value="<?php echo htmlspecialchars($exp['StartDate']); ?>">

                        <label for="exp_end_date[]">End Date:</label>
                        <input type="date" name="exp_end_date[]" value="<?php echo htmlspecialchars($exp['EndDate']); ?>">

                        <label for="exp_description[]">Description:</label>
                        <textarea name="exp_description[]"><?php echo htmlspecialchars($exp['Description']); ?></textarea><br><br>
                    </div>
                <?php endforeach; ?>
                <div class="add-btn">
                    <button type="button" onclick="addExperience()">Add Experience</button>
                </div>
            </div>

            <div>

                <button type="submit">Update CV</button>
        </form>

        <script>
            
            // Add new fields dynamically for achievements, skills, projects, education, and experience


            function addProject() {
                const div = document.createElement('div');
                div.innerHTML = `
                <label for="proj_title[]">Project Title:</label>
                <input type="text" name="proj_title[]"><br>
                <label for="proj_link[]">Link:</label>
                <input type="text" name="proj_link[]"><br>
                <label for="proj_description[]">Description:</label>
                <textarea name="proj_description[]"></textarea><br><br>
            `;
                document.querySelector('form').insertBefore(div, document.querySelector('.add-btn').parentNode);
            }

            function addEducation() {
                const div = document.createElement('div');
                div.innerHTML = `
                <label for="edu_school[]">School Name:</label>
                <input type="text" name="edu_school[]"><br>
                <label for="edu_degree[]">Degree:</label>
                <input type="text" name="edu_degree[]"><br>
                <label for="edu_city[]">City:</label>
                <input type="text" name="edu_city[]"><br>
                <label for="edu_start_date[]">Start Date:</label>
                <input type="date" name="edu_start_date[]"><br>
                <label for="edu_graduation_date[]">Graduation Date:</label>
                <input type="date" name="edu_graduation_date[]"><br>
                <label for="edu_description[]">Description:</label>
                <textarea name="edu_description[]"></textarea><br><br>
            `;
                document.querySelector('form').insertBefore(div, document.querySelector('.add-btn').parentNode);
            }

            function addExperience() {
                const div = document.createElement('div');
                div.innerHTML = `
                <label for="exp_title[]">Job Title:</label>
                <input type="text" name="exp_title[]"><br>
                <label for="exp_organization[]">Company:</label>
                <input type="text" name="exp_organization[]"><br>
                <label for="exp_location[]">Location:</label>
                <input type="text" name="exp_location[]"><br>
                <label for="exp_start_date[]">Start Date:</label>
                <input type="date" name="exp_start_date[]"><br>
                <label for="exp_end_date[]">End Date:</label>
                <input type="date" name="exp_end_date[]"><br>
                <label for="exp_description[]">Description:</label>
                <textarea name="exp_description[]"></textarea><br><br>
            `;
                document.querySelector('form').insertBefore(div, document.querySelector('.add-btn').parentNode);
            }
        </script>

</body>

</html>