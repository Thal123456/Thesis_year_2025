<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'php/connection.php';

$facilityId = $_POST['facilityId'];
$status = $_POST['status'];
$facilityname = $_POST['facilityname'];

$facilityId = mysqli_real_escape_string($conn, $facilityId);
$status = mysqli_real_escape_string($conn, $status);
$facilityname = mysqli_real_escape_string($conn, $facilityname);

$update_reservation_sql = "
    UPDATE facility_reservation
   SET status = ?, checkout = NOW()
    WHERE facility_id = ? AND facilityname = ?
";
$stmt = $conn->prepare($update_reservation_sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL prepare error: ' . $conn->error]);
    exit;
}

$stmt->bind_param('sis', $status, $facilityId, $facilityname); // Corrected here
$success = $stmt->execute();
if (!$success) {
    echo json_encode(['success' => false, 'message' => 'SQL execute error: ' . $stmt->error]);
    exit;
}

$check_facility_sql = "
    SELECT * FROM add_facility_management
    WHERE facilityname = ?
";
$check_stmt = $conn->prepare($check_facility_sql);
$check_stmt->bind_param('s', $facilityname);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    $update_facility_sql = "
        UPDATE add_facility_management
        SET status = 'Dirty'
        WHERE facilityname = ?
    ";
    $update_stmt = $conn->prepare($update_facility_sql);
    $update_stmt->bind_param('s', $facilityname);
    $update_success = $update_stmt->execute();
    $update_stmt->close();

    if (!$update_success) {
        echo json_encode(['success' => false, 'message' => 'Failed to update room status to Dirty: ' . $conn->error]);
        exit;
    }
}

$check_stmt->close();
$stmt->close();
$conn->close();

echo json_encode(['success' => true]);
?>