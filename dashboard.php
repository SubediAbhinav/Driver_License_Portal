<?php
session_start();
include "db_connect.php"; // Ensure database connection

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$user_type = $_SESSION["user_type"]; // Fetch user type (applicant/admin)

// Redirect admin users to admin panel
if ($user_type === "admin") {
    header("Location: admin_dashboard.php");
    exit();
}

// Fetch the latest application submitted by the user
$query = "SELECT category, status, biometric_date, biometric_time, applied_date FROM applications WHERE user_id = ? ORDER BY applied_date DESC LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$application = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="header">
    <img src="assets/images/logo.jpg" alt="Government Logo" class="left-logo">
    Driver's License Portal
    <img src="assets/images/flag.jpg" alt="Nepal Flag" class="right-flag">
</div>

<div class="navbar">
    <a href="apply_license.php">Apply for License</a>
    <a href="check_result.php">Check Result</a>
    <a href="logout.php">Logout</a>

    <?php if ($user_type === "admin") { ?>
        <a href="admin_dashboard.php">Admin Panel</a> <!-- Only visible to admin -->
    <?php } ?>
</div>

<div class="container">
    <h2>Welcome to Your Dashboard</h2>

    <h3>Your Latest Application</h3>
    <?php if ($application): ?>
        <table>
            <tr>
                <th>Application Type</th>
                <td><?php echo ($application['category'] == 'first_time') ? 'First-Time Applicant' : 'Adding New Category'; ?></td>
            </tr>
            <tr>
                <th>Application Status</th>
                <td><?php echo $application['status']; ?></td>
            </tr>
            <tr>
                <th>Applied Date</th>
                <td><?php echo $application['applied_date']; ?></td>
            </tr>
            <tr>
                <th>Biometric Date</th>
                <td><?php echo $application['biometric_date']; ?></td>
            </tr>
            <tr>
                <th>Biometric Time</th>
                <td><?php echo date("h:i A", strtotime($application['biometric_time'])); ?></td>
            </tr>
        </table>
    <?php else: ?>
        <p>No application found. <a href="apply_license.php">Apply for a license now.</a></p>
    <?php endif; ?>
</div>

</body>
</html>
