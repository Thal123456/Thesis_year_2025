<?php
include '../php/connection.php'; 

if (isset($_GET['id'])) {
    $room_id = intval($_GET['id']); // Get the room ID from the request

    // Prepare and execute the SQL statement
    $stmt = $conn->prepare("SELECT photogcash, gcashname, gcashnumber, refnum FROM room_reservation WHERE room_id = ?");
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $stmt->bind_result($room_image, $gcashname, $gcashnumber, $refnum);
    $stmt->fetch();
    
    $room_image = '../gcash/' . $room_image; // Assuming $room_image contains the filename

    $stmt->close();

    // Return the data as a JSON response
    echo json_encode([
        'photogcash' => $room_image,
        'gcashname' => $gcashname,
        'gcashnumber' => $gcashnumber,
        'refnum' => $refnum
    ]);
} else {
    // Return an error if no room ID is provided
    echo json_encode(['error' => 'Room ID not provided']);
}
?>

