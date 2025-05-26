<?php
include '../php/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $facilityId = $_POST['add_facility_id'];
        $name = $_POST['facilityname'];
        $type = $_POST['facilitytype'];
        $capacity = $_POST['facilitycapacity'];
        $size = $_POST['areasize'];
        $price = $_POST['facilityprice'];
        $amenities = $_POST['amenities'];

        $stmt = $conn->prepare("SELECT photos FROM add_facility_management WHERE add_facility_id = ?");
        $stmt->bind_param("i", $facilityId);
        $stmt->execute();
        $stmt->bind_result($originalPhotosJson);
        $stmt->fetch();
        $stmt->close();

        $originalPhotos = json_decode($originalPhotosJson, true) ?? [];

        // Get existing photos
        $existingPhotos = json_decode($_POST['existing_photos'], true) ?? [];

        // Handle new photo uploads
        $newPhotos = [];
        if (isset($_FILES['new_photos'])) {
            $uploadDir = '../addfacility/';

            // Create directory if it doesn't exist
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Handle multiple file uploads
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

        // Remove duplicates and empty values
        $allPhotos = array_unique(array_filter($allPhotos));

        // Convert to JSON for storage
        $photoJson = json_encode($allPhotos);

        // Begin transaction
        $conn->begin_transaction();

        // Update room details
        $sql = " UPDATE add_facility_management SET 
            facilityname = ?, 
            facilitytype = ?, 
            facilitycapacity = ?, 
            areasize = ?, 
            facilityprice = ?, 
            amenities = ?, 
            photos = ? 
            WHERE add_facility_id = ?"
        ;

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssssi",
            $name,
            $type,
            $capacity,
            $size,
            $price,
            $amenities,
            $photoJson,
            $facilityId
        );



        if ($stmt->execute()) {
            // Clean up removed photos specific to this room
            foreach ($originalPhotos as $originalPhoto) {
                if (!in_array($originalPhoto, $allPhotos)) {
                    $filePath = $uploadDir . $originalPhoto;
                    if (file_exists($filePath)) {
                        @unlink($filePath);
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
        $conn->rollback();
        echo json_encode([
            "status" => "error",
            "message" => "Error: " . $e->getMessage()
        ]);
    }

    $stmt->close();
    $conn->close();
}
?>