<?php
include 'php/connection.php'; // Include your database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $review_id = $_POST['review_id'];

    // Update the status to 1
    $stmt = $conn->prepare("UPDATE reviews SET status = 0 WHERE review_id = ?");
    $stmt->bind_param("i", $review_id);
    $stmt->execute();
    $stmt->close();

    // Redirect back to feedback page or show a success message
    header("Location: admin_section_7.php");
    exit();
}
?>