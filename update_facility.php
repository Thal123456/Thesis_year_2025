<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'php/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $facilityId = $_POST['add_facility_id'];
        $name = $_POST['facilityname'];
        $type = $_POST['facilitytype'];
        $capacity = $_POST['facilitycapacity'];
        $size = $_POST['areasize'];
        $amenities = $_POST['amenities'];
        $insidePriceShort = $_POST['inside_price_short'];
        $insidePriceLong = $_POST['inside_price_long'];
        $outsidePriceShort = $_POST['outside_price_short'];
        $outsidePriceLong = $_POST['outside_price_long'];

        // Get original photos
        $stmt = $conn->prepare("SELECT photos FROM add_facility_management WHERE add_facility_id = ?");
        $stmt->bind_param("i", $facilityId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $originalPhotosJson = $row['photos'];
        $stmt->close();

        $originalPhotos = json_decode($originalPhotosJson, true) ?? [];
        $existingPhotos = json_decode($_POST['existing_photos'], true) ?? [];

        // Handle new photo uploads
        $newPhotos = [];
        if (isset($_FILES['new_photos'])) {
            $uploadDir = 'addfacility/';

            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            foreach ($_FILES['new_photos']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['new_photos']['error'][$key] === UPLOAD_ERR_OK) {
                    $fileName = time() . '_' . basename($_FILES['new_photos']['name'][$key]);
                    $uploadFile = $uploadDir . $fileName;

                    if (move_uploaded_file($tmp_name, $uploadFile)) {
                        $newPhotos[] = $fileName;
                    }
                }
            }
        }

        // Combine existing and new photos
        $allPhotos = array_merge($existingPhotos, $newPhotos);
        $allPhotos = array_unique(array_filter($allPhotos));
        $photoJson = json_encode($allPhotos);

        // Begin transaction
        $conn->begin_transaction();

        $sql = "UPDATE add_facility_management SET 
            facilityname = ?, 
            facilitytype = ?, 
            facilitycapacity = ?, 
            areasize = ?, 
            inside_price_short = ?, 
            inside_price_long = ?, 
            outside_price_short = ?, 
            outside_price_long = ?, 
            amenities = ?, 
            photos = ? 
            WHERE add_facility_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssssi",
            $name,
            $type,
            $capacity,
            $size,
            $insidePriceShort,
            $insidePriceLong,
            $outsidePriceShort,
            $outsidePriceLong,
            $amenities,
            $photoJson,
            $facilityId
        );

        if ($stmt->execute()) {
            // Clean up removed photos
            foreach ($originalPhotos as $originalPhoto) {
                if (!in_array($originalPhoto, $allPhotos)) {
                    $filePath = $uploadDir . $originalPhoto;
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
            }

            $conn->commit();
            echo json_encode([
                "status" => "success",
                "message" => "Facility updated successfully.",
                "photos" => $allPhotos
            ]);
        } else {
            throw new Exception("Failed to update facility");
        }

    } catch (Exception $e) {
        if ($conn->connect_errno) {
            $conn->rollback();
        }
        echo json_encode([
            "status" => "error",
            "message" => "Error: " . $e->getMessage()
        ]);
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
        if (isset($conn)) {
            $conn->close();
        }
    }
}
?>