<?php
include 'php/connection.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $facilityId = $_POST['facilityId'];
    $email = $_POST['email'];
    $fullname = $_POST['fullname'];
    $facilityname = $_POST['facilityname'];
    $facilityType = $_POST['facilityType'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $amount = $_POST['amount'];
    $address = $_POST['address'];
    $numguest = $_POST['numguest'];
    $phonenumber = $_POST['phonenumber'];
    $downpayment = $_POST['downpayment'];
    $mode_payment = $_POST['mode_payment'];
    $gcashname = $_POST['gcashname'];
    $refnum = $_POST['refnum'];
    $reason = $_POST['reason'];
    $status = '1';

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO declined_facility (facility_id, facilityname, facility_type, checkin, checkout, fullname, email, amount, address, numguest, phonenumber, downpayment, mode_payment, gcashname, refnum, reason, decline_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)");

    $stmt->bind_param("issssssdssidssssi",
        $facilityId,
        $facilityname,
        $facilityType,
        $checkin,
        $checkout,
        $fullname,
        $email,
        $amount,
        $address,
        $numguest,
        $phonenumber,
        $downpayment,
        $mode_payment,
        $gcashname,
        $refnum,
        $reason,
        $status
    );
    
    $stmt->execute();

    // Add this after the first INSERT statement and before the email code
    $updateStmt = $conn->prepare("UPDATE facility_reservation 
    SET checkin = NULL, 
        checkout = NULL, 
        reservation_status = 3 
    WHERE facility_id = ?");
    $updateStmt->bind_param("i", $facilityId);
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
    $mail->Subject = 'Facility Booking Declined';
    $mail->Body = "Dear {$fullname},<br><br>
    We regret to inform you that your facility booking has been declined.<br>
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
