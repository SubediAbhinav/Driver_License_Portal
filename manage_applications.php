<?php
session_start();
include "db_connect.php";

// Ensure only admins can access this page
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== "admin") {
    header("Location: login.php");
    exit();
}

// Fetch all applications
$query = "SELECT applications.id, applications.user_id, users.fullname, applications.category, applications.status, applications.biometric_date, applications.biometric_time 
          FROM applications 
          INNER JOIN users ON applications.user_id = users.id"; // Join users table to get fullname

$result = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Applications</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .container {
    max-width: 90%; /* Adjust width as needed */
    margin: 20px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    overflow-x: auto; /* Allows scrolling if table overflows */
}


        table {
    width: 100%; /* Ensures table fits inside the container */
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 10px;
    text-align: center;
    border: 1px solid #ddd; /* Light border for neatness */
}

th {
    background: #004080;
    color: white;
}

td select {
    width: 80px;
    padding: 5px;
}

td button {
    margin-top: 5px;
    padding: 5px 10px;
    font-size: 14px;
}


        </style>
</head>
<body>
<div class="header">
    <img src="assets/images/logo.jpg" alt="Government Logo" class="left-logo">
    Driver's License Portal - Admin
    <img src="assets/images/flag.jpg" alt="Nepal Flag" class="right-flag">
</div>

<div class="navbar">
    <a href="admin_dashboard.php">Home</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_applications.php">Application List</a>
    <a href="set_exam_result.php">Set Exam Result</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Manage Applications</h2>
    <table>
        <tr>
            <th>Application ID</th>
            <th>User ID</th>
            <th>Applicant Name</th>
            <th>Category</th>
            <th>Status</th>
            <th>Biometric Date</th>
            <th>Biometric Time</th>
            
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['user_id']; ?></td>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['biometric_date']; ?></td>
                <td><?php echo date("h:i A", strtotime($row['biometric_time'])); ?></td>
                
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
