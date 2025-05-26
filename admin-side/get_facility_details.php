<?php
include 'php/connection.php'; 

if (isset($_GET['id'])) {
    $facility_id = intval($_GET['id']); // Get the room ID from the request

    // Prepare and execute the SQL statement
    $stmt = $conn->prepare("SELECT photogcash, gcashname, gcashnumber, refnum FROM facility_reservation WHERE facility_id = ?");
    $stmt->bind_param("i", $facility_id);
    $stmt->execute();
    $stmt->bind_result($facility_image, $gcashname, $gcashnumber, $refnum);
    $stmt->fetch();
    
    $facility_image = '../facilitygcash/' . $facility_image; // Assuming $room_image contains the filename

    $stmt->close();

    // Return the data as a JSON response
    echo json_encode([
        'photogcash' => $facility_image,
        'gcashname' => $gcashname,
        'gcashnumber' => $gcashnumber,
        'refnum' => $refnum
    ]);
} else {
    // Return an error if no room ID is provided
    echo json_encode(['error' => 'Facility ID not provided']);
}
?>

