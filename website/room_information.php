<?php
session_start();
include '../php/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname_parts = explode(' ', $fullname);
    $firstname = isset($fullname_parts[0]) ? $fullname_parts[0] : '';
    $middlename = isset($fullname_parts[1]) ? $fullname_parts[1] : '';
    $lastname = isset($fullname_parts[2]) ? $fullname_parts[2] : '';
    $fullname = trim($firstname . ' ' . $middlename . ' ' . $lastname);
    $email = $_POST['email'];
    $address = $_POST['address'];
    $contactz = $_POST['contact'];
    $number_of_guests = $_POST['number'];
    $arrival_date = $_POST['arrival_date'];
    $departure_date = $_POST['departure_date'];

    echo "<script>window.location.href='terms_condition.php?arrival_date=" . urlencode($arrival_date) . "&departure_date=" . urlencode($departure_date) ."&fullname=" . urlencode($fullname) . "&email=" . urlencode($email) . "&contact=" . urlencode($contact) . "&number=" . urlencode($number_of_guests) . "&address=" . urlencode($address) . "'</script>";
    exit();
}

?>