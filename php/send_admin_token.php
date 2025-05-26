<?php
include '../php/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reset_token_hash = $_POST['user_id']; // This is actually the reset_token_hash from your button
    $user=$_POST['user_id'];// This is actually the reset_token_hash from your button
    
    
    try {
        // Get the user_id first
        $stmt = $conn->prepare("SELECT user_id FROM user_tbl WHERE reset_token_hash = ?");
        $stmt->bind_param("s", $reset_token_hash);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user) {
            // Delete previous tokens for this user
            $delete_stmt = $conn->prepare("DELETE FROM admin_reset WHERE admin_reset_id = ?");
            $delete_stmt->bind_param("i", $user['user_id']);
            $delete_stmt->execute();

            // Insert into admin_reset table
            $current_date = date('Y-m-d H:i:s');
            $stmt = $conn->prepare("INSERT INTO admin_reset (admin_reset_id, token, created_at) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user['user_id'], $reset_token_hash, $current_date);
            $stmt->execute();
            
            echo json_encode([
                'status' => 'success',
                'message' => 'Reset token has been saved'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'User not found'
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>