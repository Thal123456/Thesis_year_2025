<?php
include 'php/connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $facilityId = $_POST['facilityId'] ?? '';
    $reason = $_POST['reason'] ?? '';
    $hours = $_POST['hours'] ?? 0;
    $fee = $hours * 500;

    // Get current amount
    $stmt = $conn->prepare("SELECT amount FROM facility_reservation WHERE facility_id = ?");
    $stmt->bind_param("i", $facilityId);
    $stmt->execute();
    $stmt->bind_result($amount);
    $stmt->fetch();
    $stmt->close();

    // Calculate new total
    $total_amount = $fee + $amount;

    // Update reservation
    $sql = "UPDATE facility_reservation SET amount = ?, extension_reason = ? WHERE facility_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isi", $total_amount, $reason, $facilityId);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Extension saved successfully',
            'newAmount' => $total_amount
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $stmt->error
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
