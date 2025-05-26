<?php
session_start();
include 'php/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['roomId']) && isset($_POST['status'])) {
    $roomId = $_POST['roomId'];
    $status = $_POST['status'];

    // First, get the room number for the given room ID
    $getRoomSql = "SELECT roomnumber FROM add_room_management WHERE add_room_id = ?";
    $stmt = $conn->prepare($getRoomSql);
    $stmt->bind_param("i", $roomId);
    $stmt->execute();
    $result = $stmt->get_result();
    $room = $result->fetch_assoc();
    $stmt->close();

    if ($room) {
        // Begin transaction
        $conn->begin_transaction();

        try {
            if ($status === 'maintenance') {
                // Update the room status to maintenance in add_room_management
                $updateSql = "UPDATE add_room_management SET status = 'Maintenance' WHERE add_room_id = ?";
                $stmt = $conn->prepare($updateSql);
                $stmt->bind_param("i", $roomId);
                $stmt->execute();
                $stmt->close();
            } else if ($status === 'clean') {
                // First, check if the room is in maintenance or dirty
                $checkSql = "SELECT 
                    CASE 
                        WHEN EXISTS (
                            SELECT 1 
                            FROM room_reservation rr 
                            WHERE rr.roomnumber = arm.roomnumber 
                            AND rr.status = 'checkout'
                            AND rr.reservation_status = '1'
                            AND NOT EXISTS (
                                SELECT 1 
                                FROM room_reservation rr2 
                                WHERE rr2.roomnumber = arm.roomnumber 
                                AND rr2.status = 'clean'
                                AND rr2.reservation_status = '1'
                                AND rr2.checkout >= rr.checkout
                            )
                        ) THEN 'Dirty'
                        ELSE arm.status 
                    END as status
                    FROM add_room_management arm 
                    WHERE arm.add_room_id = ?";
                $stmt = $conn->prepare($checkSql);
                $stmt->bind_param("i", $roomId);
                $stmt->execute();
                $result = $stmt->get_result();
                $currentStatus = $result->fetch_assoc()['status'];
                $stmt->close();

                if ($currentStatus === 'Maintenance' || $currentStatus === 'Dirty') {
                    // If room was in maintenance or dirty, update its status to clean
                    $updateSql = "UPDATE add_room_management SET status = 'Clean' WHERE add_room_id = ?";
                    $stmt = $conn->prepare($updateSql);
                    $stmt->bind_param("i", $roomId);
                    $stmt->execute();
                    $stmt->close();

                    // If the room was dirty, also update the reservation status
                    if ($currentStatus === 'Dirty') {
                        $updateReservationSql = "UPDATE room_reservation 
                            SET status = 'Done' 
                            WHERE roomnumber = ? 
                            AND status = 'checkout' 
                            AND reservation_status = '1' 
                            AND checkout = (
                                SELECT MAX(checkout) 
                                FROM (SELECT * FROM room_reservation) AS rr 
                                WHERE rr.roomnumber = ? 
                                AND rr.status = 'checkout' 
                                AND rr.reservation_status = '1'
                            )";
                        $stmt = $conn->prepare($updateReservationSql);
                        $stmt->bind_param("ss", $room['roomnumber'], $room['roomnumber']);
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
        echo json_encode(['success' => false, 'error' => 'Room not found']);
    }

    $conn->close();
}
?>