<?php
include 'db_connection.php'; // Include your database connection

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$date = $_GET['date'];

// Update the query to check for both room and facility reservations
$query = "
    SELECT fullname, roomnumber FROM room_reservation WHERE reservation_status IN (0,1) AND (checkin = ? OR checkout = ?)
    UNION
    SELECT fullname, facilityname FROM facility_reservation WHERE reservation_status IN (0,1) AND (checkin = ? OR checkout = ?)
";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssss", $date, $date, $date, $date); // Bind the date parameter for both conditions
$stmt->execute();
$result = $stmt->get_result();

$reservations = [];
while ($row = $result->fetch_assoc()) {
    $reservations[] = $row;
}

echo json_encode($reservations);
?>