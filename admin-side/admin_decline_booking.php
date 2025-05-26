<?php
include 'php/connection.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get all POST data
    $roomId = $_POST['roomId'];
    $email = $_POST['email'];
    $fullname = $_POST['fullname'];
    $roomnumber = $_POST['roomnumber'];
    $roomtype = $_POST['roomtype'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $amount = $_POST['amount'];
    $address = $_POST['address'];
    $totalguest = $_POST['totalguest'];
    $phonenumber = $_POST['phonenumber'];
    $accompany = $_POST['accompany'];
    $downpayment = $_POST['downpayment'];
    $date = date('Y-m-d H:i:s');
    $numchild = $_POST['numchild'];
    $status = 1;

    // Insert into declined_bookings table
    $stmt = $conn->prepare("INSERT INTO declined_bookings (room_id, roomnumber, roomtype, checkin, checkout, fullname, email, amount, address, Totalguest, phonenumber, accompany, downpayment, numchild, decline_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)");

    $stmt->bind_param("issssssdssisdis",
        $roomId,
        $roomnumber,
        $roomtype,
        $checkin,
        $checkout,
        $fullname,
        $email,
        $amount,
        $address,
        $totalguest,
        $phonenumber,
        $accompany,
        $downpayment,
        $numchild,
        $status
    );

    $stmt->execute();

    // Add this after the first INSERT statement and before the email code
    $updateStmt = $conn->prepare("UPDATE room_reservation 
    SET checkin = NULL,
    checkout = NULL,
    reservation_status = 3,
    status = 'Declined'
    WHERE room_id = ?");
    $updateStmt->bind_param("i", $roomId);
    $updateStmt->execute();
    $updateStmt->close();


    // Send email
    $mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'nhatalie.paras@cvsu.edu.ph';
    $mail->Password = 'rsga axnd vope lsqs';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;

    // Handle file attachment
    if(isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $mail->addAttachment(
            $_FILES['attachment']['tmp_name'],
            $_FILES['attachment']['name']
        );
    }

    $mail->setFrom('your-email@gmail.com', 'CCAT Hostel');
    $mail->addAddress($email, $fullname);
    
    $mail->isHTML(true);
    $mail->Subject = 'Room Booking Declined';
    $mail->Body = "Dear {$fullname},<br><br>
    We regret to inform you that your Room booking has been declined.<br>
    If you have any questions, please contact us.<br><br>
    Best regards,<br>
    Hostel Management Team";


        // Insert the code here, right before the try-catch ends
    if($mail->send()) {
        echo json_encode(['success' => true]);
        exit;
    } else {
        echo json_encode(['success' => false]);
        exit;
    }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed']);
}

$stmt->close();
$conn->close();
?>