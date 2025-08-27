<?php
session_start();
include "db_connect.php"; // Ensure database connection

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);
    $phone = $_POST["phone"];
    $user_type = "applicant"; // Default user type

    // Check if email already exists
    $query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('Email already registered! Try another one.'); window.location.href='register.php';</script>";
    } else {
        // Insert user into database
        $query = "INSERT INTO users (fullname, email, password, phone, user_type) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssss", $fullname, $email, $password, $phone, $user_type);
        
        if ($stmt->execute()) {
            echo "<script>alert('Registration successful! You can now log in.'); window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('Error registering. Try again.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>

    <div class="container">
        <h2>Register</h2>
        <p>Create an account to apply for a driver's license.</p>

        <form action="register.php" method="POST">
            <label for="fullname">FullName:</label>
            <input type="text" name="fullname" id="fullname" required> 

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required> <br>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required> 

            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" id="phone" required><br>

            <button type="submit" class="button">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Log in here</a>.</p>
    </div>
</body>
</html>
