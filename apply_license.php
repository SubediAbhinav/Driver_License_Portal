<?php
session_start();
include "db_connect.php"; // Database connection

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST["category"];
    $full_name = $_POST["full_name"];
    $dob = $_POST["dob"];
    $address = $_POST["citizen"];
    $license_class = $_POST["license_class"];
    $applied_date = date("Y-m-d");

    // Assign biometric date and time
    if ($category === "first_time") {
        $biometric_date = date("Y-m-d", strtotime($applied_date . " +3 days"));
    } elseif ($category === "add_category") {
        $biometric_date = date("Y-m-d", strtotime($applied_date . " +2 days"));
    } else {
        echo "<script>alert('Invalid selection!'); window.location.href='apply_license.php';</script>";
        exit();
    }

    // Random biometric time between 10:00 AM - 12:00 PM
    $biometric_time = date("H:i:s", rand(strtotime("10:00:00"), strtotime("12:00:00")));

    // Insert application into the database
    $query = "INSERT INTO applications (user_id, category, status, biometric_date, biometric_time, applied_date) VALUES (?, ?, 'Pending', ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issss", $user_id, $category, $biometric_date, $biometric_time, $applied_date);

    if ($stmt->execute()) {
        echo "<script>alert('Application submitted successfully! Your biometric date is $biometric_date at $biometric_time'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error submitting application. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for License</title>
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
        <h2>Apply for a Driver's License</h2>
        <p>Please fill out the application form.</p>

        <form action="apply_license.php" method="POST">
            <label for="full_name">Full Name:</label>
            <input type="text" name="full_name" id="full_name" required>

            <label for="dob">Date of Birth:</label>
            <input type="date" name="dob" id="dob" required>

            <label for="citizen">Citizenship Number:</label>
            <input type="text" name="citizen" id="citizen" required>

            <label for="license_class">License Class:</label>
            <input type="text" name="license_class" id="license_class" required placeholder="e.g., A, B, C">

            <label for="category">Application Type:</label>
            <select name="category" id="category" required>
                <option value="first_time">First-Time Applicant</option>
                <option value="add_category">Add New Category</option>
            </select>

            <button type="submit" class="button">Submit Application</button>
        </form>
    </div>
</body>
</html>
