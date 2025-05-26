<?php
include '../php/connection.php';

if (isset($_GET['id'])) {
    $room_id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM add_room_management WHERE add_room_id = ?");
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Make sure to include 'photos' or 'photo' field in the response
        $response = array(
            'roomnumber' => $row['roomnumber'],
            'roomtype' => $row['roomtype'],
            'roomcapacity' => $row['roomcapacity'],
            'roomprice' => $row['roomprice'],
            'bedtype' => $row['bedtype'],
            'roomsize' => $row['roomsize'],
            'numbed' => $row['numbed'],
            'amenities' => $row['amenities'],
            'photo' => $row['photos'] // Make sure this matches your database column name
        );

        echo json_encode($response);
    } else {
        echo json_encode(array('error' => 'Room not found'));
    }

    $stmt->close();
    $conn->close();
}
?>