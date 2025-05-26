<?php
session_start();
include '../../php/connection.php';

$user_id = $_SESSION['user_id']; 
$query = "SELECT profile FROM user_tbl WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    $photoPath = $user['profile']; // Get the profile photo path from the database
    // Check if the file exists
    if (!file_exists($photoPath)) {
        $photoPath = '../../profile/default_photo.jpg'; // Fallback to default photo if user not found
    }
} else {
    $photoPath = '../../profile/default_photo.jpg'; // Fallback to default photo if user not found
}
?>

<img src="<?php echo htmlspecialchars($photoPath); ?>" alt="Profile Picture" />
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>