<?php
require '../db.php';
session_start();

$sql = "SELECT * FROM cvs";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View CVs</title>
</head>
<body>
    <h2>All CVs</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Middle Name</th>
            <th>Last Name</th>
            <th>Designation</th>
            <th>Address</th>
            <th>Email</th>
            <th>Phone No</th>
            <th>Summary</th>
            <th>Actions</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['firstname']; ?></td>
                    <td><?php echo $row['middlename']; ?></td>
                    <td><?php echo $row['lastname']; ?></td>
                    <td><?php echo $row['designation']; ?></td>
                    <td><?php echo $row['address']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phoneno']; ?></td>
                    <td><?php echo $row['summary']; ?></td>
                    <td>
                        <a href="update_cv.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="delete_cv.php?id=<?php echo $row['id']; ?>">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="10">No CVs found.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>