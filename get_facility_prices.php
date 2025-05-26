<?php
header('Content-Type: application/json');
include 'php/connection.php';

if (isset($_GET['facility'])) {
    $facility = $_GET['facility'];

    $stmt = $conn->prepare("SELECT 
        inside_price_short, 
        inside_price_long, 
        outside_price_short, 
        outside_price_long 
    FROM add_facility_management 
    WHERE facilityname = ?");

    $stmt->bind_param("s", $facility);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode([
            'error' => 'Facility not found',
            'inside_price_short' => 0,
            'inside_price_long' => 0,
            'outside_price_short' => 0,
            'outside_price_long' => 0
        ]);
    }

    $stmt->close();
} else {
    echo json_encode(['error' => 'No facility specified']);
}

$conn->close();
?>