<?php
session_start();
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST["user_id"];
    $result = $_POST["exam_results"];

    // Check if the user already has a result entry
    $checkQuery = "SELECT * FROM exam_results WHERE user_id = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $checkResult = $stmt->get_result();

    if ($checkResult->num_rows > 0) {
        // Update existing result
        $updateQuery = "UPDATE exam_results SET result = ? WHERE user_id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("si", $result, $user_id);
    } else {
        // Insert new result
        $insertQuery = "INSERT INTO exam_results (user_id, result) VALUES (?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("is", $user_id, $result);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Exam result updated successfully!'); window.location.href='set_exam_result.php';</script>";
    } else {
        echo "<script>alert('Failed to update result. Try again.'); window.location.href='set_exam_result.php';</script>";
    }
}
?>


