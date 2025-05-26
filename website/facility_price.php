<?php
session_start();
include '../php/connection.php';

$facilityname = isset($_GET['facilityname']) ? $_GET['facilityname'] : ''; // Ensure facilityname is passed in the query string

// Fetch the price for the selected facility
if ($facilityname) {
    $stmt = $conn->prepare("SELECT facilityprice FROM add_facility_management WHERE facilityname = ?");
    $stmt->bind_param("s", $facilityname);
    $stmt->execute();
    $stmt->bind_result($price);
    $stmt->fetch();
    $stmt->close();

    // Return the price as JSON
    if ($price) {
        echo json_encode(['price' => $price]);
    } else {
        echo json_encode(['price' => 0]); // If no price is found
    }
    exit();
}
?>
