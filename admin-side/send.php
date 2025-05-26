<?php

use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if (isset($_POST["send"])){
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'nhatalie.paras@cvsu.edu.ph'; //my gmail
    $mail->Password = 'rsga axnd vope lsqs'; //my password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom('nhatalie.paras@cvsu.edu.ph', 'Hostel_Management'); //my gmail

    if (isset($_POST["email"]) && !empty($_POST["email"])) {
        $mail->addAddress($_POST["email"]);
    } else {
        echo "<script>alert('Email address is required.')</script>";
        echo "<script>window.location.href = 'guest_confirmation.php';</script>";
        exit; 
    }

    $mail->isHTML(true);

    $mail->Subject = $_POST["subject"];
    $mail->Body = $_POST["message"];

       // Handle file upload
       if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $file_tmp_path = $_FILES['attachment']['tmp_name'];
        $file_name = $_FILES['attachment']['name'];
        $upload_path = 'uploads/' . basename($file_name); // Specify your uploads directory

        // Ensure the uploads directory exists
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        // Move the uploaded file to the desired location
        if (move_uploaded_file($file_tmp_path, $upload_path)) {
            // Attach the file to the email
            $mail->addAttachment($upload_path);
        } else {
            echo "File could not be uploaded.";
            exit;
        }
    }

    // Handle image upload
    if (isset($_FILES['photoInput']) && $_FILES['photoInput']['error'] == 0) {
        $file_tmp_path = $_FILES['photoInput']['tmp_name'];
        $file_name = $_FILES['photoInput']['name'];
        $upload_path = 'uploads/images/' . basename($file_name); // Specify your uploads directory for images

        // Ensure the uploads/images directory exists
        if (!is_dir('uploads/images')) {
            mkdir('uploads/images', 0777, true);
        }

        // Check if the file is an image
        $image_file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($image_file_type, $allowed_types)) {
            // Move the uploaded file to the desired location
            if (move_uploaded_file($file_tmp_path, $upload_path)) {
                // Attach the image to the email
                $mail->addAttachment($upload_path);
            } else {
                echo "Image could not be uploaded.";
                exit;
            }
        } else {
            echo "Only JPG, JPEG, PNG & GIF files are allowed.";
            exit;
        }
    }



    try {
        $mail->send();
        echo
        "
        <script>
        alert('Sent Successfully');
        document.location.href = 'guest_confirmation.php';
        </script>
        ";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>