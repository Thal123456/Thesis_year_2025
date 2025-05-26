<?php
include 'php/connection.php';

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $facilityId = $_GET['id'];

    $sql = "SELECT fullname, email, address, phonenumber, arrival_time, event, facilityname, checkin, checkout, status, numguest, departure_time, amount FROM facility_reservation WHERE facility_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $facilityId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $row['arrival_time'] = date('h:i A', strtotime($row['arrival_time']));
        $row['departure_time'] = date('h:i A', strtotime($row['departure_time']));
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'Booking not found']);
    }

    $stmt->close();
} else {
    echo json_encode(['error' => 'No ID provided']);
}

$conn->close();
?>