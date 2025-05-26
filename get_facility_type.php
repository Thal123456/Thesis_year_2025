<?php
include 'php/connection.php';

if(isset($_GET['facilityname'])) {
    $facilityname = $_GET['facilityname'];
    
    $stmt = $conn->prepare("SELECT facilitytype FROM add_facility_management WHERE facilityname = ? LIMIT 1");
    $stmt->bind_param("s", $facilityname);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($row = $result->fetch_assoc()) {
        echo htmlspecialchars($row['facilitytype']);
    }
    
    $stmt->close();
}
$conn->close();
