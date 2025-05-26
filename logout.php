<?php
session_start();
include 'php/connection.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $t = time();
    $t_plus_8_hours = $t + (7 * 3600);
    $current_time = date("Y-m-d g:i A", $t_plus_8_hours);

    $update_query = "UPDATE user_tbl SET logout=? WHERE user_id=?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $current_time, $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('Logout successful!');</script>";
    } else {
        echo "<script>alert('Error during logout.');</script>";
    }

    $stmt->close();
    session_unset();
    session_destroy();
} else {
    echo "<script>alert('No user is logged in.');</script>";
}

echo "<script>window.location.href='website/homepage.php';</script>";
?>