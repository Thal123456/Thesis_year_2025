<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'php/connection.php';

$response = ['success' => false, 'message' => ''];

try {
    if (!isset($_POST['roomId'], $_POST['status'])) {
        throw new Exception('Missing required parameters');
    }

    $roomId = $_POST['roomId'];
    $status = $_POST['status'];


    $sql = "UPDATE room_reservation SET status = ? WHERE room_id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param("si", $status, $roomId);

    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }

    if ($stmt->affected_rows > 0) {
        $response['success'] = true;
        $response['message'] = 'Booking updated successfully';
    } else {
        $response['message'] = 'No rows were updated';
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($response);