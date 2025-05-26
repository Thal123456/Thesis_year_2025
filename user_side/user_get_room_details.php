<?php
include '../php/connection.php';

if (isset($_POST['room_id'])) {
    $room_id = $_POST['room_id'];

    $sql = "SELECT r.roomnumber, arm.photos 
            FROM room_reservation r 
            JOIN add_room_management arm ON r.roomnumber = arm.roomnumber 
            WHERE r.room_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'Room not found']);
    }

    $stmt->close();
    $conn->close();
}
?>