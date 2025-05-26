<?php
include 'php/connection.php';

if (isset($_GET['id'])) {
    $facility_id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM add_facility_management WHERE add_facility_id = ?");
    $stmt->bind_param("i", $facility_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Make sure to include 'photos' or 'photo' field in the response
        $response = array(
            'facilityname' => $row['facilityname'],
            'facilitytype' => $row['facilitytype'],
            'facilitycapacity' => $row['facilitycapacity'],
            'facilityprice' => $row['facilityprice'],
            'areasize' => $row['areasize'],
            'amenities' => $row['amenities'],
            'photo' => $row['photos'] // Make sure this matches your database column name
        );

        echo json_encode($response);
    } else {
        echo json_encode(array('error' => 'Facility not found'));
    }

    $stmt->close();
    $conn->close();
}
?>