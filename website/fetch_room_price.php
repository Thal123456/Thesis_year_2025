<?php
include '../php/connection.php';

$roomtype = isset($_GET['roomtype']) ? $_GET['roomtype'] : '';
$roomnumber = isset($_GET['roomnumber']) ? $_GET['roomnumber'] : '';

$response = ['success' => false, 'roomprice' => ''];

$stmt = $conn->prepare("SELECT roomprice FROM add_room_management WHERE roomtype = ? AND roomnumber = ?");
if ($stmt) {
    $stmt->bind_param("ss", $roomtype, $roomnumber);
    $stmt->execute();
    $stmt->bind_result($roomPrice);
    if ($stmt->fetch()) {
        $response['success'] = true;
        $response['roomprice'] = $roomPrice;
    }
    $stmt->close();
}

echo json_encode($response);