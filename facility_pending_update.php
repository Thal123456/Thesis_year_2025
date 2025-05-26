<?php
session_start();
include 'php/connection.php';

// Set the header to return JSON
header('Content-Type: application/json');

$response = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $facilityId = $_POST['facilityId'];
    $modeOfPayment = $_POST['modeOfPayment'];
    $amount = $_POST['amount'];

    // Fetch the current down payment for the room
    $stmt = $conn->prepare("SELECT downpayment FROM facility_reservation WHERE facility_id = ?");
    $stmt->bind_param("i", $facilityId);
    $stmt->execute();
    $stmt->bind_result($down_payment);
    $stmt->fetch();
    $stmt->close();

    $total_amount = $down_payment + $amount;

    $sql = "UPDATE facility_reservation SET mode_payment = ?, downpayment = ? WHERE facility_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $modeOfPayment, $total_amount, $facilityId);
    
    if ($stmt->execute()) {
        $response['success'] = true;
    } else {
        $response['success'] = false;
        $response['message'] = 'Database error';
    }
} else {
    $response['success'] = false;
    $response['message'] = 'Invalid request method';
}

// Return the JSON response
echo json_encode($response);
?>
