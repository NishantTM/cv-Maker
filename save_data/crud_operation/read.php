//read.php

session_start();
include 'connection.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM about WHERE user_id = ?");
$stmt->execute([$user_id]);
$about = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch other data similarly
// For example, to fetch education data

$stmt = $pdo->prepare("SELECT * FROM education WHERE user_id = ?");
$stmt->execute([$user_id]);
$educations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Display the data
?>

<!DOCTYPE html>
<html>
<head>
    <title>View CV</title>
</head>
<body>
    <h1><?php echo $about['FirstName'] . ' ' . $about['LastName']; ?></h1>
    <p><?php echo $about['Designation']; ?></p>
    <h2>Education</h2>
    <ul>
        <?php foreach ($educations as $education): ?>
            <li><?php echo $education['School'] . ' - ' . $education['Degree']; ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>