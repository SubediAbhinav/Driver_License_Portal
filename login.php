<?php
session_start();
include "db_connect.php"; // Ensure the database connection is included

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Fetch user from database
    $query = "SELECT id, fullname, email, password, user_type FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // If user not found
    if (!$user) {
        echo "<script>alert('Email not found. Please try again.'); window.location.href='login.php';</script>";
        exit();
    }

    $db_password = $user["password"];

    // Check password based on the format
    $is_valid_password = false;

    if (strlen($db_password) == 60 && substr($db_password, 0, 4) == '$2y$') {
        // If password is hashed using password_hash()
        $is_valid_password = password_verify($password, $db_password);
    } else {
        // If password is stored as MD5 hash
        $is_valid_password = (md5($password) == $db_password);
    }

    if ($is_valid_password) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["fullname"] = $user["fullname"];
        $_SESSION["user_type"] = $user["user_type"];

        // Redirect based on user type
        if ($user["user_type"] === "admin") {
            header("Location: admin_dashboard.php"); // Redirect admin to admin dashboard
        } else {
            header("Location: dashboard.php"); // Redirect applicant to user dashboard
        }
        exit();
    } else {
        echo "<script>alert('Invalid password. Please try again.'); window.location.href='login.php';</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="header">
    <img src="assets/images/logo.jpg" alt="Government Logo" class="left-logo">
    Driver's License Portal
    <img src="assets/images/flag.jpg" alt="Nepal Flag" class="right-flag">
</div>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="register.php">Register</a>
</div>

<div class="container">
    <h2>Login</h2>
    <form action="login.php" method="POST">
        <label for="email">Email:</label>
        <input type="email" name="email" required> <br>

        <label for="password">Password:</label>
        <input type="password" name="password" required> <br>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
