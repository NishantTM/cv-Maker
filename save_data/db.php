
<?php
$host = "localhost"; 
$dbname = "resume_generator";
$username = "root"; 
$password = ""; 

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
