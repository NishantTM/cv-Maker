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

// Fetch about, achievements, skills, projects, education, and experience
// Fetch current CV data from the database
$stmt = $pdo->prepare("SELECT * FROM about WHERE user_id = ?");
$stmt->execute([$user_id]);
$currentData = $stmt->fetch(PDO::FETCH_ASSOC);

$achievements = $pdo->prepare("SELECT * FROM achievements WHERE user_id = ?");
$achievements->execute([$user_id]);
$achievementData = $achievements->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT Skill FROM skill WHERE user_id = ?");
$stmt->execute([$user_id]);
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch the project data from the database
$stmt = $pdo->prepare("SELECT Name, Link, Description FROM project WHERE user_id = ?");
$stmt->execute([$user_id]);
$projectData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch the experiences from the database
$stmt = $pdo->prepare("SELECT Title, Company, Location, StartDate, EndDate, Description FROM experience WHERE user_id = ?");
$stmt->execute([$user_id]);
$experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch the education data from the database
$stmt = $pdo->prepare("SELECT School, Degree, City, StartDate, EndDate, Description FROM education WHERE user_id = ?");
$stmt->execute([$user_id]);
$educationData = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Resume Page - Preview 2</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

    <style>
        /* Custom Styles for preview2 */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 0;
        }

        .preview-cnt {
            display: flex;
            justify-content: space-between;
            margin: 20px;
            gap: 30px;
        }

        .preview-cnt-l {
            background-color: white;
            color: black;
            padding: 20px;
            border-radius: 8px;
            width: 200%;
        }

        .preview-cnt-r {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            width: 200%;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .preview-blk {
            margin-bottom: 50px;
        }

        .preview-blk-title h3 {
            font-size: 22px;
            font-weight: bold;
            color: #333;
            margin-bottom: 50px;
        }

        .preview-item {
            font-size: 16px;
            margin-bottom: 10px;
            margin-left: 0px;
            margin-right: 90%;
        }

        .preview-item-val {
            font-weight: bold;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 8px;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: green;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .save-btn {
            background-color: #4CAF50;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            display: block;
            margin: 20px auto;
            text-align: center;
        }
    </style>

</head>

<body>

    <nav class="navbar bg-white">
        <div class="container">
            <div class="navbar-content">
                <a href="dashboard.php" class="navbar-brand">
                    <img src="logo1.png" alt="" class="navbar-brand-icon">
                    <span class="navbar-brand-text">CV<span>Maker.</span>
                </a>
                <a href="templatePage.php" class="navbar-item">Templates</a>
                <a href="profile.php" class="navbar-item">Profile</a>
            </div>
        </div>
    </nav>

    <section id="preview-sc" class="print_area">
        <div class="container">
            <div class="preview-cnt">

                <div class="preview-cnt-r bg-white">

                    <div class="preview-cnt-l bg-green text-white">

                        <!-- About Section -->
                        <div class="preview-blk">
                            <div class="preview-item preview-item-name">
                                <span class="preview-item-val">
                                    Name:<?php echo $currentData['FirstName'] . " " . $currentData['MiddleName'] . " " . $currentData['LastName']; ?>

                                </span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-item-val" id="phoneno_dsp">
                                    Phone: <?php echo $currentData['Phone']; ?>
                                </span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-item-val" id="email_dsp">
                                    Email: <?php echo $currentData['Email']; ?>

                                </span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-item-val" id="address_dsp">
                                    Address: <?php echo $currentData['Address']; ?>
                                </span>
                            </div>
                        </div>

                        <!-- Skills Table -->
                        <div class="preview-blk">
                            <div class="preview-blk-title">
                                <h3>Skills</h3>
                            </div>
                            <div class="skills-items preview-blk-list">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Skill</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        foreach ($skills as $skill) {
                                            echo "<tr><td>$i</td><td>" . htmlspecialchars($skill['Skill']) . "</td></tr>";
                                            $i++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Projects Table -->
                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>Projects</h3>
                        </div>
                        <div class="projects-items preview-blk-list">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Project Name</th>
                                        <th>Link</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($projectData as $data) {
                                        echo "<tr><td>$i</td><td>" . htmlspecialchars($data['Name']) . "</td><td>" . htmlspecialchars($data['Link']) . "</td></tr>";
                                        $i++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Education Table -->
                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>Education</h3>
                        </div>
                        <div class="education-items preview-blk-list">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>School</th>
                                        <th>Degree</th>
                                        <th>City</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($educationData as $data) {
                                        echo "<tr><td>$i</td><td>" . htmlspecialchars($data['School']) . "</td>
                                        <td>" . htmlspecialchars($data['Degree']) . "</td>
                                          <td>" . htmlspecialchars($data['City']) . "</td>
                    <td>" . htmlspecialchars($data['StartDate']) . "</td>
                    <td>" . htmlspecialchars($data['EndDate']) . "</td></tr>";
                                        $i++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- 
                    Experience table -->
                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>Experience</h3>
                        </div>
                        <div class="experiences-items preview-blk-list" id="experiences_dsp">
                            <table class="table table-striped table-bordered" border="1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Company</th>
                                        <th>Location</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($experiences as $experience) {
                                        echo "<tr>
                    <td>" . $i . "</td>
                    <td>" . htmlspecialchars($experience['Title']) . "</td>
                    <td>" . htmlspecialchars($experience['Company']) . "</td>
                    <td>" . htmlspecialchars($experience['Location']) . "</td>
                    <td>" . htmlspecialchars($experience['StartDate']) . "</td>
                    <td>" . htmlspecialchars($experience['EndDate']) . "</td>
                    </tr>";
                                        $i++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="print-btn-sc">
        <div class="container">
            <button type="button" class="save-btn btn btn-primary" onclick="printCV()">Print CV</button>
        </div>
    </section>


    <!-- jquery cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
    <!-- jquery repeater cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.repeater/1.2.1/jquery.repeater.js"></script>
    <!-- custom js -->
    <script src="script.js"></script>
    <!-- app js -->
    <script src="app.js"></script>
</body>

</html>