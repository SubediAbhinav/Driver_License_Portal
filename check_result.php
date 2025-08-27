<?php
session_start();
include "db_connect.php";

// Ensure user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch exam result
$query = "SELECT result FROM exam_results WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$examResult = $result->fetch_assoc();
$applied_date = date("Y-m-d");
$biometric_date = date("Y-m-d", strtotime($applied_date . " +5 days"));
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Result</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="header">
    <img src="assets/images/logo.jpg" alt="Government Logo" class="left-logo">
    Driver's License Portal
    <img src="assets/images/flag.jpg" alt="Nepal Flag" class="right-flag">
</div>

<div class="navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="check_result.php">Check Result</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Your Exam Result</h2>
    <?php if ($examResult): ?>
        <p><strong>Result:</strong> <?php echo $examResult["result"]; ?></p>
    <?php else: ?>
        <p>No exam result found yet. Please wait for the admin to update your result.</p>
    <?php endif; ?>
    

   
    
</div>
</body>
</html>
