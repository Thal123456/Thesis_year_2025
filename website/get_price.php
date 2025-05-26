<?php
// get_room_price.php
session_start();
include '../php/connection.php';

// Get room type from the request
$roomtype = isset($_GET['roomtype']) ? $_GET['roomtype'] : '';

// Query to fetch the room price from the database
$sql = "SELECT roomprice FROM add_room_management WHERE roomtype = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("s", $roomtype);
$stmt->execute();
$stmt->bind_result($price);
$stmt->fetch();
$stmt->close();

// Return the room price as JSON
echo json_encode(['price' => $price]);
?>
