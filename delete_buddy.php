<?php
include 'database_connection.php';
session_start();

// Ensure user is logged in and authorized
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $buddy_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Secure delete: Only delete if the buddy belongs to the logged-in user
    $sql = "DELETE FROM buddies WHERE id = '$buddy_id' AND user_id = '$user_id'";
    $conn->query($sql);
}

// Redirect back to user dashboard immediately
header("Location: user_dashboard.php");
exit();
?>