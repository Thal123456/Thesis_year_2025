<?php session_start();
include '../php/connection.php';
$arrival_date = isset($_GET['arrival_date']) ?
    $_GET['arrival_date'] : '';
$departure_date = isset($_GET['departure_date']) ? $_GET['departure_date'] : '';
$arrival_time = isset($_GET['arrival_time']) ? $_GET['arrival_time'] : '';
$departure_time = isset($_GET['departure_time']) ? $_GET['departure_time'] : '';
if
($_SERVER['REQUEST_METHOD'] === 'POST') {
    $arrival_date = $_POST['arrival_date'];
    $departure_date = $_POST['departure_date'];
}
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
        z-index: 777;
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

    .footer {
        padding: 40px 50px 10px 50px;
        transition: 0.5s ease;
        background-color: #1c2531;
        box-shadow: 0px -15px 4px -1px rgba(0, 0, 0, 0.13);
        -webkit-box-shadow: 1px -4px 8px 0px rgb(0 0 0 / 27%);
        -moz-box-shadow: 0px -15px 4px -1px rgba(0, 0, 0, 0.13);
    }

    .footer-container {
        max-width: 1500px;
        margin: auto;
    }

    .footer-row {
        display: flex;
        flex-wrap: wrap;
    }

    .footer-col {
        width: 20%;
        padding: 0 15px;
    }

    .footer-col img {
        width: 150px;
    }

    .footer-col p {
        color: #bbbbbb;
        font-size: 0.6rem;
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

    ul {
        list-style: none;
    }

    .footer-col ul li .cont {
        color: #f0b402;
    }

    .footer-col ul li a:hover {
        color: white;
        padding-left: 8px;
    }

    .footer-col ul li p {
        margin-top: 5px;
        margin-left: 20px;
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

    .footer-col ul li:not(:last-child) {
        margin-bottom: 10px;
    }



    /* ------------------------------         MAIN CONTENT        ----------------------------------------*/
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

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    th {
        background-color: #afaeae61;
        color: #000000;
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
        font-family: 'Times New Roman', Times, serif;
    }


    td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
        color: black;
        font-family: 'Times New Roman', Times, serif;
        font-size: 15px;
    }



    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    #personal-info-form {
        width: 100%;
    }

    .mod label {
        font-family: 'Times New Roman', Times, serif;
        color: black;
    }

    .modal-content {
        background-color: #fefefe;
        margin: 4% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 500px;
    }


    #galleryModal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4);
    }

    .input-field {
        margin: 10px 0;
    }

    .input-field label {
        font-size: 17px;
    }


    .input-field input {
        width: 100%;
        padding: 8px 15px;
        border: 1px solid #ddd;
        border-radius: 0px;
        font-size: 13px;
        margin-top: 5px;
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
    }

    .main-card-container {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        padding: 20px;
        gap: 26px;
    }

    .card {
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 15px 15px 0 15px;
        width: 360px;
        display: inline-block;
        vertical-align: top;
        overflow: hidden;
        transition: 0.5s;
    }

    .card:hover {
        transform: scale(1.05);
    }

    .card-img {
        width: 100%;
        height: 250px;
        border-radius: 8px 8px 0 0;
    }

    .card-content {
        padding: 15px 15px 5px 15px;
        background-color: #fff;
    }

    .card-content h3 {
        margin: 0 0 10px;
        color: #333;
    }

    .card-content p {
        margin: 5px 0;
        color: #555;
        font-size: 14px;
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

    .photo-container {
        position: relative;
        cursor: pointer;
    }

    .photo-count {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
    }



    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .gallery-modal {
        max-width: 600px;
        width: 90%;
        background: white;
        margin: 40px auto;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        position: relative;
    }

    .gallery-close {
        position: absolute;
        right: 20px;
        top: 20px;
        font-size: 28px;
        color: #1c2531;
        cursor: pointer;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255);
        border-radius: 50%;
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .gallery-close:hover {
        background: #1c2531;
        color: white;
        transform: rotate(90deg);
    }

    .gallery-container {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .gallery-main {
        width: 100%;
        height: 500px;
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        background: #f8f9fa;
    }

    .gallery-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .nav-button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.9);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        z-index: 2;
    }

    .nav-button:hover {
        background: #1c2531;
        color: white;
    }

    .nav-button.prev {
        left: 20px;
    }

    .nav-button.next {
        right: 20px;
    }

    .nav-button i {
        font-size: 24px;
    }

    .image-counter {
        position: absolute;
        bottom: 20px;
        right: 20px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .gallery-thumbnails {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding: 10px 0;
        scrollbar-width: thin;
        scrollbar-color: #1c2531 #f0f0f0;
    }

    .gallery-thumbnails::-webkit-scrollbar {
        height: 6px;
    }

    .gallery-thumbnails::-webkit-scrollbar-track {
        background: #f0f0f0;
        border-radius: 10px;
    }

    .gallery-thumbnails::-webkit-scrollbar-thumb {
        background: #1c2531;
        border-radius: 10px;
    }

    .gallery-thumbnail {
        width: 120px;
        height: 80px;
        object-fit: cover;
        cursor: pointer;
        border-radius: 6px;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .gallery-thumbnail:hover {
        transform: translateY(-2px);
    }

    .gallery-thumbnail.active {
        border-color: #0175FE;
        box-shadow: 0 4px 12px rgba(1, 117, 254, 0.2);
    }

    .room-details {
        margin-top: 24px;
        padding: 24px;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid #0175FE;
    }

    .room-details h3 {
        color: #1c2531;
        margin: 0 0 16px 0;
        font-size: 24px;
    }

    .room-details p {
        color: #6c757d;
        margin: 8px 0;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /*------------------*/

    .no-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f5f5f5;
        color: #666;
        font-size: 1.2em;
    }

    .error-message {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fee;
        color: #c00;
        font-size: 1.2em;
    }

    .photo-container-view {
        position: relative;
        width: 100%;
        height: 500px;
        margin-bottom: 24px;
        overflow: hidden;
    }

    .photo-slider {
        width: 100%;
        height: 100%;
        position: relative;
    }

    .image-container-view {
        width: 100%;
        height: 100%;
        display: flex;
        transition: transform 0.4s ease-in-out;
    }

    .slide-image {
        min-width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0, 0, 0, 0.5);
        color: white;
        padding: 16px;
        border: none;
        cursor: pointer;
        font-size: 18px;
        z-index: 2;
        transition: background 0.3s;
    }

    .slider-btn:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    .prev {
        left: 10px;
    }

    .next {
        right: 10px;
    }

    .dots-container {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 8px;
    }

    .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: background 0.3s;
    }

    .dot.active {
        background: white;
    }

    .nav-button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: black;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        z-index: 2;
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
        margin-top: 120px;

    }

    .step-progress-container {
        border: 1px solid #ccc;
        padding: 20px 37px;
        width: 80%;
    }

    .step-content-container {
        border: 1px solid #ccc;
        padding: 10px 20px 20px 20px;
        width: 80%;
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
            margin-top: 30px;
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
    }

    .pricing-details {
        margin-top: 10px;
    }

    .price-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 10px;
    }

    .price-item {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .price-item p {
        margin: 5px 0;
    }

    .price-item strong {
        color: #333;
    }
</style>

<?php include '../includes/head.php'; ?>
<title> Check Facility Availability | Hostel Management </title>
<link rel="icon" href="../assets/img/logo_tab.png" type="x-icon">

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
                <div class="step-circle" id="circle-2">2</div>
            </div>
            <div class="step-line"></div>
            <div class="step-circle-wrapper">
                <div class="step-circle" id="circle-3">3</div>
            </div>
            <div class="step-line"></div>
            <div class="step-circle-wrapper">
                <div class="step-circle" id="circle-4">4</div>
            </div>
        </div>
    </div>
    <div class="step-content-container">
        <div class="step-title-container">
            <span class="step-title-text">Step 1:
                Check
                Availability in Facility</span>
        </div>

        <form id="personal-info-form" onsubmit="return handleNext();">
            <div class="dates-container">
                <p id="available-dates">Available Rooms for:
                    <?php
                    // Assuming $arrival_date and $departure_date are already provided from user input
                    echo htmlspecialchars($arrival_date) . ' to ' . htmlspecialchars($departure_date);
                    ?>
                </p>
            </div>


            <input type="hidden" id="arrival" value="<?php echo htmlspecialchars($arrival_date); ?>" required>
            <input type="hidden" id="departure" value="<?php echo htmlspecialchars($departure_date); ?>" required>

            <div class="main-card-container">
                <?php
                $sql = "
                SELECT 
                    fm.add_facility_id,
                    fm.photos,
                    fm.facilityname, 
                    fm.facilitytype,
                    fm.facilitycapacity, 
                    fm.inside_price_short,
                    fm.inside_price_long,
                    fm.outside_price_short,
                    fm.outside_price_long,
                    fm.status AS facility_management_status,
                    MAX(fr.status) AS reservation_status,
                    CASE
                        WHEN EXISTS (
                            SELECT 1
                            FROM facility_reservation fr2
                            WHERE fr2.facilityname = fm.facilityname
                            AND fr2.status IN ('Reserved','checkout','checkin', 'occupied')
                            AND (
                                (fr2.checkin BETWEEN '$arrival_date' AND '$departure_date') 
                                OR (fr2.checkout BETWEEN '$arrival_date' AND '$departure_date')
                                OR ('$arrival_date' BETWEEN fr2.checkin AND fr2.checkout)
                            )
                        ) THEN 'dirty'
                        ELSE NULL
                    END as facility_status
                FROM
                    add_facility_management fm
                LEFT JOIN
                    facility_reservation fr ON fm.facilityname = fr.facilityname
                    AND fr.status IN ('checkin', 'occupied')
                GROUP BY
                    fm.facilityname, 
                    fm.photos, 
                    fm.facilitytype, 
                    fm.facilitycapacity, 
                    fm.inside_price_short,
                    fm.inside_price_long,
                    fm.outside_price_short,
                    fm.outside_price_long,
                    fm.status 
            ";

                $result = $conn->query($sql);

                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <div class="card">
                            <?php
                            // Handle photos - check if it's JSON first
                            $photoArray = [];
                            if (!empty($row['photos'])) {
                                $photoData = json_decode($row['photos'], true);
                                if (json_last_error() === JSON_ERROR_NONE) {
                                    // If it's valid JSON
                                    $photoArray = $photoData;
                                } else {
                                    // If it's not JSON, treat it as comma-separated string
                                    $photoArray = array_filter(explode(',', $row['photos']));
                                }
                            }

                            // Get first photo if available
                            $firstPhoto = !empty($photoArray) ? trim($photoArray[0]) : '';
                            $fullImagePath = '../addfacility/' . htmlspecialchars($firstPhoto);

                            // Prepare photos for data attribute
                            $photosJson = htmlspecialchars(json_encode($photoArray), ENT_QUOTES, 'UTF-8');

                            if (file_exists($fullImagePath) && $firstPhoto) {
                                echo "<div class='photo-container' onclick='openGalleryModal($photosJson, " . htmlspecialchars($row['add_facility_id']) . ")'>
                <img src='{$fullImagePath}' alt='Facility Image' class='card-img' 
                    onerror=\"this.onerror=null; this.src='path/to/default-facility-image.jpg';\">
                " . (count($photoArray) > 1 ? "<div class='photo-count'>+" . (count($photoArray) - 1) . " more</div>" : "") . "
              </div>";
                            } else {
                                echo "<div style='height: 150px; width: 100%; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;'>
                <span style='color: #666;'>No Image Available</span>
              </div>";
                            }
                            ?>
                            <br>
                            <br>
                            <hr>
                            <div class="card-content">
                                <h3><?php echo htmlspecialchars($row['facilityname']); ?></h3>
                                <p>Facility Type: <?php echo htmlspecialchars($row['facilitytype']); ?></p>
                                <p>Capacity: <?php echo htmlspecialchars($row['facilitycapacity']); ?></p>
                                <div class="pricing-details">
                                    <div class="price-grid">
                                        <div class="price-item">
                                            <p><strong>Inside Rates:</strong></p>
                                            <p>3-4 Hrs: ₱<?php echo htmlspecialchars($row['inside_price_short']); ?></p>
                                            <p>5-8 Hrs: ₱<?php echo htmlspecialchars($row['inside_price_long']); ?></p>
                                        </div>
                                        <div class="price-item">
                                            <p><strong>Outside Rates:</strong></p>
                                            <p>3-4 Hrs: ₱<?php echo htmlspecialchars($row['outside_price_short']); ?></p>
                                            <p>5-8 Hrs: ₱<?php echo htmlspecialchars($row['outside_price_long']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                if ($row['facility_management_status'] == 'Maintenance') {
                                    $statusColor = '#FF0000';
                                    $statusText = 'Maintenance';
                                    $isOccupied = true;
                                } elseif (isset($row['reservation_status']) && $row['reservation_status'] == 'checkin') {
                                    $statusColor = '#F66E09';
                                    $statusText = 'Occupied';
                                    $isOccupied = true;
                                } elseif ($row['facility_status'] == 'dirty') {
                                    $statusColor = '#808080';
                                    $statusText = 'Not Available';
                                    $isOccupied = true;
                                } else {
                                    $statusColor = '#00A21A';
                                    $statusText = 'Available';
                                    $isOccupied = false;
                                }

                                echo "<p style='color: $statusColor;'><strong>Status: $statusText</strong></p>";
                                ?>
                                <p>
                                    <?php
                                    if ($row['facility_management_status'] == 'Maintenance') {
                                        echo "<hr>";
                                        echo "<div class='btn-contain' style='display: flex; align-items: center; justify-content: end; margin-top: 10px;'>";
                                        echo "<span style='background: #FF0000; color: white; font-size: 14px; padding: 10px 20px; border-radius: 20px; text-decoration: none;'>Out of Order</span>";
                                        echo "</div";
                                    } else {
                                        ?>
                                    <form method=" POST" style="display: inline;">
                                        <input type="hidden" name="facilityname"
                                            value="<?php echo htmlspecialchars($row['facilityname']); ?>">
                                        <input type="hidden" name="facilitytype"
                                            value="<?php echo urlencode(htmlspecialchars($row['facilitytype'])); ?>">
                                        <input type="hidden" name="arrival_date"
                                            value="<?php echo htmlspecialchars($arrival_date); ?>">
                                        <input type="hidden" name="departure_date"
                                            value="<?php echo htmlspecialchars($departure_date); ?>">
                                        <hr>
                                        <div class="btn-contain"
                                            style="display:flex; align-items: center; justify-content: end; margin-top: 10px;">
                                            <button type="button"
                                                onclick="location.href='facility_availability.php?facilityname=<?php echo htmlspecialchars($row['facilityname']); ?>&facilitytype=<?php echo urlencode(htmlspecialchars($row['facilitytype'])); ?>&arrival_date=<?php echo urlencode(htmlspecialchars($arrival_date)); ?>&departure_date=<?php echo urlencode(htmlspecialchars($departure_date)); ?>';"
                                                style="background: <?php echo ($isOccupied ? '#ccc' : '#01968F'); ?>; 
                                                       color: <?php echo ($isOccupied ? '#666' : 'white'); ?>; 
                                                       font-size: 14px; 
                                                       padding: 10px 20px; 
                                                       border-radius: 20px; 
                                                       text-decoration: none; 
                                                       pointer-events: <?php echo ($isOccupied ? 'none' : 'auto'); ?>;">
                                                <?php echo ($statusText == 'Not Available' ? 'Fully Booked' : ($isOccupied ? 'Fully Booked' : 'Book Now')); ?>
                                            </button>
                                        </div>
                                    </form>
                                    <?php
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                        <?php
                    }
                    $result->free(); // Free the result set
                } else {
                    echo "Error fetching rooms: " . $conn->error;
                }
                ?>
            </div>
            <div class="btn-foot" style="display: flex; align-items: center; justify-content:end; padding-right: 20px;">
                <button type="button" onclick="window.history.back()">Back</button>
                <button type="button"
                    onclick="location.href='check_availability.php?arrival_date=<?php echo urlencode($arrival_date); ?>&departure_date=<?php echo urlencode($departure_date); ?>';">Room
                    Availability</button>
            </div>
        </form>
    </div>
</div>

<div id="galleryModal" class="modal">
    <div class="modal-content gallery-modal">
        <span class="gallery-close" onclick="closeGalleryModal()">&times;</span>
        <div class="gallery-container">
            <div class="gallery-main">
                <button class="nav-button prev" onclick="navigateImage(-1)">
                    <i class='bx bx-chevron-left'></i>
                </button>
                <img id="mainImage" src="" alt="Room Photo">
                <button class="nav-button next" onclick="navigateImage(1)">
                    <i class='bx bx-chevron-right'></i>
                </button>
                <div class="image-counter">
                    <span id="currentImageIndex">1</span>/<span id="totalImages">1</span>
                </div>
            </div>
            <div class="gallery-thumbnails" id="thumbnailContainer">
                <!-- Thumbnails will be inserted here -->
            </div>
        </div>
    </div>
</div>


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
    let currentImageIndex = 0;
    let galleryImages = [];

    function openGalleryModal(photos, roomId) {
        const modal = document.getElementById('galleryModal');
        const mainImage = document.getElementById('mainImage');
        const thumbnailContainer = document.getElementById('thumbnailContainer');

        // Reset and store images array
        currentImageIndex = 0;
        galleryImages = photos.map(photo => '../addfacility/' + photo.trim());

        // Clear existing thumbnails
        thumbnailContainer.innerHTML = '';

        // Update image counter
        updateImageCounter();

        // Set up the main image and thumbnails
        galleryImages.forEach((fullPath, index) => {
            // Create thumbnail
            const thumb = document.createElement('img');
            thumb.src = fullPath;
            thumb.className = 'gallery-thumbnail' + (index === 0 ? ' active' : '');
            thumb.onclick = () => {
                currentImageIndex = index;
                updateMainImage();
                updateThumbnailStates();
                updateImageCounter();
            };
            thumbnailContainer.appendChild(thumb);

            // Set first image as main image
            if (index === 0) {
                mainImage.src = fullPath;
            }
        });

        // Fetch and display room details
        fetch('view_room_status.php?id=' + roomId)
            .then(response => response.json())
            .then(data => {
                const detailsContainer = document.getElementById('galleryRoomDetails');
                detailsContainer.innerHTML = `
                <h3>Room ${data.roomnumber}</h3>
                <p><i class='bx bx-building-house'></i> Type: ${data.roomtype}</p>
                <p><i class='bx bx-user'></i> Capacity: ${data.roomcapacity}</p>
                <p><i class='bx bx-money'></i> Price: ${data.roomprice}</p>
                <p><i class='bx bx-bed'></i> Bed Type: ${data.bedtype}</p>
            `;
            });

        modal.style.display = 'block';
    }

    function navigateImage(direction) {
        currentImageIndex = (currentImageIndex + direction + galleryImages.length) % galleryImages.length;
        updateMainImage();
        updateThumbnailStates();
        updateImageCounter();
        scrollThumbnailIntoView();
    }

    function updateMainImage() {
        const mainImage = document.getElementById('mainImage');
        mainImage.src = galleryImages[currentImageIndex];
    }

    function updateThumbnailStates() {
        const thumbnails = document.querySelectorAll('.gallery-thumbnail');
        thumbnails.forEach((thumb, index) => {
            thumb.classList.toggle('active', index === currentImageIndex);
        });
    }

    function updateImageCounter() {
        document.getElementById('currentImageIndex').textContent = currentImageIndex + 1;
        document.getElementById('totalImages').textContent = galleryImages.length;
    }

    function scrollThumbnailIntoView() {
        const activeThumbnail = document.querySelector('.gallery-thumbnail.active');
        if (activeThumbnail) {
            activeThumbnail.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest',
                inline: 'center'
            });
        }
    }

    function closeGalleryModal() {
        document.getElementById('galleryModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function (event) {
        const modal = document.getElementById('galleryModal');
        if (event.target == modal) {
            closeGalleryModal();
        }
    }

    // Add keyboard navigation
    document.addEventListener('keydown', function (event) {
        if (document.getElementById('galleryModal').style.display === 'block') {
            if (event.key === 'ArrowLeft') {
                navigateImage(-1);
            } else if (event.key === 'ArrowRight') {
                navigateImage(1);
            } else if (event.key === 'Escape') {
                closeGalleryModal();
            }
        }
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