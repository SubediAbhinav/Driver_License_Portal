<?php
include "db_connect.php"; // Ensure database connection

if (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];

    // First, delete all applications related to this user
    $query1 = "DELETE FROM applications WHERE user_id = ?";
    $stmt1 = $conn->prepare($query1);
    $stmt1->bind_param("i", $user_id);
    $stmt1->execute();

    // Now delete the user
    $query2 = "DELETE FROM users WHERE id = ?";
    $stmt2 = $conn->prepare($query2);
    $stmt2->bind_param("i", $user_id);
    
    if ($stmt2->execute()) {
        echo "<script>alert('User deleted successfully!'); window.location.href='manage_users.php';</script>";
    } else {
        echo "<script>alert('Error deleting user. Please try again.'); window.location.href='manage_users.php';</script>";
    }
}
?>
