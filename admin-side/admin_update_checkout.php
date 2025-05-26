<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'php/connection.php';

$roomId = $_POST['roomId'];
$status = $_POST['status'];
$roomNumber = $_POST['roomNumber'];

$roomId = mysqli_real_escape_string($conn, $roomId);
$status = mysqli_real_escape_string($conn, $status);
$roomNumber = mysqli_real_escape_string($conn, $roomNumber);

$update_reservation_sql = "
    UPDATE room_reservation
    SET status = ?
    WHERE room_id = ? AND roomnumber = ?
";
$stmt = $conn->prepare($update_reservation_sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL prepare error: ' . $conn->error]);
    exit;
}

$stmt->bind_param('sis', $status, $roomId, $roomNumber); 
$success = $stmt->execute();
if (!$success) {
    echo json_encode(['success' => false, 'message' => 'SQL execute error: ' . $stmt->error]);
    exit;
}

$check_room_sql = "
    SELECT * FROM add_room_management
    WHERE roomnumber = ?
";
$check_stmt = $conn->prepare($check_room_sql);
$check_stmt->bind_param('s', $roomNumber);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    $update_room_sql = "
        UPDATE add_room_management
        SET status = 'Dirty'
        WHERE roomnumber = ?
    ";
    $update_stmt = $conn->prepare($update_room_sql);
    $update_stmt->bind_param('s', $roomNumber);
    $update_success = $update_stmt->execute();
    $update_stmt->close();
    
    if (!$update_success) {
        echo json_encode(['success' => false, 'message' => 'Failed to update room status to Dirty: ' . $conn->error]);
        exit;
    }
}

$check_stmt->close();
$stmt->close();
$conn->close();

echo json_encode(['success' => true]);
?>