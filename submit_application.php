<?php
session_start();
include 'db_connect.php'; // Make sure this file connects to your database

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$applied_date = date("Y-m-d"); // Get today's date
$biometric_time = rand(10, 12) . ":00"; // Random time between 10 AM - 12 PM

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['application_type'])) {
        $application_type = $_POST['application_type'];

        if ($application_type == "first_time") {
            $full_name = $_POST['fullname'];
            $age = $_POST['age'];
            $license_category = $_POST['license_category'];
            $biometric_date = date("Y-m-d", strtotime($applied_date . " +3 days"));

            // Insert into database
            $stmt = $conn->prepare("INSERT INTO applications (user_id, category, status, biometric_date, biometric_time, applied_date) VALUES (?, ?, 'Pending', ?, ?, ?)");
            $stmt->bind_param("issss", $user_id, $license_category, $biometric_date, $biometric_time, $applied_date);
            $stmt->execute();
            $stmt->close();

            header("Location: dashboard.php?success=Application submitted successfully!");
            exit();
        } 
        
        elseif ($application_type == "add_category") {
            $license_number = $_POST['license_number'];
            $new_license_category = $_POST['new_license_category'];
            $biometric_date = date("Y-m-d", strtotime($applied_date . " +2 days"));

            // Insert into database
            $stmt = $conn->prepare("INSERT INTO applications (user_id, category, status, biometric_date, biometric_time, applied_date) VALUES (?, ?, 'Pending', ?, ?, ?)");
            $stmt->bind_param("issss", $user_id, $new_license_category, $biometric_date, $biometric_time, $applied_date);
            $stmt->execute();
            $stmt->close();

            header("Location: dashboard.php?success=Application submitted successfully!");
            exit();
        } 
        else {
            header("Location: apply_license.php?error=Invalid application type.");
            exit();
        }
    }
} else {
    header("Location: apply_license.php");
    exit();
}
?>
