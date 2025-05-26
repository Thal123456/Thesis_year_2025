<?php
// gallery-display.php
include '../php/connection.php';

// Fetch existing images
function getGalleryImages()
{
    global $conn;
    $images = [];
    $sql = "SELECT id, hostel_image FROM gallery ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $images[] = $row;
        }
    }
    return $images;
}

// Handle image deletion
if (isset($_POST['delete_image'])) {
    $imageId = $_POST['image_id'];
    $imageName = $_POST['image_name'];

    // Delete from database
    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $imageId);

    if ($stmt->execute()) {
        // Delete file from server
        $filePath = "../uploads/gallery/" . $imageName;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete image']);
    }
    exit;
}
?>