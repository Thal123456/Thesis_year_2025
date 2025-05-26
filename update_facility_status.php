<?php
session_start();
include 'php/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['facilityId']) && isset($_POST['status'])) {
    $facilityId = $_POST['facilityId'];
    $status = $_POST['status'];

    // First, get the room number for the given room ID
    $getFacilitySql = "SELECT facilityname FROM add_facility_management WHERE add_facility_id = ?";
    $stmt = $conn->prepare($getFacilitySql);
    $stmt->bind_param("i", $facilityId);
    $stmt->execute();
    $result = $stmt->get_result();
    $facility = $result->fetch_assoc();
    $stmt->close();

    if ($facility) {
        // Begin transaction
        $conn->begin_transaction();

        try {
            if ($status === 'maintenance') {
                // Update the room status to maintenance in add_room_management
                $updateSql = "UPDATE add_facility_management SET status = 'Maintenance' WHERE add_facility_id = ?";
                $stmt = $conn->prepare($updateSql);
                $stmt->bind_param("i", $facilityId);
                $stmt->execute();
                $stmt->close();
            } else if ($status === 'clean') {
                // First, check if the room is in maintenance or dirty
                $checkSql = "SELECT 
                    CASE 
                        WHEN EXISTS (
                            SELECT 1 
                            FROM facility_reservation fr 
                            WHERE fr.facilityname = afm.facilityname 
                            AND fr.status = 'checkout'
                            AND fr.reservation_status = '1'
                            AND NOT EXISTS (
                                SELECT 1 
                                FROM facility_reservation fr2 
                                WHERE fr2.facilityname = afm.facilityname 
                                AND fr2.status = 'clean'
                                AND fr2.reservation_status = '1'
                                AND fr2.checkout >= fr.checkout
                            )
                        ) THEN 'Dirty'
                        ELSE afm.status 
                    END as status
                    FROM add_facility_management afm 
                    WHERE afm.add_facility_id = ?";
                $stmt = $conn->prepare($checkSql);
                $stmt->bind_param("i", $facilityId);
                $stmt->execute();
                $result = $stmt->get_result();
                $currentStatus = $result->fetch_assoc()['status'];
                $stmt->close();

                if ($currentStatus === 'Maintenance' || $currentStatus === 'Dirty') {
                    // If room was in maintenance or dirty, update its status to clean
                    $updateSql = "UPDATE add_facility_management SET status = 'Clean' WHERE add_facility_id = ?";
                    $stmt = $conn->prepare($updateSql);
                    $stmt->bind_param("i", $facilityId);
                    $stmt->execute();
                    $stmt->close();

                    // If the room was dirty, also update the reservation status
                    if ($currentStatus === 'Dirty') {
                        $updateReservationSql = "UPDATE facility_reservation 
                            SET status = 'Done' 
                            WHERE facilityname = ? 
                            AND status = 'checkout' 
                            AND reservation_status = '1' 
                            AND checkout = (
                                SELECT MAX(checkout) 
                                FROM (SELECT * FROM facility_reservation) AS fr 
                                WHERE fr.facilityname = ? 
                                AND fr.status = 'checkout' 
                                AND fr.reservation_status = '1'
                            )";
                        $stmt = $conn->prepare($updateReservationSql);
                        $stmt->bind_param("ss", $facility['facilityname'], $facility['facilityname']);
                        $stmt->execute();
                        $stmt->close();
                    }
                }
            }

            // Commit transaction
            $conn->commit();
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Facility not found']);
    }

    $conn->close();
}
?>