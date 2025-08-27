<?php
session_start();
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $application_id = $_POST["application_id"];
    $status = $_POST["status"];

    // Update application status
    $query = "UPDATE applications SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status, $application_id);

    if ($stmt->execute()) {
        echo "<script>alert('Application status updated successfully.'); window.location.href='manage_applications.php';</script>";
    } else {
        echo "<script>alert('Failed to update application status. Try again.'); window.location.href='manage_applications.php';</script>";
    }
}
?>
