<?php
session_start();
include "db_connect.php"; // Ensure database connection

// Redirect if not admin
if (!isset($_SESSION["user_type"]) || $_SESSION["user_type"] !== "admin") {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $application_id = $_POST["application_id"];
    $exam_result = $_POST["exam_results"];

    // Update the exam result in the applications table
    $update_query = "UPDATE applications SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $exam_result, $application_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Exam result updated successfully!'); window.location.href='set_exam_result.php';</script>";
    } else {
        echo "<script>alert('Error updating exam result. Please try again.'); window.location.href='set_exam_result.php';</script>";
    }
}

// **Re-fetch approved applications to keep the dropdown functional**
$query = "SELECT applications.id, users.fullname FROM applications 
          JOIN users ON applications.user_id = users.id 
          WHERE applications.status = 'approved'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Exam Result</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="header">
    <img src="assets/images/logo.jpg" alt="Government Logo" class="left-logo">
    Driver's License Portal
    <img src="assets/images/flag.jpg" alt="Nepal Flag" class="right-flag">
</div>

<div class="navbar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_applications.php">Manage Applications</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="set_exam_result.php">Set Exam Result</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Set Exam Result</h2>
    <form action="set_exam_result.php" method="POST">
        <label for="application_id">Select Approved Application:</label>
        <select name="application_id" required>
            <option value="">-- Select an application --</option>
            <?php while ($row = $result->fetch_assoc()): ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['fullname']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="exam_result">Set Exam Result:</label>
        <select name="exam_result" required>
            <option value="Pass">Pass</option>
            <option value="Fail">Fail</option>
        </select>

        <button type="submit">Update Result</button>
    </form>
</div>
</body>
</html>
