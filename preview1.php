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

// $stmt = $pdo->prepare("SELECT Image FROM about WHERE user_id = ?");
// $stmt->execute([$_SESSION['user_id']]);
// $row = $stmt->fetch(PDO::FETCH_ASSOC);

// if ($row && !empty($row['Image'])) {
//     echo '<img src="' . htmlspecialchars($row['Image']) . '" alt="User Image" width="150">';
// } else {
//     echo "No image found.";
// }


// If no data found, redirect to profile page
if (!$currentData) {
    header("Location: profile.php");
    exit();
}

// Fetch achievements, skills, projects, education, and experience
$achievements = $pdo->prepare("SELECT * FROM achievements WHERE user_id = ?");
$achievements->execute([$user_id]);
$achievementData = $achievements->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT Skill FROM skill WHERE user_id = ?");
$stmt->execute([$user_id]);
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);


// If no skills exist
if (!$skills) {
    $skills = [];
}


// Fetch the project data from the database
$stmt = $pdo->prepare("SELECT Name, Link, Description FROM project WHERE user_id = ?");
$stmt->execute([$user_id]);
$projectData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If no project data exists
if (!$projectData) {
    $projectData = [];
}


// $projects = $pdo->prepare("SELECT * FROM project WHERE user_id = ?");
// $projects->execute([$user_id]);
// $projectData = $projects->fetchAll(PDO::FETCH_ASSOC);

// Fetch the experiences from the database
$stmt = $pdo->prepare("SELECT Title, Company, Location, StartDate, EndDate, Description FROM experience WHERE user_id = ?");
$stmt->execute([$user_id]);
$experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If no experiences exist
if (!$experiences) {
    $experiences = [];
}

// Fetch the education data from the database
$stmt = $pdo->prepare("SELECT School, Degree,City, StartDate, EndDate, Description FROM education WHERE user_id = ?");
$stmt->execute([$user_id]);
$educationData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If no education data exists
if (!$educationData) {
    $educationData = [];
}

// $experience = $pdo->prepare("SELECT * FROM experience WHERE user_id = ?");
// $experience->execute([$user_id]);
// $experienceData = $experience->fetchAll(PDO::FETCH_ASSOC);

// print_r($experienceData);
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

    <style>
        body {
    font-family: 'Arial', sans-serif;
    background-color: white; /* Change background color to white */
    margin: 0;
    padding: 0;
    color: black; /* Ensure text color is black for readability */
}

.navbar {
    background-color: white; /* Navbar background to white */
    padding: 10px;
    box-shadow: 0px 4px 8px rgba(255, 255, 255, 0.5); /* Optional: Add a slight shadow for depth */
}

.navbar-brand {
    font-size: 24px;
    color: black; /* Change navbar brand color to black */
    font-weight: bold;
}

.navbar-nav a {
    color: black; /* Change navbar link color to black */
    font-size: 16px;
    margin-left: 20px;
}

.navbar-nav a:hover {
    color: #007bff; /* Change hover color to blue */
}

.preview-cnt {
    display: flex;
    justify-content: space-between;
    margin: 20px;
    gap: 30px;
}

.preview-cnt-l {
    background-color: white; /* Change left preview section background to white */
    color: black; /* Change text color to black */
    padding: 20px;
    border-radius: 8px;
    width: 48%;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); /* Optional: Add a slight shadow for depth */
}

.preview-cnt-r {
    background-color: white; /* Change right preview section background to white */
    padding: 20px;
    border-radius: 8px;
    width: 48%;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); /* Optional: Add a slight shadow for depth */
}

.preview-blk {
    margin-bottom: 10px;
}

.preview-blk-title h3 {
    font-size: 15px;
    font-weight: bold;
    color: black; /* Change title color to black */
    margin-bottom: 15px;
}

.preview-item {
    font-size: 30px;
    margin-bottom: 10px;
}

.preview-item-val {
    font-weight: bold;
    color: black; /* Ensure item value text is black */
}

.preview-image {
    margin-bottom: 15px;
    display: flex;
    justify-content: center;
}

.preview-image img {
    border-radius: 50%;
    width: 150px;
    height: 150px;
    object-fit: cover;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Optional: Add a slight shadow for image */
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    border-radius: 8px;
    background-color: white; /* Ensure the table background is white */
}

th,
td {
    padding: 10px;
    text-align: left;
    border: 1px solid #ddd;
    color: black; /* Ensure table text is black */
}

th {
    background-color: white; /* Table header background color to blue */
    color: darkgreen; /* Table header text color to white */
    font-weight: bold;
}

tr:nth-child(even) {
    background-color:white; /* Light gray background for even rows */
}

tr:hover {
    background-color: #f1f1f1; /* Slightly darker gray on hover */
}

.save-btn {
    background-color: #4CAF50; /* Green save button */
    color: white;
    font-size: 18px;
    font-weight: bold;
    border: none;
    padding: 12px 20px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.3s ease;
    display: block;
    margin: 20px auto;
    width: 200px;
    text-align: center;
}

.save-btn:hover {
    background-color: #45a049; /* Darker green on hover */
    transform: scale(1.05);
}

.save-btn:active {
    background-color: #3e8e41; /* Even darker green on click */
}

.print-btn-sc {
    text-align: center;
    margin-top: 30px;
}

.print-btn {
    background-color: #ff9800; /* Orange print button */
    color: white;
    font-size: 18px;
    padding: 12px 20px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.print-btn:hover {
    background-color: #ff5722; /* Darker orange on hover */
    transform: scale(1.05);
}

.print-btn:active {
    background-color: #e64a19; /* Even darker orange on click */
}

        
    </style>

</head>

<body>

    <nav class="navbar bg-white">
        <div class="container">
            <div class="navbar-content">
                <div class="brand-and-toggler">
                    <a href="dashboard.php" class="navbar-brand">
                        <img src="logo1.png" alt="" class="navbar-brand-icon">
                        <span class="navbar-brand-text">CV<span>Maker.</span>
                    </a>
                    <a href="templatePage.php" style="margin-right: 70%;">Templates</a>
                    <button type="button" class="navbar-toggler-btn">
                        <div class="bars">
                            <a href="profile.php" style="font-size: medium;" class="logout">Profile</a>
                        </div>
                    </button>

                </div>
            </div>
        </div>
    </nav>
    <br><br>
    <section id="preview-sc" class="print_area">
        <div class="container">
            <div class="preview-cnt">
                <div class="preview-cnt-l bg-green text-white">

                    <div class="preview-blk">

                        <div class="preview-item preview-item-name">
                            <span class="preview-item-val fw-6" id="fullname_dsp">
                                <?php echo $currentData['FirstName'] . " " . $currentData['MiddleName'] . " " . $currentData['LastName']; ?>

                            </span>
                        </div>

                    </div>

                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>About</h3>
                        </div>
                        <div class="preview-blk-list">
                            <div class="preview-item">
                                <span class="preview-item-val text-uppercase fw-6 ls-1" id="designation_dsp">
                                    Designation: <?php echo $currentData['Designation']; ?>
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
                            
                            <div class="preview-item">
                                <span class="preview-item-val" id="summary_dsp">
                                    Summary : <?php echo $currentData['Summary']; ?>

                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>Skills</h3>
                        </div>
                        <div class="skills-items preview-blk-list" id="skills_dsp">
                            <table class="table table-striped table-bordered" border="1">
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
                                        echo "<tr>
                    <td>" . $i . "</td>
                    <td>" . htmlspecialchars($skill['Skill']) . "</td>
                    </tr>";
                                        $i++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>



                </div>

                <div class="preview-cnt-r bg-white">
                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>Achievements</h3>
                        </div>
                        <div class="achievements-items preview-blk-list" id="achievements_dsp">
                            <table class="table table-striped table-bordered" border="1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($achievementData as $ach) {
                                        echo "<tr>
                                        <td>" . $i . "</td>
                                        <td>" . $ach['Title'] . "</td>
                                        <td>" . $ach['Description'] . "</td>
                                        </tr>";
                                    }
                                    $i++;
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>Education</h3>
                        </div>
                        <div class="educations-items preview-blk-list" id="educations_dsp">
                            <table class="table table-striped table-bordered" border="1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>School</th>
                                        <th>Degree</th>
                                        <th>City</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Description</th>




                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($educationData as $data) {
                                        echo "<tr>
                    <td>" . $i . "</td>
                    <td>" . htmlspecialchars($data['School']) . "</td>
                    <td>" . htmlspecialchars($data['Degree']) . "</td>
                    <td>" . htmlspecialchars($data['City']) . "</td>
                    <td>" . htmlspecialchars($data['StartDate']) . "</td>
                    <td>" . htmlspecialchars($data['EndDate']) . "</td>
                    <td>" . htmlspecialchars($data['Description']) . "</td>
                    </tr>";
                                        $i++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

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
                                        <th>Description</th>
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
                    <td>" . htmlspecialchars($experience['Description']) . "</td>
                    </tr>";
                                        $i++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>Projects</h3>
                        </div>
                        <div class="projects-items preview-blk-list" id="projects_dsp">
                            <table class="table table-striped table-bordered" border="1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Project Name</th>
                                        <th>Link</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($projectData as $data) {
                                        echo "<tr>
                    <td>" . $i . "</td>
                    <td>" . htmlspecialchars($data['Name']) . "</td>
                    <td>" . htmlspecialchars($data['Link']) . "</td>
                    <td>" . htmlspecialchars($data['Description']) . "</td>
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
            <button type="button" class="print-btn btn btn-primary" onclick="printCV()">Print CV</button>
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