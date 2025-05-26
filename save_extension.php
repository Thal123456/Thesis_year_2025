<?php
include 'php/connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomId = $_POST['roomId'] ?? '';
    $reason = $_POST['reason'] ?? '';
    $hours = $_POST['hours'] ?? 0;
    $fee = $hours * 500;

    // Get current amount
    $stmt = $conn->prepare("SELECT amount FROM room_reservation WHERE room_id = ?");
    $stmt->bind_param("i", $roomId);
    $stmt->execute();
    $stmt->bind_result($amount);
    $stmt->fetch();
    $stmt->close();

    // Calculate new total
    $total_amount = $fee + $amount;

    // Update reservation with new amount and reason
    $sql = "UPDATE room_reservation SET amount = ?, extension_reason = ? WHERE room_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isi", $total_amount, $reason, $roomId);
    
    // Execute and prepare response
    $response = [
        'success' => $stmt->execute(),
        'message' => $stmt->execute() ? 'Extension saved successfully' : 'Database error'
    ];

    echo json_encode($response);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
