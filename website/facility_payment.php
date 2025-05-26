<link rel="icon" href="../assets/img/logo_tab.png" type="x-icon">

<?php
session_start();
include '../php/connection.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT fullname, profile FROM user_tbl WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($full_name, $profile);
    $stmt->fetch();
    $stmt->close(); // Close the statement after fetching the result

    $profile_picture_path = '../profile/' . $profile;
} else {
    $full_name = ''; // Default value if user is not logged in
}

$arrival_date = isset($_GET['arrival_date']) ? $_GET['arrival_date'] : '';
$departure_date = isset($_GET['departure_date']) ? $_GET['departure_date'] : '';
$fullname = isset($_GET['fullname']) ? $_GET['fullname'] : '';
$email = isset($_GET['email']) ? $_GET['email'] : '';
$address = isset($_GET['address']) ? $_GET['address'] : '';
$phone = isset($_GET['contact']) ? $_GET['contact'] : '';
$numguest = isset($_GET['numguest']) ? $_GET['numguest'] : '';
$guest_category = isset($_GET['guest_category']) ? $_GET['guest_category'] : '';
$event = isset($_GET['event']) ? $_GET['event'] : '';
$facilityname = isset($_GET['facilityname']) ? $_GET['facilityname'] : '';
$facilitytype = isset($_GET['facilitytype']) ? $_GET['facilitytype'] : '';
$amount = isset($_GET['amount']) ? $_GET['amount'] : '';
$time_slot = isset($_GET['timeslot']) ? $_GET['timeslot'] : '';

if (!empty($arrival_date) && !empty($departure_date)) {
    $arrivalDateTime = new DateTime($arrival_date);
    $departureDateTime = new DateTime($departure_date);
    $interval = $arrivalDateTime->diff($departureDateTime);
    $numberOfDays = $interval->days;
} else {
    $numberOfDays = 0; // Default to 0 if dates are not set
}


$room_price = 0;

if (!empty($facilityname)) {
    $stmt = $conn->prepare("SELECT 
        inside_price_short,
        inside_price_long,
        outside_price_short,
        outside_price_long 
        FROM add_facility_management 
        WHERE facilityname = ?");

    $stmt->bind_param("s", $facilityname);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $facilityPrices = array(
            'inside_price_short' => $row['inside_price_short'],
            'inside_price_long' => $row['inside_price_long'],
            'outside_price_short' => $row['outside_price_short'],
            'outside_price_long' => $row['outside_price_long']
        );
    } else {
        // Set default values if no prices are found
        $facilityPrices = array(
            'inside_price_short' => 0,
            'inside_price_long' => 0,
            'outside_price_short' => 0,
            'outside_price_long' => 0
        );
    }
    $stmt->close();
} else {
    // Set default values if no facility name is provided
    $facilityPrices = array(
        'inside_price_short' => 0,
        'inside_price_long' => 0,
        'outside_price_short' => 0,
        'outside_price_long' => 0
    );
}
?>

<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap");
    @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css");

    html,
    body {
        overflow-x: hidden;
        width: 100%;
        position: relative;
        margin: 0;
        padding: 0;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 25px;
        width: 100%;
        z-index: 999;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #212121;
        box-shadow: 0px -15px 4px -1px rgba(0, 0, 0, 0.13);
        -webkit-box-shadow: 1px -4px 8px 0px rgb(0 0 0 / 27%);
        -moz-box-shadow: 0px -15px 4px -1px rgba(0, 0, 0, 0.13);
    }

    .logo-container {
        flex: 0 0 11rem;
        margin-right: 20px;
    }

    .header .brand {
        color: white;
        font-size: 1.5rem;
        font-weight: 700;
        text-transform: uppercase;
        text-decoration: none;
    }

    .header .navigation {
        position: relative;
        display: flex;
        align-items: center;
    }

    .navigation-items {
        position: relative;
        display: flex;
        align-items: center;
    }

    .header .navigation .navigation-items .links {
        position: relative;
        color: white;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
        margin-right: 40px;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .header .navigation .navigation-items .links-book {
        position: relative;
        color: white;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
        margin-right: 14rem;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        background-color: #fdbe00d3;
        border-radius: 1px;
        padding: 9px 15px 9px 15px;
        -webkit-box-shadow: 0px 0px 5px 3px rgba(0, 0, 0, 0.2);
        -moz-box-shadow: 0px 0px 5px 3px rgba(0, 0, 0, 0.2);
        box-shadow: 0px 0px 5px 3px rgba(0, 0, 0, 0.2);
    }

    .profile-con {
        display: flex;
        align-items: center;
    }

    .user-info {
        font-size: 12px;
        margin-left: 10px;
        color: white;
        letter-spacing: 0.5px;
    }

    .fa-sort-down {
        margin-left: 15px;
        color: white;
        font-size: 13px;
        cursor: pointer;
    }

    .header .navigation .profile-link {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        background-color: white;
        padding: 10px 0;
        box-shadow: 4px 4px 16px rgba(0, 0, 0, .1);
        border-radius: 10px;
        width: 160px;
        opacity: 0;
        pointer-events: none;
        transition: all .3s ease;
    }

    .header .navigation .profile-link a {
        padding: 10px 16px;
        display: flex;
        grid-gap: 10px;
        font-size: 14px;
        color: black;
        align-items: center;
        transition: all .3s ease;
    }

    .header .navigation .profile-link {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        background-color: white;
        padding: 10px 0;
        box-shadow: 4px 4px 16px rgba(0, 0, 0, .1);
        border-radius: 10px;
        width: 160px;
        opacity: 0;
        pointer-events: none;
        transition: all .3s ease;
    }


    .header .navigation .profile-link a {
        padding: 10px 16px;
        display: flex;
        grid-gap: 10px;
        font-size: 14px;
        color: black;
        align-items: center;
        transition: all .3s ease;
    }

    .profile-con {
        display: flex;
        align-items: center;
    }

    .navigation .profile-con {
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .user-info {
        font-size: 12px;
        margin-left: 10px;
        color: white;
        letter-spacing: 0.5px;
    }

    .fa-sort-down {
        margin-left: 15px;
        color: white;
        font-size: 13px;
        cursor: pointer;
    }

    .header .navigation .profile-link.show {
        opacity: 1;
        pointer-events: visible;
        top: 100%;
    }

    .header .navigation .profile-link {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        background-color: white;
        padding: 10px 0;
        box-shadow: 4px 4px 16px rgba(0, 0, 0, .1);
        border-radius: 10px;
        width: 160px;
        opacity: 0;
        pointer-events: none;
        transition: all .3s ease;
    }

    .header .navigation .profile-link.show {
        opacity: 1;
        pointer-events: visible;
        top: 130%;

    }

    .header .navigation .profile-link a {
        padding: 10px 16px;
        display: flex;
        grid-gap: 10px;
        font-size: 14px;
        color: black;
        align-items: center;
        transition: all .3s ease;
    }

    .header .navigation .profile-link a:hover {
        background-color: lightgray;

    }

    .step-circles {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        position: relative;
        gap: 90px;
    }

    .step-circles {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        position: relative;
    }

    .step-circle-wrapper {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .step-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: #1c2531;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 17px;
        transition: background-color 0.3s;
        z-index: 1;
    }

    /* Line between the circles */
    .step-line {
        position: absolute;
        width: 100%;
        height: 3px;
        background-color: #ccc;
        top: 50%;
        left: 50%;
        transform: translateX(-50%);
        z-index: 0;
    }

    .step-circle.active {
        background-color: #4CAF50;
    }

    .home .media-icons {
        right: 20px;
    }

    .bi-facebook {
        margin-top: 20px;
    }

    .footer-container {
        max-width: 1500px;
        margin: auto;
    }

    ul {
        list-style: none;
    }

    .copyright-footer {
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #212121;
        color: #bbbbbb;
        font-size: 12px;
        padding: 20px;
    }

    .footer {
        background-color: #212121;
        padding: 40px 50px 10px 50px;
    }

    .footer-col {
        width: 20%;
        padding: 0 15px;
    }

    .footer-row {
        display: flex;
        flex-wrap: wrap;
    }

    .footer-col h4 {
        font-size: 18px;
        color: white;
        text-transform: capitalize;
        margin-bottom: 30px;
        position: relative;
    }

    .footer-col h4::before {
        content: "";
        position: absolute;
        left: 0;
        bottom: -10px;
        background-color: #f0b402;
        height: 2px;
        width: 50px;
    }

    .footer-col ul li:not(:last-child) {
        margin-bottom: 10px;
    }

    .footer-col ul li a {
        font-size: 12px;
        text-transform: capitalize;
        text-decoration: none;
        font-weight: 300;
        color: #bbbbbb;
        display: block;
        transition: all 0.3s ease;
    }

    .footer-col ul li a i {
        margin-right: 10px;
    }

    .footer-col ul li p {
        margin-top: 5px;
        margin-left: 20px;
    }

    .footer-col ul li .cont {
        color: #f0b402;
    }

    .footer-col ul li a:hover {
        color: white;
        padding-left: 8px;
    }

    .footer-col .footer-links a {
        display: inline-block;
        height: 40px;
        width: 40px;
        background-color: rgba(255, 255, 255, 0.2);
        margin: 0 10px 10px 0;
        text-align: center;
        line-height: 40px;
        border-radius: 50%;
        color: white;
        transition: all 0.5s ease;
    }

    .footer-col .footer-links a:hover {
        background-color: #f0b402;
        color: white;
    }

    .footer-col img {
        width: 150px;
    }

    .footer-col p {
        color: #bbbbbb;
        font-size: 0.6rem;
    }

    .footer-links {
        display: flex;
        align-items: center;
        justify-content: start;
    }

    .footer-links a#footer-fb,
    a#footer-ig,
    a#footer-tw {
        display: inline-flex;
        justify-content: center;
        align-items: center;

    }

    .guest-info-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-bottom: 20px;
        gap: 20px;
    }

    .form-group {
        flex: 1 1 48%;
        box-sizing: border-box;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
    }

    .form-group input {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .btn-foot button {
        border: none;
        background-color: #1c2531;
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        font-weight: bold;
        transition: 0.3s;
        cursor: pointer;
        margin-right: 15px;
        transition: 0.5s;
    }

    .btn-foot button:hover {
        background-color: #f0b402;
    }

    #personal-info-form {
        width: 100%;
    }

    .mod label {
        font-family: 'Times New Roman', Times, serif;
        color: black;
    }

    .input-field {
        margin: 10px 0;
    }

    .input-field label {
        font-size: 16px;
    }


    .input-field input {
        width: 90%;
        padding: 8px 15px;
        border: 1px solid #ddd;
        border-radius: 0px;
        font-size: 13px;
        margin-top: 5px;
        text-align: center;
    }

    button {
        background-color: #1c2531;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background-color: #fdbe00d3;
        /* Darker green on hover */
    }

    .btn-mod {
        display: flex;
        align-items: center;
        justify-content: end;
        gap: 10px;
        margin-top: 20px;
    }

    .price-card {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin: 20px 0;
    }

    .price-header {
        background: #f8f9fa;
        padding: 15px 20px;
        border-bottom: 2px solid #e9ecef;
    }

    .price-header h4 {
        margin: 0;
        color: #344767;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .price-details {
        padding: 20px;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
    }

    .price-row .label {
        color: #6c757d;
        font-weight: 500;
    }

    .price-row .value {
        font-weight: 700;
        color: #344767;
        font-size: 1.2rem;
    }

    .price-row.highlight {
        background: #f8f9fa;
        margin: 0 -20px;
        padding: 15px 20px;
    }

    .price-row.highlight .value {
        color: #2dce89;
    }

    .price-divider {
        height: 1px;
        background: #e9ecef;
        margin: 15px 0;
    }

    .price-footer {
        text-align: right;
        padding-top: 10px;
    }

    .price-footer small {
        color: #6c757d;
        font-size: 0.8rem;
    }

    /* Hover effects */
    .price-row:hover {
        background-color: #f8f9fa;
    }

    .price-row.highlight:hover {
        background-color: #f1f3f5;
    }

    .header {
        width: 100%;
        padding: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .step-container {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        max-width: 64%;
        margin: 10% auto 5% auto;

    }

    .step-progress-container {
        border: 1px solid #ccc;
        padding: 20px 37px;
        width: 80%;
    }

    .step-content-container {
        border: 1px solid #ccc;
        padding: 20px 20px 10px 20px;
        width: 80%;
        max-width: 800px;
    }

    .step-title-container {
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 24px;
        margin: 15px;
        font-weight: bold;
    }

    .step-title-text {
        font-family: 'Times New Roman', Times, serif;
        color: black;
    }

    .dates-container {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .room-availability-container {
        border: 1px solid #ccc;
        padding: 10px 20px 20px 20px;
        width: 80%;
        margin: 0 auto;
        margin-bottom: 50px;
        padding: 40px 30px 20px 30px;
    }

    .room-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
    }

    .card {
        flex: 1 1 calc(33.333% - 30px);
        max-width: 365px;
        box-sizing: border-box;
    }

    .sec-main {
        height: 150px;
        width: 100%;
        background-color: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .main-card-container {
        width: 100%;
        display: flex;
        align-items: center;
    }

    .con img {
        width: 90%;
        height: 450px;
        display: block;
        margin: 0 auto;
        border-radius: 5px 5px 0 0;
    }


    @media (max-width: 768px) {
        .gallery-modal {
            margin: 20px;
            padding: 20px;
        }

        .gallery-main {
            height: 300px;
        }

        .nav-button {
            width: 40px;
            height: 40px;
        }

        .gallery-thumbnail {
            width: 80px;
            height: 60px;
        }
    }

    @media (max-width: 425px) {
        .header {
            position: relative;
            padding: 10px;
        }

        .logo-container {
            width: 120px;
        }

        .logo-container img {
            max-width: 90%;
            height: auto;
        }

        .navigation {
            position: relative;
        }

        /* Mobile Navigation Items */
        .navigation-items {
            display: none;
            position: fixed;
            top: 60px;
            left: 0;
            width: 100%;
            background: #fff;
            padding: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .navigation-items.active {
            display: flex;
            flex-direction: column;
            top: 12%;
            background-color: #e4e4e4;
        }

        .navigation-items a {
            padding: 12px 15px;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid #eee;
            width: 100%;
            text-align: left;
        }

        .navigation-items .links-book {
            background: #007bff;
            color: white;
            border-radius: 4px;
            margin-top: 10px;
        }

        /* Profile Container */
        .profile-con {
            position: absolute;
            right: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-con img {
            width: 35px;
            height: 35px;
        }

        .user-info {
            display: none;
        }

        #down-icon {
            cursor: pointer;
        }

        /* Login/Signup buttons */
        .btn-link,
        .btn-link-sign {
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-link {
            background: transparent;
            color: #007bff;
            border: 1px solid #007bff;
        }

        .btn-link-sign {
            background: #007bff;
            color: white;
        }

        /* Profile dropdown */
        .profile-link {
            position: absolute;
            top: 50px;
            right: 0;
            background: white;
            width: 200px;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: none;
            z-index: 1001;
        }

        .profile-link.show {
            display: block;
        }

        .profile-link ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .profile-link ul li {
            border-bottom: 1px solid #eee;
        }

        .profile-link ul li:last-child {
            border-bottom: none;
        }

        .profile-link ul li a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: #333;
            text-decoration: none;
            gap: 10px;
        }

        /* Hamburger Menu */
        .menu-toggle {
            display: block;
            position: absolute;
            top: 15px;
            left: 15px;
            width: 30px;
            height: 20px;
            cursor: pointer;
        }

        .brand {
            margin-left: 40px;
        }

        .fa-bars {
            color: white;
            position: absolute;
            top: 75%;
        }

        .header .navigation .navigation-items .links {
            color: black;
            text-align: center;
            margin: 0;
        }

        .header .navigation .navigation-items .links-book {
            color: black;
            text-align: center;
            margin: 0;
        }

        .header .navigation .profile-link.show {
            opacity: 1;
            pointer-events: visible;
            top: 50%;
            position: absolute;
            transform: translateY(30px);
        }

        .step-container {
            margin: 4%;
            max-width: 100%;
        }

        .step-progress-container,
        .step-content-container {
            padding: 10px;
            width: 100%;
        }

        .step-circle {
            width: 25px;
            height: 25px;
            font-size: 12px;
        }

        .step-title-text {
            font-size: 16px;
        }

        .step-line {
            margin: 0 2px;
        }

        /* Adjust spacing for better mobile view */
        .dates-container {
            padding: 5px;
            font-size: 14px;
        }

        .step-circles {
            gap: 45px;
        }

        .first-main {
            width: 100%;
        }

        .room-availability-container {
            width: 95%;
            padding: 15px;
            margin-bottom: 30px;
        }

        .room-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
        }

        .room-card {
            flex: 1 1 100%;
            max-width: 100%;
        }

        .photo-container {
            height: 180px;
        }

        .card-content {
            padding: 12px;
            position: relative;
            top: 15%;

        }

        .room-title {
            font-size: 16px;
        }

        .btn-container {
            justify-content: center;
        }

        .btn-book,
        .btn-maintenance {
            width: 100%;
            text-align: center;
        }

        .footer-buttons {
            flex-direction: column;
            width: 100%;
        }

        .btn-footer {
            width: 100%;
            margin: 5px 0;
        }

        .card {
            width: 100%;
        }

        .photo-count {
            position: absolute;
            bottom: -54px;
            right: 10px;
            font-size: 9px;
        }

        .dates-container {
            padding: 5px;
            font-size: 12px;
        }

        .modal {
            padding: 15px;
        }

        #modalContent {
            width: 90%;
            max-height: 80vh;
            margin: 10% auto;
        }

        .close-button {
            padding: 8px 16px;
            font-size: 0.9rem;
        }

        .footer {
            width: 100%;
            padding: 30px 15px;
            margin: 0 auto;
        }

        .footer-container {
            max-width: 100%;
        }

        .footer-row {
            flex-direction: column;
            gap: 30px;
        }

        .footer-col {
            width: 100%;
            padding: 0;
            text-align: center;
        }

        .footer-logo-img {
            width: 140px;
            height: auto;
        }

        #footer-description {
            font-size: 0.6rem;
            line-height: 1.4;
            margin-top: 10px;
        }

        .footer-col h4 {
            font-size: 1.1rem;
            margin-bottom: 15px;
        }

        .footer-col ul li {
            margin-bottom: 10px;
        }

        .footer-col ul li a {
            font-size: 0.9rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .contact-icon {
            font-size: 1rem;
        }

        .contact-text {
            text-align: left;
        }

        .contact-label {
            font-size: 0.85rem;
            margin-bottom: 2px;
        }

        #footer-address,
        #footer-email,
        #footer-contact {
            font-size: 0.8rem;
            line-height: 1.3;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .footer-links a {
            font-size: 1.2rem;
        }

        .copyright-footer {
            width: 100%;
            padding: 15px;
            margin: 0 auto;
            text-align: center;
        }

        .copyright-footer span {
            font-size: 0.8rem;
        }

        .footer-col h4::before {
            content: "";
            position: absolute;
            left: 43%;
            bottom: -10px;
        }

        .main-card-container {
            width: 100%;
            display: flex;
            align-items: center;
            flex-direction: column;
        }

        .con img {
            width: 90%;
            height: 320px;
            display: block;
            margin: 0 auto;
            border-radius: 5px 5px 0 0;
        }
    }
</style>

<?php include '../includes/head.php'; ?>
<title> Facility Payment | Hostel Management </title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="header">
    <div class="logo-container">
        <a href="" class="brand" id="hostel-logo">
            <?php
            $query = "SELECT hostel_logo FROM general_setting";
            $result = $conn->query($query);
            if ($result) {
                $row = $result->fetch_assoc();
                $hostel_logo_path = '../homepage_details/' . $row['hostel_logo'];
                echo '<img src="' . htmlspecialchars($hostel_logo_path) . '" alt="Hostel Logo" style="width: 176px; height: 58.66px;">';
                $result->free(); // Free the result set
            } else {
                echo "Error fetching logo: " . $conn->error;
            }
            ?>
        </a>
    </div>
    <div class="navigation">
        <div class="navigation-items">
            <a class="links" href="">Home</a>
            <a class="links" href="">About</a>
            <a class="links" href="">Service</a>
            <a class="links" href="">Room</a>
            <a class="links" href="">Facility</a>
            <a class="links" href="">Gallery</a>
            <a class="links-book" href="">Book Now</a>
        </div>
        <div class="profile-con">
            <?php if (isset($_SESSION['user_id'])): ?>
                <img src="<?php echo htmlspecialchars($profile_picture_path); ?>" alt="Profile Picture"
                    style="width: 40px; height: 40.29px; border-radius: 50%;">
                <div class="user-info">
                    <span style="color: white;">Welcome, </span><br>
                    <span style="color: white;"><?php echo htmlspecialchars($full_name); ?></span>
                </div>
                <i class="fa-solid fa-sort-down" id="down-icon" style="color: white;"></i>
            <?php else: ?>
                <a class="btn-link" href="../assets/user_login.php">Login</a>
                <a class="btn-link-sign" href="../assets/user_registration.php">Signup</a>
            <?php endif; ?>
        </div>

        <?php
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $stmt = $conn->prepare("SELECT permission FROM user_tbl WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->bind_result($user_permission);
            $stmt->fetch();
            $stmt->close(); // Close the statement after fetching the result
        }
        ?>

        <div class="profile-link">
            <ul>
                <li>
                    <?php if (isset($_SESSION['user_id']) && $user_permission === 'User'): ?>
                        <a href="../user_side/user_dashboard.php">
                            <i class="fa-solid fa-user"></i> Dashboard
                        </a>
                    <?php elseif (isset($_SESSION['user_id']) && $user_permission === 'admin'): ?>
                        <a href="../admin-side/admin_dashboard.php">
                            <i class="fa-solid fa-user-shield"></i>Dashboard
                        </a>
                    <?php elseif (isset($_SESSION['user_id']) && $user_permission === 'Super Admin'): ?>
                        <a href="../dashboard.php">
                            <i class="fa-solid fa-user-shield"></i>Dashboard
                        </a>
                    <?php else: ?>
                        <a href="../dashboard.php">
                            <i class="fa-solid fa-user"></i> Dashboard
                        </a>
                    <?php endif; ?>
                </li>
                <li>
                    <a href="../logout.php">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<div class="step-container">
    <div class="step-progress-container">
        <div class="step-circles">
            <div class="step-circle-wrapper">
                <div class="step-circle" id="circle-1" style="background-color:#ffc000">1</div>
            </div>
            <div class="step-line"></div>
            <div class="step-circle-wrapper">
                <div class="step-circle" id="circle-2" style="background-color:#ffc000">2</div>
            </div>
            <div class="step-line"></div>
            <div class="step-circle-wrapper">
                <div class="step-circle" id="circle-3" style="background-color:#ffc000">3</div>
            </div>
            <div class="step-line"></div>
            <div class="step-circle-wrapper">
                <div class="step-circle" id="circle-4" style="background-color:#ffc000">4</div>
            </div>
        </div>
    </div>
    <?php
    include '../php/connection.php';

    function isFacilityAvailable($conn, $facilityName, $checkIn, $checkOut)
    {
        $query = "SELECT * FROM facility_reservation 
              WHERE facilityname = ? 
              AND (
                  (checkin < ? AND checkout > ?) OR
                  (checkin <= ? AND checkout >= ?) OR
                  (checkin >= ? AND checkout <= ?)
              )";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssss", $facilityName, $checkOut, $checkIn, $checkIn, $checkOut, $checkIn, $checkOut);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows === 0; // Return true if available
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $name = $_POST['fullname'];

        // Insert into notification_tbl
        $caption = "Created a Facility Reservation";
        $current_time = new DateTime();
        $current_time->modify('-5 hours');
        $formatted_time = $current_time->format("h:i:s A");
        $date = $current_time->format("Y-m-d H:i:s");
        $stmt_notification = $conn->prepare("INSERT INTO notification_tbl (email, name, caption, created_at, date) VALUES (?,?, ?, ?, ?)");
        $stmt_notification->bind_param("sssss", $email, $name, $caption, $formatted_time, $date);
        $stmt_notification->execute();
        $stmt_notification->close();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $facilities = [];

        $facilities[] = [
            'facilityname' => $_POST['facilityname'],
            'check_in' => $_POST['checkin'],
            'check_out' => $_POST['checkout'],
        ];

        // Add additional facilities if provided
        if (isset($_POST['additional_facilities'])) {
            foreach ($_POST['additional_facilities']['facilityname'] as $facilityName) {
                $facilities[] = [
                    'facilityname' => $facilityName,
                    'check_in' => $_POST['checkin'],
                    'check_out' => $_POST['checkout']
                ];
            }
        }

        // Check availability for each facility
        foreach ($facilities as $facility) {
            $facilityName = $facility['facilityname'];
            $checkIn = $facility['check_in'];
            $checkOut = $facility['check_out'];

            if (!isFacilityAvailable($conn, $facilityName, $checkIn, $checkOut)) {
                echo "<script>
                            Swal.fire({
                                title: 'Facility Unavailable',
                                text: 'Facility $facilityName is not available for the selected dates. Select another date, Thank you!',
                                icon: 'warning',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'facility_availability.php';
                                }
                            });
                        </script>";
                exit;
            }
        }

        // Retrieve the first name, middle name, and last name from the POST data
        $fullname = $_POST['fullname'];
        $mode_payment = "gcash";
        $downpayment = $_POST['downpayment'];
        $gcashname = $_POST['gcashname'];
        $gcashnumber = $_POST['gcashnumber'];
        $refnum = $_POST['refnum'];
        $time = ['time'];

        if (!isset($_FILES['photo'])) {
            die("No file was uploaded.");
        }

        if ($_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {
            die("File upload error: " . $_FILES["photo"]["error"]);
        }

        $photo = $_FILES["photo"]["name"];
        if (!move_uploaded_file($_FILES["photo"]["tmp_name"], "../facilitygcash/" . $photo)) {
            die("Failed to move uploaded file.");
        }


        // Insert reservations if all facilities are available
        foreach ($facilities as $facility) {
            $facilityName = $facility['facilityname'];
            $checkIn = $facility['check_in'];
            $checkOut = $facility['check_out'];

            $sql = "INSERT INTO facility_reservation (fullname, email, address, phonenumber, guest_category, event, facilityname, facility_type, checkin, checkout, status, reservation_status, amount, mode_payment, downpayment, gcashname, refnum, photogcash, numguest, gcashnumber, time) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Reserved', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmtInsert = $conn->prepare($sql);

            $reservationStatus = 2; // Define a variable for reservation status
            $stmtInsert->bind_param(
                "sssssssssssssssssiss",
                $fullname,
                $_POST['email'],
                $_POST['address'],
                $_POST['contactnum'],
                $_POST['guest_category'],
                $_POST['event'],
                $facilityName,
                $_POST['facility_type'],
                $checkIn,
                $checkOut,
                $reservationStatus,
                $_POST['total_payment'],
                $mode_payment,
                $downpayment,
                $gcashname,
                $refnum,
                $photo,
                $numguest,
                $gcashnumber,
                $time
            );

            if (!$stmtInsert->execute()) {
                echo "Error: " . $stmtInsert->error;
                exit;
            }
        }

        // If all reservations are successful
        echo "<script>
            Swal.fire({
                title: 'Booking successful!',
                text: 'Your booking has been confirmed.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'homepage.php';
                }
            });
        </script>";
    }

    ?>

    <div class="step-content-container">
        <div class="step-title"
            style="display: flex; justify-content: center; align-items: center; font-size: 24px; margin-bottom: 15px; font-weight: bold;">
            <span style="font-family:'Times New Roman', Times, serif; color: black;"> Step 4: Facility
                Payment</span>
        </div>
        <form method="post" enctype="multipart/form-data">
            <div>
                <input type="hidden" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>" readonly>
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                <input type="hidden" name="address" value="<?php echo htmlspecialchars($address); ?>" readonly>
                <input type="hidden" name="contactnum" value="<?php echo htmlspecialchars($phone); ?>" readonly>
                <input type="hidden" name="numguest" value="<?php echo htmlspecialchars($numguest); ?>" readonly>
            </div>

            <div>
                <input type="hidden" name="checkin" value="<?php echo htmlspecialchars($arrival_date); ?>" readonly>
                <input type="hidden" name="checkout" value="<?php echo htmlspecialchars($departure_date); ?>" readonly>
                <input type="hidden" name="guest_category" value="<?php echo htmlspecialchars($guest_category); ?>"
                    readonly>
                <input type="hidden" name="event" value="<?php echo htmlspecialchars($event); ?>" readonly>
                <input type="hidden" name="numguest" value="<?php echo htmlspecialchars($numguests); ?>" readonly>
                <input type="hidden" name="facility_type" value="<?php echo htmlspecialchars($facilitytype); ?>"
                    readonly>
                <input type="hidden" name="facilityname" value="<?php echo htmlspecialchars($facilityname); ?>"
                    readonly>

                <input type="hidden" name="total_payment" value="<?php echo htmlspecialchars($amount); ?>">
                <input type="hidden" name="timeslot" value="<?php echo htmlspecialchars($time_slot); ?>">
            </div>
            <div class="con" style="display: flex; flex-wrap: wrap; width: 100%; gap: 20px;">
                <div
                    style="display: flex; justify-content: center; align-items: center; border: 1px solid #ccc; border-radius: 5px; flex: 1;">
                    <div style="flex: 1; color: black; padding: 20px; text-align: center; border-radius: 5px;">
                        <img src="qrcode.jpg" alt="QR Code">
                        <div class="name-container" style="margin: 10px 0;">
                            <span style="font-size: 17px; font-weight: 500;">Name: Juan Dela Cruz</span>
                        </div>
                        <hr>
                        <div class="terms-container" style="margin: 10px 0;">
                            <span style="font-size: 17px; font-weight: 500;">Terms and Conditions</span>
                        </div>
                        <p>"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                            incididunt ut
                            labore et
                            dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris
                            nisi
                            ut
                            aliquip
                            ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
                            cillum
                            dolore eu
                            fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui
                            officia
                            deserunt
                            mollit anim id est laborum."</p>
                    </div>
                </div>
                <div
                    style="display: flex; justify-content: center; align-items: center; border: 1px solid #ccc; border-radius: 5px; flex: 1;">
                    <div style="flex: 1; color: black; padding: 20px; text-align: center; border-radius: 5px;">
                        <div class="column" style="flex: 1;">
                            <div class="price-card">
                                <div class="price-header">
                                    <h4>Payment Summary</h4>
                                </div>
                                <div class="price-details">
                                    <div class="price-row">
                                        <span class="label">Total Amount</span>
                                        <span
                                            class="value">₱<?php echo number_format(htmlspecialchars($amount), 2); ?></span>
                                    </div>
                                    <div class="price-divider"></div>
                                    <div class="price-row highlight">
                                        <span class="label">Required Down Payment</span>
                                        <span
                                            class="value">₱<?php echo number_format(htmlspecialchars(($amount) / 2), 2); ?></span>
                                    </div>
                                    <div class="price-footer">
                                        <small>50% of total amount</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="input-field">
                            <label>Gcash Name:</label>
                            <input type="text" name="gcashname"></input>
                        </div>
                        <div class="input-field">
                            <label>Gcash Number</label>
                            <input type="text" name="gcashnumber"></input>
                        </div>
                        <div class="input-field">
                            <label>Amount:</label>
                            <input type="number" name="downpayment" step="0.01"
                                min="<?php echo number_format(($amount / 2), 2, '.', ''); ?>"
                                max="<?php echo number_format($amount, 2, '.', ''); ?>" required>
                        </div>
                        <div class="input-field">
                            <label>Reference number</label>
                            <input type="text" name="refnum"></input>
                        </div>
                        <div class="input-field">
                            Upload Receipt in Gcash:
                            <input type="file" name="photo" id="photo" accept="image/*" required>
                        </div>
                        <div style="margin-top: 20px; display: flex; justify-content:center; align-items: center;
                             gap:10px;">
                            <button type="button" onclick="preventFormResubmission()">Back</button>
                            <button type="submit">Confirm</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    function preventFormResubmission() {
        // Clear POST data by redirecting to the previous page URL directly
        const previousPage = document.referrer || 'index.php';
        window.location.replace(previousPage);
    }
</script>

<script>
    // Add this to your existing JavaScript
    document.addEventListener('DOMContentLoaded', function () {
        const downpaymentInput = document.querySelector('input[name="downpayment"]');

        // Format the input value to have exactly 2 decimal places
        downpaymentInput.addEventListener('change', function () {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });

        // Prevent invalid characters
        downpaymentInput.addEventListener('input', function () {
            // Remove any non-numeric characters except decimal point
            this.value = this.value.replace(/[^\d.]|\.(?=.*\.)/g, '');

            // Ensure only two decimal places
            const parts = this.value.split('.');
            if (parts[1] && parts[1].length > 2) {
                parts[1] = parts[1].substring(0, 2);
                this.value = parts.join('.');
            }
        });
    });
</script>


<footer class="footer">
    <div class="footer-container">
        <div class="footer-row">
            <div class="footer-col">

                <a href="" id="footer-logo">
                    <?php
                    include '../php/connection.php';
                    $query = "SELECT `footer-logo` FROM general_setting_section6";
                    $result = mysqli_query($conn, $query);
                    $row = mysqli_fetch_assoc($result);

                    // Create the path for the image
                    $footer_logo_path = '../homepage_details/' . $row['footer-logo'];

                    // Display the image
                    echo '<img src="' . htmlspecialchars($footer_logo_path) . '" alt="Hostel Logo" style="width: 176px; height: 58.66px;">';
                    ?>
                </a>
                <p id="footer-description">
                    <?php include '../php/connection.php';
                    $query = "SELECT `footer-description` FROM general_setting_section6";
                    $result = mysqli_query($conn, $query);
                    $row = mysqli_fetch_assoc($result);
                    echo $row['footer-description']; ?>
                </p>
            </div>
            <div class="footer-col">
                <h4>Get Help</h4>
                <ul>
                    <li><a href="">FAQs</a></li>
                    <li><a href="">About us</a></li>
                    <li><a href="">Privacy Policy</a></li>

                </ul>
            </div>
            <div class="footer-col">
                <h4>Menu</h4>
                <ul>
                    <li><a href="">Service</a></li>
                    <li><a href="">Room</a></li>
                    <li><a href="">Facility</a></li>
                    <li><a href="">Gallery</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li>
                        <a href="" class="cont">
                            <i class="fa-solid fa-location-dot"></i>Hostel Address
                        </a>
                        <p id="footer-address">
                            <?php include '../php/connection.php';
                            $query = "SELECT `footer-address` FROM general_setting_section6";
                            $result = mysqli_query($conn, $query);
                            $row = mysqli_fetch_assoc($result);
                            echo $row['footer-address']; ?>
                        </p>
                    </li>
                    <li>
                        <a href="" class="cont">
                            <i class="fa-solid fa-envelope"></i>Email Address
                        </a>
                        <p id="footer-email">
                            <?php include '../php/connection.php';
                            $query = "SELECT `footer-email` FROM general_setting_section6";
                            $result = mysqli_query($conn, $query);
                            $row = mysqli_fetch_assoc($result);
                            echo $row['footer-email']; ?>
                        </p>
                    </li>
                    <li><a href="" class="cont">
                            <i class="fa-solid fa-phone"></i>Contact
                        </a>
                        <p id="footer-contact">
                            <?php include '../php/connection.php';
                            $query = "SELECT `footer-contact` FROM general_setting_section6";
                            $result = mysqli_query($conn, $query);
                            $row = mysqli_fetch_assoc($result);
                            echo $row['footer-contact']; ?>
                        </p>
                    </li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Follow us</h4>
                <div class="footer-links">
                    <?php
                    include '../php/connection.php';
                    $query = "SELECT `footer-fb`, `footer-ig`, `footer-tw` FROM general_setting_section6";
                    $result = mysqli_query($conn, $query);
                    $row = mysqli_fetch_assoc($result);
                    ?>
                    <a href="<?php echo htmlspecialchars($row['footer-fb']); ?>" id="footer-fb" target="_blank"><i
                            class="bi bi-facebook"></i></a>
                    <a href="<?php echo htmlspecialchars($row['footer-ig']); ?>" id="footer-ig" target="_blank"><i
                            class="bi bi-instagram"></i></a>
                    <a href="<?php echo htmlspecialchars($row['footer-tw']); ?>" id="footer-tw" target="_blank"><i
                            class="bi bi-twitter-x"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>
<section class="copyright-footer">
    <span>2024 All Rights Reserved</span>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Add hamburger menu to DOM
        const header = document.querySelector('.header');
        const menuToggle = document.createElement('div');
        menuToggle.className = 'menu-toggle';
        menuToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';

        // Function to handle responsive behavior
        function handleResponsiveHeader() {
            const screenWidth = window.innerWidth;

            // Show toggle only when screen width is 425px or less
            if (screenWidth <= 425) {
                if (!header.contains(menuToggle)) {
                    header.insertBefore(menuToggle, header.firstChild);
                }
                menuToggle.style.display = 'block';
            } else {
                if (header.contains(menuToggle)) {
                    menuToggle.style.display = 'none';
                }
            }
        }

        // Initial check
        handleResponsiveHeader();

        // Listen for window resize
        window.addEventListener('resize', handleResponsiveHeader);

        // Toggle navigation menu
        menuToggle.addEventListener('click', function () {
            const navItems = document.querySelector('.navigation-items');
            navItems.classList.toggle('active');
        });

        // Toggle profile dropdown
        const profileIcon = document.getElementById('down-icon');
        if (profileIcon) {
            profileIcon.addEventListener('click', function (e) {
                e.stopPropagation();
                const profileLink = document.querySelector('.profile-link');
                profileLink.classList.toggle('show');
            });
        }

        // Close menus when clicking outside
        document.addEventListener('click', function (e) {
            const profileLink = document.querySelector('.profile-link');
            const navItems = document.querySelector('.navigation-items');
            const profileIcon = document.getElementById('down-icon');

            if (profileLink && !profileLink.contains(e.target) &&
                profileIcon && !profileIcon.contains(e.target)) {
                profileLink.classList.remove('show');
            }

            if (navItems && !navItems.contains(e.target) &&
                menuToggle && !menuToggle.contains(e.target)) {
                navItems.classList.remove('active');
            }
        });
    });
</script>

<script>
    const sortDownIcon = document.querySelector('.navigation .profile-con');
    const dropdownProfile = document.querySelector('.navigation .profile-link');

    sortDownIcon.addEventListener('click', function (e) {
        e.stopPropagation(); // Prevent the click from bubbling up to the window
        dropdownProfile.classList.toggle('show');
    });

    window.addEventListener('click', function (e) {
        if (!dropdownProfile.contains(e.target) && !sortDownIcon.contains(e.target)) {
            if (dropdownProfile.classList.contains('show')) {
                dropdownProfile.classList.remove('show');
            }
        }
    });
</script>