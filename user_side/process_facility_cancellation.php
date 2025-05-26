<?php
session_start();
include('session/sessioncheck.php');
include('../php/connection.php');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? $_POST['email'] : null;
    $name = isset($_POST['full_name']) ? $_POST['full_name'] : null;

    if ($email && $name) {
        $caption = "Cancelled a Facility Reservation";
        $stmt_notification = $conn->prepare("INSERT INTO notification_tbl (email, name, caption) VALUES (?, ?, ?)");
        $stmt_notification->bind_param("sss", $email, $name, $caption);
        $stmt_notification->execute();
        $stmt_notification->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Email or full name is missing']);
        exit();
    }
}

$facility_id = isset($_POST['facility_id']) ? intval($_POST['facility_id']) : null;
$cancellation_reason = isset($_POST['cancellation_reason']) ? $_POST['cancellation_reason'] : null;

if ($facility_id && $cancellation_reason) {
    $updateStmt = $conn->prepare("UPDATE facility_reservation SET status = 'Canceled', reason = ?, reservation_status = 2 WHERE facility_id = ?");
    $updateStmt->bind_param("si", $cancellation_reason, $facility_id);

    if ($updateStmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Booking Cancelled Successfully', 'reload' => true]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update booking status']);
    }
    $updateStmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
}

$conn->close();
?>