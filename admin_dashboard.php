<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

include 'db_connect.php'; 

$query = "SELECT * FROM applications";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="header">Admin Dashboard</div>
    <div class="navbar">
    <a href="admin_dashboard.php">Home</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_applications.php">Application List</a>
    <a href="set_exam_result.php">Set Exam Result</a> <!-- New Tab -->
    <a href="logout.php">Logout</a>
</div>


    <div class="container">
        <h2>Applications</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Category</th>
                <th>Status</th>
                <th>Biometric Date</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['user_id']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['biometric_date']; ?></td>
                <td>
                    <a href="approve_application.php?id=<?php echo $row['id']; ?>">Approve</a> |
                    <a href="reject_application.php?id=<?php echo $row['id']; ?>">Reject</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
