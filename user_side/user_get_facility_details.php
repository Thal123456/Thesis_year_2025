<?php
include '../php/connection.php';

if(isset($_POST['facility_id'])) {
    $facility_id = $_POST['facility_id'];
    
    $sql = "SELECT f.facilityname, afm.photos
            FROM facility_reservation f
            JOIN add_facility_management afm ON f.facilityname = afm.facilityname
            WHERE f.facility_id = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $facility_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'Facility not found']);
    }
    
    $stmt->close();
    $conn->close();
}
?>
