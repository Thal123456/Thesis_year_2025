<?php
session_start();
include '../php/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemId = $_POST['itemId'];
    $type = $_POST['type'];
    $name = $_POST['name'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $userId = $_SESSION['user_id'];
    $status = 0;
    $date = date('Y-m-d H:i:s');

    try {
        // Insert the review into the database
        $sql = "INSERT INTO reviews (user_id, item_id, item_type, name, rating, comment, created_at, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissssss", $userId, $itemId, $type, $name, $rating, $comment, $date, $status);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Review submitted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to submit review']);
        }
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}