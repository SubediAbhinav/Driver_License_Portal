<?php
session_start();
include 'db_connect.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "UPDATE applications SET status='rejected' WHERE id='$id'";
    if ($conn->query($query)) {
        header("Location: admin_dashboard.php");
        exit();
    }
}
?>

