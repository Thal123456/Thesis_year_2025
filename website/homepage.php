<?php
session_start();
include '../php/connection.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT fullname, profile FROM user_tbl WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($full_name, $profile); // Bind result to full_name variable
    $stmt->fetch();

    $profile_picture_path = '../profile/' . $profile;
    $stmt->close();

} else {
    $full_name = ''; // Default value if user is not logged in
}

$arrival_date = isset($_GET['arrival_date']) ? $_GET['arrival_date'] : '';
$departure_date = isset($_GET['departure_date']) ? $_GET['departure_date'] : '';


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hostel Management</title>
    <link rel="stylesheet" href="homepages.css" />
    <!-- For Tab Icon -->
    <link rel="icon" href="../assets/img/logo_tab.png" type="x-icon">

    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>

    <!-- Add icon library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <!-- Option 1: Include in HTML -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.css"
        integrity="sha512-UTNP5BXLIptsaj5WdKFrkFov94lDx+eBvbKyoe1YAfjeRPC+gT5kyZ10kOHCfNZqEui1sxmqvodNUx3KbuYI/A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
        integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"
        integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>
    <style>
        html,
        body {
            overflow-x: hidden;
            width: 100%;
            position: relative;
            margin: 0;
            padding: 0;
        }

        .owl-carousel .item {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .owl-carousel .item img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .owl-carousel .item:hover img {
            transform: scale(1.05);
        }

        .owl-nav button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.8) !important;
            border-radius: 50% !important;
            width: 40px;
            height: 40px;
        }

        .owl-prev {
            left: 10px;
        }

        .owl-next {
            right: 10px;
        }

        #privacyPolicyModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        #modalContent {
            position: relative;
            top: 4%;
            background-color: white;
            margin: 0 auto;
            width: 50%;
            border-radius: 5px;
        }

        .modal-footer {
            text-align: right;
            padding-bottom: 10px;
            margin-right: 10px;
        }


        .close-button {
            background-color: grey;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 15px;
            cursor: pointer;
        }

        .testimonial-heading {
            text-align: center;
            margin-bottom: 20px;
            /* Space below the heading */
        }

        .review-card-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            /* Space between review cards */
            padding: 20px;
            /* Padding around the container */
        }

        .review-card {
            border: 1px solid #ddd;
            /* Light gray border */
            border-radius: 8px;
            /* Rounded corners */
            padding: 15px;
            /* Inner spacing */
            background-color: #f9f9f9;
            /* Light background color */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Subtle shadow for depth */
        }

        .review-card h3 {
            margin: 0 0 10px 0;
            /* Margin below the name */
            font-size: 18px;
            /* Font size for the name */
        }

        .review-card h2 {
            margin: 0 0 10px 0;
            /* Margin below the item type */
            font-size: 16px;
            /* Font size for the item type */
            color: #555;
            /* Darker color for item type */
        }

        .review-card p {
            margin: 5px 0;
            /* Margin for paragraphs */
            font-size: 14px;
            /* Font size for comments and ratings */
        }

        .review-card button {
            background-color: #ff4d4d;
            /* Red background for remove button */
            color: white;
            /* White text */
            border: none;
            /* No border */
            border-radius: 5px;
            /* Rounded corners */
            padding: 8px 12px;
            /* Padding for button */
            cursor: pointer;
            /* Pointer cursor on hover */
            transition: background-color 0.3s;
            /* Smooth transition */
        }

        .review-card button:hover {
            background-color: #e60000;
            /* Darker red on hover */
        }

        .footer-col ul li p {
            font-size: 12px;
            text-transform: capitalize;
            text-decoration: none;
            font-weight: 300;
            color: #bbbbbb;
            display: block;
            transition: all 0.3s ease;
        }

        .footer-col ul li p {
            margin-top: 5px;
            margin-left: 0;
        }

        #sss {
            margin-right: 10px;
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

        .main-logo {
            width: 176px;
            height: 58.66px;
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

        .right img {
            width: 596px;
            height: 447px;
        }

        .box {
            width: 420px;
            height: 280px;
        }

        .cf-icon-svg {
            width: 64px;
            height: 64px;
        }

        .box p {
            font-size: 13px;
        }

        .user-info span {
            color: white;
        }

        #down-icon {
            color: white;
        }

        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: rgba(0, 0, 0, 0.5);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .scroll-top.active {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top:hover {
            background-color: rgba(0, 0, 0, 0.8);
            transform: translateY(-3px);
        }

        .scroll-top i {
            color: white;
            font-size: 20px;
        }
    </style>
</head>

<body>
    <header>
        <div class="logo-container">
            <a href="" class="brand" id="hostel-logo">
                <?php
                include '../php/connection.php';
                $query = "SELECT hostel_logo FROM general_setting";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);

                // Create the path for the image
                $hostel_logo_path = '../homepage_details/' . $row['hostel_logo'];

                // Display the image
                echo '<img src="' . htmlspecialchars($hostel_logo_path) . '" alt="Hostel Logo" class = "main-logo">';
                ?>
            </a>
        </div>
        <div class="menu-btn"></div>
        <div class="navigation">
            <div class="navigation-items">
                <a class="links" href="" id="homepagelink">Home</a>
                <a class="links" href="" id="aboutpagelink">About</a>
                <a class="links" href="" id="servicepagelink">Service</a>
                <a class="links" href="" id="roompagelink">Room</a>
                <a class="links" href="" id="facilitypagelink">Facility</a>
                <a class="links" href="" id="gallerypagelink">Gallery</a>
                <a class="links-book" href="" id="bookpagelink">Book Now</a>
            </div>
            <div class="profile-con">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <img src="<?php echo htmlspecialchars($profile_picture_path); ?>" alt="Profile Picture"
                        style="width: 40px; height: auto; border-radius: 50%;">
                    <div class="user-info">
                        <span>Welcome, </span><br>
                        <span><?php echo htmlspecialchars($full_name); ?></span>
                    </div>
                    <i class="fa-solid fa-sort-down" id="down-icon"></i>
                <?php else: ?>
                    <a class="btn-link" id="loginStop" href="../assets/user_login.php">Login</a>
                    <a class="btn-link-sign" id="signupStop" href="../assets/user_registration.php">Signup</a>
                <?php endif; ?>
            </div>
            <script>
                document.getElementById('loginStop').addEventListener('click', function (event) {
                    // Prevent any default behavior that might affect the dropdown
                    event.stopPropagation();
                });

                document.getElementById('signupStop').addEventListener('click', function (event) {
                    // Prevent any default behavior that might affect the dropdown
                    event.stopPropagation();
                });
            </script>
            <?php
            if (isset($_SESSION['user_id'])) {
                $user_id = $_SESSION['user_id'];
                $stmt = $conn->prepare("SELECT permission FROM user_tbl WHERE user_id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $stmt->bind_result($user_permission); // Bind result to full_name variable
                $stmt->fetch();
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

            <div class="profile-link">
                <ul>
                    <li><a href="../user_side/user_dashboard.php"><i class="fa-solid fa-user"></i>Dashboard</a></li>
                    <li><a href="../logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </header>
    <section class="home" id="homepage">
        <?php
        include '../php/connection.php';
        $query = "SELECT `first-video`, `second-video`, `third-video` FROM general_setting";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);

        // Create paths for videos
        $first_video_path = '../homepage_details/' . $row['first-video'];
        $second_video_path = '../homepage_details/' . $row['second-video'];
        $third_video_path = '../homepage_details/' . $row['third-video'];
        ?>

        <video class="video-slide active" id="first-video" autoplay muted loop>
            <source src="<?php echo htmlspecialchars($first_video_path); ?>" type="video/mp4">
        </video>
        <video class="video-slide" id="second-video" autoplay muted loop>
            <source src="<?php echo htmlspecialchars($second_video_path); ?>" type="video/mp4">
        </video>
        <video class="video-slide" id="third-video" autoplay muted loop>
            <source src="<?php echo htmlspecialchars($third_video_path); ?>" type="video/mp4">
        </video>
        <div class="content active">
            <h1 class="facility-h" id="first-title">
                <?php include '../php/connection.php';
                $query = "SELECT `first-title` FROM general_setting";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);
                echo $row['first-title']; ?>
            </h1>
            <p class="facility-p" id="first-description">
                <?php include '../php/connection.php';
                $query = "SELECT `first-description` FROM general_setting";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);
                echo $row['first-description']; ?>
            </p>
            <a href="">Read More</a>
        </div>
        <div class="content">
            <h1 id="second-title">
                <?php include '../php/connection.php';
                $query = "SELECT `second-title` FROM general_setting";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);
                echo $row['second-title']; ?>
            </h1>
            <p id="second-description">
                <?php include '../php/connection.php';
                $query = "SELECT `second-description` FROM general_setting";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);
                echo $row['second-description']; ?>
            </p>
            <a href="">Read More</a>
        </div>
        <div class="content">
            <h1 id="third-title">
                <?php include '../php/connection.php';
                $query = "SELECT `third-title` FROM general_setting";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);
                echo $row['third-title']; ?>
            </h1>
            <p id="third-description">
                <?php include '../php/connection.php';
                $query = "SELECT `third-description` FROM general_setting";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);
                echo $row['third-description']; ?>
            </p>
            <a href="">Read More</a>
        </div>
        <div class="media-icons">
            <?php
            include '../php/connection.php';
            $query = "SELECT `facebook-link`, `instagram-link`, `twitter-link` FROM general_setting";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            ?>
            <a href="<?php echo htmlspecialchars($row['facebook-link']); ?>" id="facebook-link" target="_blank"><i
                    class="bi bi-facebook"></i></a>
            <a href="<?php echo htmlspecialchars($row['instagram-link']); ?>" id="instagram-link" target="_blank"><i
                    class="bi bi-instagram"></i></a>
            <a href="<?php echo htmlspecialchars($row['twitter-link']); ?>" id="twitter-link" target="_blank"><i
                    class="bi bi-twitter-x"></i></a>
        </div>
        <div class="slider-navigation">
            <div class="nav-btn active"></div>
            <div class="nav-btn"></div>
            <div class="nav-btn"></div>
        </div>
        <div class="scroll-top">
            <i class="bi bi-arrow-up"></i>
        </div>
    </section>

    <section class="book" id="bookpage">
        <div class="container flex-space">
            <div class="text">
                <h1 class="book-title"><span>Book </span> Your Rooms</h1>
            </div>
            <div class="form">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form action="check_availability.php" method="POST" class="grid"
                        style="display: flex; align-items:center; justify-content: center; gap: 20px;">
                        <div style="width: 191.04px;">
                            <h1>Arrival Date</h1>
                            <input type="date" name="arrival_date" id="arrival_date" placeholder="Arrival Date"
                                class="input-submit" required />
                        </div>
                        <div style="width: 191.04px;">
                            <h1>Departure Date</h1>
                            <input type="date" name="departure_date" id="departure_date" placeholder="Departure Date"
                                class="input-submit" required />
                        </div>
                        <div>
                            <input type="submit" value="Check Availability" class="check-submit"
                                onclick="return validateDates();" />
                        </div>
                    </form>
                <?php else: ?>
                    <form action="" class="grid">
                        <div>
                            <h1>Arrival Date</h1>
                            <input type="date" placeholder="Arrival Date" class="input-submit" />
                        </div>
                        <div>
                            <h1>Departure Date</h1>
                            <input type="date" placeholder="Departure Date" class="input-submit" />
                        </div>
                        <div>
                            <h1>Adult</h1>
                            <input type="number" placeholder="Adults" class="input-submit" />
                        </div>
                        <div>
                            <h1>Child</h1>
                            <input type="number" placeholder="Children" class="input-submit" />
                        </div>
                        <div>
                            <h1>Room</h1>
                            <input type="number" placeholder="Rooms" class="input-submit" />
                        </div>
                        <div>
                            <input type="submit" value="Check Availability" class="check-submit"
                                onclick="return checkLogin();" />
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script>
        function checkLogin() {
            <?php if (!isset($_SESSION['user_id'])): ?>
                alert("Log in first");
                window.location.href = '../assets/user_login.php';
                return false;
            <?php endif; ?>
            document.querySelector('form').submit(); // Adjust this if you have multiple forms
        }

        function validateDates() {
            const arrivalDate = new Date(document.getElementById('arrival_date').value);
            const departureDate = new Date(document.getElementById('departure_date').value);
            const today = new Date();

            today.setHours(0, 0, 0, 0);

            if (arrivalDate < today) {
                alert("Arrival date cannot be in the past. Please select today or a future date.");
                return false;
            }

            if (departureDate < today) {
                alert("Departure date cannot be in the past. Please select today or a future date.");
                return false;
            }

            if (departureDate < arrivalDate) {
                alert("Departure date is in the future. Please check your selected date first.");
                return false;
            }

            if (arrivalDate.getTime() === departureDate.getTime()) {
                alert("Arrival and departure dates cannot be the same. Please select different dates.");
                return false;
            }

            return true;
        }
    </script>

    <section class="about" id="aboutpage">
        <div class="container-flex">
            <div class="left">
                <div class="heading">
                    <h1 id="header-title">
                        <?php
                        include '../php/connection.php';
                        $query = "SELECT `header-title` FROM general_setting_section2";
                        $result = mysqli_query($conn, $query);
                        $row = mysqli_fetch_assoc($result);
                        echo htmlspecialchars($row['header-title']);
                        ?>
                    </h1>
                    <h2 id="website-name">
                        <?php
                        $query = "SELECT `website-name` FROM general_setting_section2";
                        $result = mysqli_query($conn, $query);
                        $row = mysqli_fetch_assoc($result);
                        echo htmlspecialchars($row['website-name']);
                        ?>
                    </h2>
                </div>
                <p>
                    <?php
                    $query = "SELECT `website-description` FROM general_setting_section2";
                    $result = mysqli_query($conn, $query);
                    $row = mysqli_fetch_assoc($result);
                    echo htmlspecialchars($row['website-description']);
                    ?>
                </p>
                <button class="primary-btn">Read More</button>
            </div>
            <div class="right">


                <?php
                include '../php/connection.php';
                $query = "SELECT `hostel-image` FROM general_setting_section2";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);

                // Create the path for the image
                $hostel_image_path = '../homepage_details/' . $row['hostel-image'];

                // Display the image
                echo '<img src="' . htmlspecialchars($hostel_image_path) . '" alt="Hostel Logo" style="">';
                ?>
            </div>
        </div>
    </section>

    <!------------------------------------------Start For the Guidelines---------------------------------------->
    <section class="services" id="services">
        <h1 class="heading">
            <span class="hostel-text">How the
                <p>Hostel</p>
                Management System works?
            </span>
        </h1>
        <div class="box-container">
            <div class="box-scale">
                <div class="box">
                    <svg class="cf-icon-svg" fill="#f0b402" viewBox="-1 0 19 19" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M16.417 9.6A7.917 7.917 0 1 1 8.5 1.683 7.917 7.917 0 0 1 16.417 9.6zM9.666 6.508H8.248L6.09 8.09l.806 1.103 1.222-.945v4.816h1.547z">
                            </path>
                        </g>
                    </svg>
                    <?php
                    // Fetch first guide settings
                    include '../php/connection.php';
                    $query = "SELECT `first-guide-logo`, `first-guide-title`, `first-guide-description` FROM general_setting_section3 LIMIT 1";
                    $result = mysqli_query($conn, $query);
                    $guide_settings = mysqli_fetch_assoc($result);

                    // Create the path for the logo image if it exists
                    $logo_path = isset($guide_settings['first-guide-logo']) ? '../homepage_details/' . $guide_settings['first-guide-logo'] : '';
                    ?>

                    <!-- Default SVG if no custom logo is set -->
                    <?php if (empty($guide_settings['first-guide-logo']) || !file_exists($logo_path)): ?>
                        <svg id="first_guide_logo" class="bk-icons" fill="#f0b402" width="64px" height="64px"
                            viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg" stroke="#f0b402">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M23.313 26.102l-6.296-3.488c2.34-1.841 2.976-5.459 2.976-7.488v-4.223c0-2.796-3.715-5.91-7.447-5.91-3.73 0-7.544 3.114-7.544 5.91v4.223c0 1.845 0.78 5.576 3.144 7.472l-6.458 3.503s-1.688 0.752-1.688 1.689v2.534c0 0.933 0.757 1.689 1.688 1.689h21.625c0.931 0 1.688-0.757 1.688-1.689v-2.534c0-0.994-1.689-1.689-1.689-1.689zM23.001 30.015h-21.001v-1.788c0.143-0.105 0.344-0.226 0.502-0.298 0.047-0.021 0.094-0.044 0.139-0.070l6.459-3.503c0.589-0.32 0.979-0.912 1.039-1.579s-0.219-1.32-0.741-1.739c-1.677-1.345-2.396-4.322-2.396-5.911v-4.223c0-1.437 2.708-3.91 5.544-3.91 2.889 0 5.447 2.44 5.447 3.91v4.223c0 1.566-0.486 4.557-2.212 5.915-0.528 0.416-0.813 1.070-0.757 1.739s0.446 1.267 1.035 1.589l6.296 3.488c0.055 0.030 0.126 0.063 0.184 0.089 0.148 0.063 0.329 0.167 0.462 0.259v1.809zM30.312 21.123l-6.39-3.488c2.34-1.841 3.070-5.459 3.070-7.488v-4.223c0-2.796-3.808-5.941-7.54-5.941-2.425 0-4.904 1.319-6.347 3.007 0.823 0.051 1.73 0.052 2.514 0.302 1.054-0.821 2.386-1.308 3.833-1.308 2.889 0 5.54 2.47 5.54 3.941v4.223c0 1.566-0.58 4.557-2.305 5.915-0.529 0.416-0.813 1.070-0.757 1.739 0.056 0.67 0.445 1.267 1.035 1.589l6.39 3.488c0.055 0.030 0.126 0.063 0.184 0.089 0.148 0.063 0.329 0.167 0.462 0.259v1.779h-4.037c0.61 0.46 0.794 1.118 1.031 2h3.319c0.931 0 1.688-0.757 1.688-1.689v-2.503c-0.001-0.995-1.689-1.691-1.689-1.691z">
                                </path>
                            </g>
                        </svg>
                    <?php else: ?>
                        <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Guide Logo" id="first-guide-logo"
                            width="64px" height="64px">
                    <?php endif; ?>
                    <?php
                    ?>
                    <h3 id="first_guide_title">
                        <?php echo htmlspecialchars($guide_settings['first-guide-title'] ?? ''); ?>
                    </h3>
                    <p id="first_guide_description">
                        <?php echo htmlspecialchars($guide_settings['first-guide-description'] ?? ''); ?>
                    </p>
                </div>
            </div>
            <div class="box-scale">
                <div class="box">
                    <svg fill="#f0b402" viewBox="-1 0 19 19" xmlns="http://www.w3.org/2000/svg" class="cf-icon-svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M16.417 9.6A7.917 7.917 0 1 1 8.5 1.683 7.917 7.917 0 0 1 16.417 9.6zm-5.431 2.113H8.309l1.519-1.353q.223-.203.43-.412a2.974 2.974 0 0 0 .371-.449 2.105 2.105 0 0 0 .255-.523 2.037 2.037 0 0 0 .093-.635 1.89 1.89 0 0 0-.2-.889 1.853 1.853 0 0 0-.532-.63 2.295 2.295 0 0 0-.76-.37 3.226 3.226 0 0 0-.88-.12 2.854 2.854 0 0 0-.912.144 2.373 2.373 0 0 0-.764.42 2.31 2.31 0 0 0-.55.666 2.34 2.34 0 0 0-.274.89l1.491.204a1.234 1.234 0 0 1 .292-.717.893.893 0 0 1 1.227-.056.76.76 0 0 1 .222.568 1.002 1.002 0 0 1-.148.536 2.42 2.42 0 0 1-.389.472L6.244 11.77v1.295h4.742z">
                            </path>
                        </g>
                    </svg>
                    <?php
                    // Fetch first guide settings
                    include '../php/connection.php';
                    $query = "SELECT `second-guide-logo`, `second-guide-title`, `second-guide-description` FROM general_setting_section3 LIMIT 1";
                    $result = mysqli_query($conn, $query);
                    $guide_settings = mysqli_fetch_assoc($result);

                    // Create the path for the logo image if it exists
                    $logo_path = isset($guide_settings['second-guide-logo']) ? '../homepage_details/' . $guide_settings['second-guide-logo'] : '';
                    ?>

                    <!-- Default SVG if no custom logo is set -->
                    <?php if (empty($guide_settings['second-guide-logo']) || !file_exists($logo_path)): ?>
                        <svg id="second-guide-logo" fill="#f0b402" version="1.1" id="Layer_1"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="64px"
                            height="64px" viewBox="0 0 512 512" enable-background="new 0 0 512 512" xml:space="preserve"
                            class="heart-icons">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <g>
                                    <g>
                                        <path
                                            d="M344,288c4.781,0,9.328,0.781,13.766,1.922C373.062,269.562,384,245.719,384,218.625C384,177.422,351.25,144,310.75,144 c-21.875,0-41.375,10.078-54.75,25.766C242.5,154.078,223,144,201.125,144C160.75,144,128,177.422,128,218.625 C128,312,256,368,256,368s14-6.203,32.641-17.688C288.406,348.203,288,346.156,288,344C288,313.125,313.125,288,344,288z">
                                        </path>
                                        <path
                                            d="M256,0C114.609,0,0,114.609,0,256s114.609,256,256,256s256-114.609,256-256S397.391,0,256,0z M256,472 c-119.297,0-216-96.703-216-216S136.703,40,256,40s216,96.703,216,216S375.297,472,256,472z">
                                        </path>
                                    </g>
                                    <path
                                        d="M344,304c-22.094,0-40,17.906-40,40s17.906,40,40,40s40-17.906,40-40S366.094,304,344,304z M368,352h-16v16h-16v-16h-16 v-16h16v-16h16v16h16V352z">
                                    </path>
                                </g>
                            </g>
                        </svg>
                    <?php else: ?>
                        <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Guide Logo" id="second-guide-logo"
                            width="64px" height="64px">
                    <?php endif; ?>
                    <?php
                    ?>
                    <h3 id="second_guide_title">
                        <?php echo htmlspecialchars($guide_settings['second-guide-title'] ?? ''); ?>
                    </h3>
                    <p id="second_guide_description">
                        <?php echo htmlspecialchars($guide_settings['second-guide-description'] ?? ''); ?>
                    </p>
                </div>
            </div>
            <div class="box-scale">
                <div class="box">
                    <svg fill="#f0b402" viewBox="0 0 19.00 19.00" xmlns="http://www.w3.org/2000/svg" class="cf-icon-svg"
                        stroke="#f0b402" stroke-width="0.00019">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M16.417 9.6A7.917 7.917 0 1 1 8.5 1.683 7.917 7.917 0 0 1 16.417 9.6zm-5.489 1.56a1.469 1.469 0 0 0-.092-.523 1.537 1.537 0 0 0-.26-.444 1.647 1.647 0 0 0-.398-.342 1.69 1.69 0 0 0-.51-.208v-.028a1.513 1.513 0 0 0 .793-.505 1.403 1.403 0 0 0 .31-.923 1.626 1.626 0 0 0-.2-.821 1.814 1.814 0 0 0-.523-.58 2.282 2.282 0 0 0-.736-.343 3.251 3.251 0 0 0-.847-.111 3.01 3.01 0 0 0-.797.106 2.626 2.626 0 0 0-.718.315 2.222 2.222 0 0 0-.57.519 2.142 2.142 0 0 0-.36.727l1.444.333a.919.919 0 0 1 .32-.532.891.891 0 0 1 .579-.2.936.936 0 0 1 .574.187.633.633 0 0 1 .25.54.654.654 0 0 1-.357.63 1.128 1.128 0 0 1-.365.12 2.703 2.703 0 0 1-.426.033h-.454v1.13h.417a2.816 2.816 0 0 1 .481.042 1.493 1.493 0 0 1 .43.139.82.82 0 0 1 .306.264.712.712 0 0 1 .116.417.789.789 0 0 1-.088.388.776.776 0 0 1-.222.255.93.93 0 0 1-.306.144 1.291 1.291 0 0 1-.338.046 1.085 1.085 0 0 1-.731-.246 1.163 1.163 0 0 1-.38-.569l-1.445.38a2.186 2.186 0 0 0 .996 1.329 2.727 2.727 0 0 0 .769.31 3.665 3.665 0 0 0 .865.102 3.264 3.264 0 0 0 .894-.125 2.507 2.507 0 0 0 .792-.38 1.958 1.958 0 0 0 .57-.647 1.89 1.89 0 0 0 .217-.93z">
                            </path>
                        </g>
                    </svg>
                    <?php
                    // Fetch first guide settings
                    include '../php/connection.php';
                    $query = "SELECT `third-guide-logo`, `third-guide-title`, `third-guide-description` FROM general_setting_section3 LIMIT 1";
                    $result = mysqli_query($conn, $query);
                    $guide_settings = mysqli_fetch_assoc($result);

                    // Create the path for the logo image if it exists
                    $logo_path = isset($guide_settings['third-guide-logo']) ? '../homepage_details/' . $guide_settings['third-guide-logo'] : '';
                    ?>

                    <!-- Default SVG if no custom logo is set -->
                    <?php if (empty($guide_settings['third-guide-logo']) || !file_exists($logo_path)): ?>
                        <svg id="third-guide-logo" width="64px" height="64px" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg" class="slot-icons">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M10 22C7.17157 22 5.75736 22 4.87868 21.1213C4 20.2426 4 18.8284 4 16V8C4 5.17157 4 3.75736 4.87868 2.87868C5.75736 2 7.17157 2 10 2H14C16.8284 2 18.2426 2 19.1213 2.87868C20 3.75736 20 5.17157 20 8M14 22C16.8284 22 18.2426 22 19.1213 21.1213C20 20.2426 20 18.8284 20 16V12"
                                    stroke="#f0b402" stroke-width="1.5" stroke-linecap="round"></path>
                                <path
                                    d="M19.8978 16H7.89778C6.96781 16 6.50282 16 6.12132 16.1022C5.08604 16.3796 4.2774 17.1883 4 18.2235"
                                    stroke="#f0b402" stroke-width="1.5"></path>
                                <path d="M7 16V9M7 2.5V5" stroke="#f0b402" stroke-width="1.5" stroke-linecap="round"></path>
                                <path
                                    d="M13 16V19.5309C13 19.8065 13 19.9443 12.9051 20C12.8103 20.0557 12.6806 19.9941 12.4211 19.8708L11.1789 19.2808C11.0911 19.2391 11.0472 19.2182 11 19.2182C10.9528 19.2182 10.9089 19.2391 10.8211 19.2808L9.57889 19.8708C9.31943 19.9941 9.18971 20.0557 9.09485 20C9 19.9443 9 19.8065 9 19.5309V16.45"
                                    stroke="#f0b402" stroke-width="1.5" stroke-linecap="round"></path>
                            </g>
                        </svg>
                    <?php else: ?>
                        <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Guide Logo" id="third-guide-logo"
                            width="64px" height="64px">
                    <?php endif; ?>
                    <?php
                    ?>
                    <h3 id="third_guide_title">
                        <?php echo htmlspecialchars($guide_settings['third-guide-title'] ?? ''); ?>
                    </h3>
                    <p id="third_guide_description">
                        <?php echo htmlspecialchars($guide_settings['third-guide-description'] ?? ''); ?>
                    </p>
                </div>
            </div>
            <div class="box-scale">
                <div class="box">
                    <svg fill="#f0b402" viewBox="-1 0 19 19" xmlns="http://www.w3.org/2000/svg" class="cf-icon-svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M16.417 9.6A7.917 7.917 0 1 1 8.5 1.683 7.917 7.917 0 0 1 16.417 9.6zm-5.28.927h-.908v-4.02H8.368L5.7 10.482v1.306h3.084v1.278h1.455v-1.278h.898zM8.766 8.101h.028v2.426H7.21z">
                            </path>
                        </g>
                    </svg>
                    <?php
                    // Fetch first guide settings
                    include '../php/connection.php';
                    $query = "SELECT `fourth-guide-logo`, `fourth-guide-title`, `fourth-guide-description` FROM general_setting_section3 LIMIT 1";
                    $result = mysqli_query($conn, $query);
                    $guide_settings = mysqli_fetch_assoc($result);

                    // Create the path for the logo image if it exists
                    $logo_path = isset($guide_settings['fourth-guide-logo']) ? '../homepage_details/' . $guide_settings['fourth-guide-logo'] : '';
                    ?>

                    <!-- Default SVG if no custom logo is set -->
                    <?php if (empty($guide_settings['fourth-guide-logo']) || !file_exists($logo_path)): ?>
                        <svg id="fourth-guide-logo" width="64px" height="64px" viewBox="0 -1 21 21" version="1.1"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#f0b402"
                            class="coms-icons">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <title>
                                    communication / 5 - communication, email, search,z magnifier,
                                    envelope, mail, message icon
                                </title>
                                <g id="Free-Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <g transform="translate(-1042.000000, -83.000000)" id="Group" stroke="#f0b402"
                                        stroke-width="2">
                                        <g transform="translate(1041.000000, 80.000000)" id="Shape">
                                            <line x1="19.001707" y1="19.000116" x2="21.001266" y2="21.0001056"></line>
                                            <circle cx="16.5" cy="16.5" r="3.5"></circle>
                                            <polyline points="3.99663853 5 12 10 19.995112 5"></polyline>
                                            <path
                                                d="M9,18 C7.23084308,18 7.69638925,18 4.39663853,18 C3.62343988,18 2.99663853,17.4428432 2.99663853,16.7555556 L2.99663853,5.24444444 C2.99663853,4.55715676 3.62343988,4 4.39663853,4 L19.595112,4 C20.3683106,4 20.995112,4.55715676 20.995112,5.24444444 C20.9992147,7.80802349 21.001266,9.72654201 21.001266,11">
                                            </path>
                                        </g>
                                    </g>
                                </g>
                            </g>
                        </svg>
                    <?php else: ?>
                        <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Guide Logo" id="fourth-guide-logo"
                            width="64px" height="64px">
                    <?php endif; ?>
                    <?php
                    ?>
                    <h3 id="fourth_guide_title">
                        <?php echo htmlspecialchars($guide_settings['fourth-guide-title'] ?? ''); ?>
                    </h3>
                    <p id="fourth_guide_description">
                        <?php echo htmlspecialchars($guide_settings['fourth-guide-description'] ?? ''); ?>
                    </p>
                </div>
            </div>
            <div class="box-scale">
                <div class="box">
                    <svg fill="#f0b402" viewBox="-1 0 19 19" xmlns="http://www.w3.org/2000/svg" class="cf-icon-svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M16.417 9.6A7.917 7.917 0 1 1 8.5 1.683 7.917 7.917 0 0 1 16.417 9.6zm-5.313 1.297a2.087 2.087 0 0 0-.186-.907 1.89 1.89 0 0 0-.504-.653 2.124 2.124 0 0 0-.755-.393 3.235 3.235 0 0 0-.926-.13 4.29 4.29 0 0 0-.329.014 2.02 2.02 0 0 0-.329.05l.056-1.037h2.64V6.508H6.75l-.158 3.75a4.635 4.635 0 0 1 .801-.208 4.72 4.72 0 0 1 .802-.079 2.539 2.539 0 0 1 .481.047 1.291 1.291 0 0 1 .43.162.929.929 0 0 1 .31.31.902.902 0 0 1 .121.482.87.87 0 0 1-.291.713 1.117 1.117 0 0 1-1.362.018 1.1 1.1 0 0 1-.384-.565l-1.417.436a2.094 2.094 0 0 0 .347.699 2.221 2.221 0 0 0 .565.523 2.708 2.708 0 0 0 .732.33 3.141 3.141 0 0 0 1.783-.029 2.468 2.468 0 0 0 .81-.43 2.082 2.082 0 0 0 .57-.727 2.365 2.365 0 0 0 .213-1zm-1.826-.698a1.021 1.021 0 0 1 .28.735 1.032 1.032 0 0 1-.284.76 1.007 1.007 0 0 1-.75.287.97.97 0 0 1-.753-.306 1.046 1.046 0 0 1-.28-.731 1.012 1.012 0 0 1 .29-.75 1.023 1.023 0 0 1 .753-.287.981.981 0 0 1 .744.292z">
                            </path>
                        </g>
                    </svg>
                    <?php
                    // Fetch first guide settings
                    include '../php/connection.php';
                    $query = "SELECT `fifth-guide-logo`, `fifth-guide-title`, `fifth-guide-description` FROM general_setting_section3 LIMIT 1";
                    $result = mysqli_query($conn, $query);
                    $guide_settings = mysqli_fetch_assoc($result);

                    // Create the path for the logo image if it exists
                    $logo_path = isset($guide_settings['fifth-guide-logo']) ? '../homepage_details/' . $guide_settings['fifth-guide-logo'] : '';
                    ?>

                    <!-- Default SVG if no custom logo is set -->
                    <?php if (empty($guide_settings['fifth-guide-logo']) || !file_exists($logo_path)): ?>
                        <svg id="fifth-guide-logo" fill="#f0b402" width="64px" height="64px" viewBox="-3.5 0 19 19"
                            xmlns="http://www.w3.org/2000/svg" class="cf-icon-svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M10.05 3.828a1.112 1.112 0 0 1 1.11 1.108v10.562a1.112 1.112 0 0 1-1.11 1.108h-8.1a1.112 1.112 0 0 1-1.11-1.108V4.936a1.112 1.112 0 0 1 1.11-1.108h.415v1.108h-.414l-.002.002v10.558l.002.002h8.098l.002-.002V4.938l-.002-.002h-.414V3.828h.416zm-.98 4.076H2.82v1.108h6.25zm0 2.337H2.82v1.108h6.25zm0 2.337H2.82v1.108h6.25zm-.543-8.935v1.25a.476.476 0 0 1-.475.476H3.948a.476.476 0 0 1-.475-.475v-1.25a.476.476 0 0 1 .475-.476h.697V1.87a.476.476 0 0 1 .475-.475h1.76a.476.476 0 0 1 .475.475v1.3h.697a.476.476 0 0 1 .475.474zM6.55 2.67a.554.554 0 1 0-.554.554.554.554 0 0 0 .554-.554z">
                                </path>
                            </g>
                        </svg>
                    <?php else: ?>
                        <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Guide Logo" id="fifth-guide-logo"
                            width="64px" height="64px">
                    <?php endif; ?>
                    <?php
                    ?>
                    <h3 id="fifth_guide_title">
                        <?php echo htmlspecialchars($guide_settings['fifth-guide-title'] ?? ''); ?>
                    </h3>
                    <p id="fifth_guide_description">
                        <?php echo htmlspecialchars($guide_settings['fifth-guide-description'] ?? ''); ?>
                    </p>
                </div>
            </div>
            <div class="box-scale">
                <div class="box">
                    <svg fill="#f0b402" viewBox="-1 0 19 19" xmlns="http://www.w3.org/2000/svg" class="cf-icon-svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M16.417 9.6A7.917 7.917 0 1 1 8.5 1.683 7.917 7.917 0 0 1 16.417 9.6zm-5.268 1.26a2.129 2.129 0 0 0-.175-.875 2.16 2.16 0 0 0-.468-.676 2.028 2.028 0 0 0-.684-.435 2.24 2.24 0 0 0-.818-.153 1.7 1.7 0 0 0-.24.019.968.968 0 0 0-.222.055l.028-.046 1.612-2.241H8.304L6.721 8.869a6.168 6.168 0 0 0-.527.968 2.68 2.68 0 0 0-.204 1.06 2.273 2.273 0 0 0 .204.973 2.213 2.213 0 0 0 .554.74 2.463 2.463 0 0 0 .819.469 3.172 3.172 0 0 0 2.001 0 2.46 2.46 0 0 0 .823-.468 2.182 2.182 0 0 0 .555-.75 2.374 2.374 0 0 0 .203-1zm-1.826-.698a1.021 1.021 0 0 1 .28.735 1.032 1.032 0 0 1-.284.76 1.007 1.007 0 0 1-.75.287.97.97 0 0 1-.753-.306 1.046 1.046 0 0 1-.28-.731 1.012 1.012 0 0 1 .29-.75 1.023 1.023 0 0 1 .753-.287.981.981 0 0 1 .744.292z">
                            </path>
                        </g>
                    </svg>
                    <?php
                    // Fetch first guide settings
                    include '../php/connection.php';
                    $query = "SELECT `sixth-guide-logo`, `sixth-guide-title`, `sixth-guide-description` FROM general_setting_section3 LIMIT 1";
                    $result = mysqli_query($conn, $query);
                    $guide_settings = mysqli_fetch_assoc($result);

                    // Create the path for the logo image if it exists
                    $logo_path = isset($guide_settings['sixth-guide-logo']) ? '../homepage_details/' . $guide_settings['sixth-guide-logo'] : '';
                    ?>

                    <!-- Default SVG if no custom logo is set -->
                    <?php if (empty($guide_settings['sixth-guide-logo']) || !file_exists($logo_path)): ?>
                        <svg id="sixth-guide-logo" width="74px" height="74px" viewBox="0 0 16 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg" class="go-icons">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path fill-rule="nonzero" clip-rule="nonzero"
                                    d="M4.12903 5.54839C2.70378 5.54839 1.54839 6.70378 1.54839 8.12903C1.54839 9.55428 2.70378 10.7097 4.12903 10.7097C5.28455 10.7097 6.26269 9.95022 6.59153 8.90323H4.64516C4.21759 8.90323 3.87097 8.55661 3.87097 8.12903C3.87097 7.70146 4.21759 7.35484 4.64516 7.35484H7.8144C8.17678 5.44449 9.85518 4 11.871 4C14.1514 4 16 5.84863 16 8.12903C16 10.4094 14.1514 12.2581 11.871 12.2581C10.0971 12.2581 8.58443 11.1394 8 9.56909C7.41558 11.1394 5.90294 12.2581 4.12903 12.2581C1.84863 12.2581 0 10.4094 0 8.12903C0 5.84863 1.84863 4 4.12903 4C4.94646 4 5.71059 4.23833 6.35292 4.64957C6.71302 4.88011 6.81804 5.35892 6.5875 5.71902C6.35695 6.07912 5.87814 6.18414 5.51805 5.9536C5.11749 5.69715 4.64182 5.54839 4.12903 5.54839ZM11.871 5.54839C10.4457 5.54839 9.29032 6.70378 9.29032 8.12903C9.29032 9.55428 10.4457 10.7097 11.871 10.7097C13.2962 10.7097 14.4516 9.55428 14.4516 8.12903C14.4516 6.70378 13.2962 5.54839 11.871 5.54839Z"
                                    fill="#f0b402"></path>
                            </g>
                        </svg>
                    <?php else: ?>
                        <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Guide Logo" id="sixth-guide-logo"
                            width="64px" height="64px">
                    <?php endif; ?>
                    <?php
                    ?>
                    <h3 id="sixth_guide_title">
                        <?php echo htmlspecialchars($guide_settings['sixth-guide-title'] ?? ''); ?>
                    </h3>
                    <p id="sixth_guide_description">
                        <?php echo htmlspecialchars($guide_settings['sixth-guide-description'] ?? ''); ?>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!------------------------------------------End For the Guidelines---------------------------------------->

    <!------------------------------------------Start For the Services------------------------------------------->
    <section class="section-container service-container" id="servicepage">
        <h3 class="section-subheader">Service</h3>
        <h2 class="section-header">We Offer Our Inclusions</h2>
        <div class="service-grid">
            <div class="service-card">
                <?php
                // Fetch first guide settings
                include '../php/connection.php';
                $query = "SELECT `first-inc-logo`, `first-inc-title`, `first-inc-description` FROM general_setting_section4 LIMIT 1";
                $result = mysqli_query($conn, $query);
                $inc_settings = mysqli_fetch_assoc($result);

                // Create the path for the logo image if it exists
                $logo_path = isset($inc_settings['first-inc-logo']) ? '../homepage_details/' . $inc_settings['first-inc-logo'] : '';
                ?>
                <!-- Default SVG if no custom logo is set -->
                <?php if (empty($inc_settings['first-inc-logo']) || !file_exists($logo_path)): ?>
                    <svg id="first-inc-logo" fill="#ffc800" width="64px" height="64px" viewBox="0 0 32 32" version="1.1"
                        xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M18.091 21.12c-1.155-1.155-3.027-1.155-4.182 0s-1.155 3.027 0 4.182c1.155 1.155 3.027 1.155 4.182 0s1.155-3.027 0-4.182zM26.106 17.287l-2.962 2.962c-3.945-3.945-10.342-3.945-14.287 0l-2.962-2.962c5.581-5.581 14.63-5.581 20.211 0v0zM28.196 15.196c-6.736-6.736-17.657-6.736-24.393 0l-3.049-3.049c8.42-8.42 22.071-8.42 30.491 0l-3.049 3.049z">
                            </path>
                        </g>
                    </svg>
                <?php else: ?>
                    <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Inclusion Logo" id="first-inc-logo"
                        width="64px" height="64px">
                <?php endif; ?>
                <?php
                ?>
                <h4 id="first-inc-title">
                    <?php echo htmlspecialchars($inc_settings['first-inc-title'] ?? ''); ?>
                </h4>
                <p id="first-inc-description" style="font-size: 13px;">
                    <?php echo htmlspecialchars($inc_settings['first-inc-description'] ?? ''); ?>
                </p>

            </div>
            <div class="service-card">
                <?php
                // Fetch first guide settings
                include '../php/connection.php';
                $query = "SELECT `second-inc-logo`, `second-inc-title`, `second-inc-description` FROM general_setting_section4 LIMIT 1";
                $result = mysqli_query($conn, $query);
                $inc_settings = mysqli_fetch_assoc($result);

                // Create the path for the logo image if it exists
                $logo_path = isset($inc_settings['second-inc-logo']) ? '../homepage_details/' . $inc_settings['second-inc-logo'] : '';
                ?>
                <!-- Default SVG if no custom logo is set -->
                <?php if (empty($inc_settings['second-inc-logo']) || !file_exists($logo_path)): ?>
                    <svg id="second-inc-logo" width="64px" height="64px" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg" fill="#f0b402">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <title>table</title>
                            <path d="M18.76,6l2,4H3.24l2-4H18.76M20,4H4L1,10v2H3v7H5V16H19v3h2V12h2V10L20,4ZM5,14V12H19v2Z">
                            </path>
                            <rect width="24" height="24" fill="none"></rect>
                        </g>
                    </svg>
                <?php else: ?>
                    <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Inclusion Logo" id="second-inc-logo"
                        width="64px" height="64px">
                <?php endif; ?>
                <?php
                ?>
                <h4 id="second-inc-title">
                    <?php echo htmlspecialchars($inc_settings['second-inc-title'] ?? ''); ?>
                </h4>
                <p id="second-inc-description" style="font-size: 13px;">
                    <?php echo htmlspecialchars($inc_settings['second-inc-description'] ?? ''); ?>
                </p>
            </div>
            <div class="service-card">
                <?php
                // Fetch first guide settings
                include '../php/connection.php';
                $query = "SELECT `third-inc-logo`, `third-inc-title`, `third-inc-description` FROM general_setting_section4 LIMIT 1";
                $result = mysqli_query($conn, $query);
                $inc_settings = mysqli_fetch_assoc($result);

                // Create the path for the logo image if it exists
                $logo_path = isset($inc_settings['third-inc-logo']) ? '../homepage_details/' . $inc_settings['third-inc-logo'] : '';
                ?>
                <!-- Default SVG if no custom logo is set -->
                <?php if (empty($inc_settings['second-inc-logo']) || !file_exists($logo_path)): ?>
                    <svg id="third-inc-logo" fill="#f0b402" height="64px" width="64px" version="1.1" id="Layer_1"
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                        xml:space="preserve">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <g>
                                <g>
                                    <path
                                        d="M409.275,238.676V0h-306.55v238.676H86.529v83.204H129.7l99.485,80.102l-104.103,83.82L146.175,512l109.824-88.428 L365.824,512l21.093-26.197l-104.103-83.82l99.485-80.102h43.172v-0.001v-83.203H409.275z M256.001,380.391l-72.67-58.512h145.34 L256.001,380.391z M375.642,238.676H136.359v-60.938h239.283V238.676z">
                                    </path>
                                </g>
                            </g>
                        </g>
                    </svg>
                <?php else: ?>
                    <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Inclusion Logo" id="third-inc-logo"
                        width="64px" height="64px">
                <?php endif; ?>
                <?php
                ?>
                <h4 id="third-inc-title">
                    <?php echo htmlspecialchars($inc_settings['third-inc-title'] ?? ''); ?>
                </h4>
                <p id="third-inc-description" style="font-size: 13px;">
                    <?php echo htmlspecialchars($inc_settings['third-inc-description'] ?? ''); ?>
                </p>
            </div>
            <div class="service-card">
                <?php
                // Fetch first guide settings
                include '../php/connection.php';
                $query = "SELECT `fourth-inc-logo`, `fourth-inc-title`, `fourth-inc-description` FROM general_setting_section4 LIMIT 1";
                $result = mysqli_query($conn, $query);
                $inc_settings = mysqli_fetch_assoc($result);

                // Create the path for the logo image if it exists
                $logo_path = isset($inc_settings['fourth-inc-logo']) ? '../homepage_details/' . $inc_settings['fourth-inc-logo'] : '';
                ?>
                <!-- Default SVG if no custom logo is set -->
                <?php if (empty($inc_settings['fourth-inc-logo']) || !file_exists($logo_path)): ?>
                    <svg id="fourth-inc-logo" width="64px" height="64px" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M5.75 1C6.16421 1 6.5 1.33579 6.5 1.75V3.6L8.22067 3.25587C9.8712 2.92576 11.5821 3.08284 13.1449 3.70797L13.5582 3.87329C14.9831 4.44323 16.5513 4.54967 18.0401 4.17746C18.6711 4.01972 19.1778 4.7036 18.8432 5.26132L17.5647 7.39221C17.2232 7.96137 17.0524 8.24595 17.0119 8.55549C16.9951 8.68461 16.9951 8.81539 17.0119 8.94451C17.0524 9.25405 17.2232 9.53863 17.5647 10.1078L19.1253 12.7089C19.4361 13.2269 19.1582 13.898 18.5721 14.0445L18.472 14.0695C16.7024 14.5119 14.8385 14.3854 13.1449 13.708C11.5821 13.0828 9.8712 12.9258 8.22067 13.2559L6.5 13.6V21.75C6.5 22.1642 6.16421 22.5 5.75 22.5C5.33579 22.5 5 22.1642 5 21.75V1.75C5 1.33579 5.33579 1 5.75 1Z"
                                fill="#f0b402"></path>
                        </g>
                    </svg>
                <?php else: ?>
                    <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Inclusion Logo" id="fourth-inc-logo"
                        width="64px" height="64px">
                <?php endif; ?>
                <?php
                ?>
                <h4 id="fourth-inc-title">
                    <?php echo htmlspecialchars($inc_settings['fourth-inc-title'] ?? ''); ?>
                </h4>
                <p id="fourth-inc-description" style="font-size: 13px;">
                    <?php echo htmlspecialchars($inc_settings['fourth-inc-description'] ?? ''); ?>
                </p>
            </div>
            <div class="service-card">
                <?php
                // Fetch first guide settings
                include '../php/connection.php';
                $query = "SELECT `fifth-inc-logo`, `fifth-inc-title`, `fifth-inc-description` FROM general_setting_section4 LIMIT 1";
                $result = mysqli_query($conn, $query);
                $inc_settings = mysqli_fetch_assoc($result);

                // Create the path for the logo image if it exists
                $logo_path = isset($inc_settings['fifth-inc-logo']) ? '../homepage_details/' . $inc_settings['fifth-inc-logo'] : '';
                ?>
                <!-- Default SVG if no custom logo is set -->
                <?php if (empty($inc_settings['fifth-inc-logo']) || !file_exists($logo_path)): ?>
                    <svg id="fifth-inc-logo" width="64px" height="64px" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M12 6.25C11.3096 6.25 10.75 6.80964 10.75 7.5C10.75 8.19036 11.3096 8.75 12 8.75C12.6904 8.75 13.25 8.19036 13.25 7.5C13.25 6.80964 12.6904 6.25 12 6.25Z"
                                fill="#f0b402"></path>
                            <path
                                d="M9.75 15.5C9.75 14.2574 10.7574 13.25 12 13.25C13.2426 13.25 14.25 14.2574 14.25 15.5C14.25 16.7426 13.2426 17.75 12 17.75C10.7574 17.75 9.75 16.7426 9.75 15.5Z"
                                fill="#f0b402"></path>
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M4 10C4 6.22876 4 4.34315 5.17157 3.17157C6.34315 2 8.22876 2 12 2C15.7712 2 17.6569 2 18.8284 3.17157C20 4.34315 20 6.22876 20 10V14C20 17.7712 20 19.6569 18.8284 20.8284C17.6569 22 15.7712 22 12 22C8.22876 22 6.34315 22 5.17157 20.8284C4 19.6569 4 17.7712 4 14V10ZM9.25 7.5C9.25 5.98122 10.4812 4.75 12 4.75C13.5188 4.75 14.75 5.98122 14.75 7.5C14.75 9.01878 13.5188 10.25 12 10.25C10.4812 10.25 9.25 9.01878 9.25 7.5ZM12 11.75C9.92893 11.75 8.25 13.4289 8.25 15.5C8.25 17.5711 9.92893 19.25 12 19.25C14.0711 19.25 15.75 17.5711 15.75 15.5C15.75 13.4289 14.0711 11.75 12 11.75Z"
                                fill="#f0b402"></path>
                        </g>
                    </svg>
                <?php else: ?>
                    <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Inclusion Logo" id="fifth-inc-logo"
                        width="64px" height="64px">
                <?php endif; ?>
                <?php
                ?>
                <h4 id="fifth-inc-title">
                    <?php echo htmlspecialchars($inc_settings['fifth-inc-title'] ?? ''); ?>
                </h4>
                <p id="fifth-inc-description" style="font-size: 13px;">
                    <?php echo htmlspecialchars($inc_settings['fifth-inc-description'] ?? ''); ?>
                </p>

            </div>
        </div>
    </section>

    <!------------------------------------------End For the Services------------------------------------------->

    <!------------------------------------------Start For the Exploring the Hostel------------------------------------------->
    <div class="banner">
        <div class="content" data-aos="zoom-in-up" data-aos-delay="300">
            <span>Start your Experience</span>
            <h3>Let's Explore the Hostel</h3>
            <p>
                Check room and facility availability, book your stay, and begin your experience.
            </p>
            <a href="#" class="btn">Book Now</a>
        </div>
    </div>
    <!------------------------------------------End For the Exploring the Hostel------------------------------------------->

    <style>
        .modal-content {
            background-color: #fefefe;
            margin: 3% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
        }
    </style>
    <div id="galleryModal" class="modal">
        <div class="modal-content gallery-modal" style="">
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

    <!------------------------------------------Start For the Room------------------------------------------->
    <div class="packages-container" id="roompage">
        <div class="packages-header">
            <h6 class="section-title">Packages</h6>
            <h1 class="packages-title">Featured Rooms</h1>
        </div>
        <div class="packages-inner-container">
            <?php
            include '../php/connection.php';

            // Fetch distinct room types and count the number of rooms for each type
            $roomTypesQuery = "
SELECT roomtype, COUNT(*) as room_count 
FROM add_room_management 
GROUP BY roomtype 
ORDER BY roomtype";
            $roomTypesResult = $conn->query($roomTypesQuery);
            $roomTypes = [];
            while ($type = $roomTypesResult->fetch_assoc()) {
                $roomTypes[$type['roomtype']] = $type['room_count'];
            }

            foreach ($roomTypes as $currentRoomType => $roomCount) {
                $sql = "
SELECT 
    rm.add_room_id,
    rm.photos,
    rm.roomnumber, 
    rm.roomtype, 
    rm.roomcapacity, 
    rm.roomprice,
    rm.roomsize,
    rm.status as room_management_status,
    CASE 
        WHEN EXISTS (
            SELECT 1 
            FROM room_reservation rr2 
            WHERE rr2.roomnumber = rm.roomnumber 
            AND rr2.status IN ('Reserved', 'checkout', 'checkin', 'occupied')
            AND (
                (rr2.checkin BETWEEN ? AND ?) 
                OR (rr2.checkout BETWEEN ? AND ?) 
                OR (? BETWEEN rr2.checkin AND rr2.checkout)
            )
        ) THEN 'fully_booked'
        ELSE 'available'
    END as room_status
FROM 
    add_room_management rm
WHERE 
    rm.roomtype = ?
ORDER BY 
    CASE 
        WHEN rm.status != 'Maintenance' AND room_status = 'available' THEN 0
        ELSE 1
    END";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssss", $arrival_date, $departure_date, $arrival_date, $departure_date, $arrival_date, $currentRoomType);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $groupedRooms = [];

                    while ($row = $result->fetch_assoc()) {
                        // Group rooms by room name
                        $roomName = $row['roomtype'];
                        if (!isset($groupedRooms[$roomName])) {
                            $groupedRooms[$roomName] = [];
                        }
                        $groupedRooms[$roomName][] = $row;
                    }

                    // Iterate over grouped rooms
                    foreach ($groupedRooms as $roomName => $rooms) {
                        // Sort the group to place available rooms first
                        usort($rooms, function ($a, $b) {
                            $aAvailable = ($a['room_management_status'] != 'Maintenance' && $a['room_status'] == 'available') ? 0 : 1;
                            $bAvailable = ($b['room_management_status'] != 'Maintenance' && $b['room_status'] == 'available') ? 0 : 1;
                            return $aAvailable - $bAvailable;
                        });

                        // Display only the first room in each group
                        $room = $rooms[0];
                        $photoArray = [];
                        if (!empty($room['photos'])) {
                            $photoData = json_decode($room['photos'], true);
                            $photoArray = (json_last_error() === JSON_ERROR_NONE) ? $photoData : array_filter(explode(',', $room['photos']));
                        }
                        $firstPhoto = !empty($photoArray) ? trim($photoArray[0]) : '';
                        $fullImagePath = '../addrooms/' . htmlspecialchars($firstPhoto);
                        $photosJson = htmlspecialchars(json_encode($photoArray), ENT_QUOTES, 'UTF-8');
                        ?>

            <div class="packages-row">
                <div class="package-column">
                    <div class="package-item">
                        <div class="package-image">
                            <?php if (file_exists($fullImagePath) && $firstPhoto): ?>
                            <div class='photo-container'
                                onclick='openGalleryModal(<?php echo $photosJson; ?>, <?php echo htmlspecialchars($room['add_room_id']); ?>)'>
                                <img src="<?php echo $fullImagePath; ?>" alt="Room Image" class="img-fluid">
                                <?php if (count($photoArray) > 1): ?>
                                <div class='photo-count'>+
                                    <?php echo count($photoArray) - 1; ?> more
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php else: ?>
                            <div
                                style='height: 150px; width: 100%; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;'>
                                <span style='color: #666;'>No Image Available</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="package-details">
                            <small class="package-people">
                                <svg width="13px" height="13px" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <circle cx="12" cy="7" r="5" stroke="#f0b402" stroke-width="2.4"></circle>
                                        <path
                                            d="M17 14H17.3517C18.8646 14 20.1408 15.1266 20.3285 16.6279L20.719 19.7519C20.8682 20.9456 19.9374 22 18.7344 22H5.26556C4.06257 22 3.1318 20.9456 3.28101 19.7519L3.67151 16.6279C3.85917 15.1266 5.13538 14 6.64835 14H7"
                                            stroke="#f0b402" stroke-width="2.4" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </g>
                                </svg>
                                <?php echo htmlspecialchars($room['roomcapacity']); ?> Person
                            </small>
                            <small class="package-people">
                                <svg width="13px" height="13px" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M6 6L3 3V21H21L18 18M6 6L9 9M6 6L5 7M9 9L12 12M9 9L8 10M12 12L15 15M12 12L11 13M15 15L14 16M15 15L18 18M18 18L17 19M6 12V18H12L6 12Z"
                                            stroke="#f0b402" stroke-width="1.6799999999999997" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </g>
                                </svg>
                                <?php echo htmlspecialchars($room['roomsize']); ?>
                            </small>
                            <small class="package-location">
                                <svg width="16px" height="16px" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" stroke="#f0b402" stroke-width="0.72">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M21.4498 10.275L11.9998 3.1875L2.5498 10.275L2.9998 11.625H3.7498V20.25H20.2498V11.625H20.9998L21.4498 10.275ZM5.2498 18.75V10.125L11.9998 5.0625L18.7498 10.125V18.75H14.9999V14.3333L14.2499 13.5833H9.74988L8.99988 14.3333V18.75H5.2498ZM10.4999 18.75H13.4999V15.0833H10.4999V18.75Z"
                                            fill="#f0b402"></path>
                                    </g>
                                </svg>
                                <?php echo $roomCount; ?> Rooms
                            </small>
                            <small class="package-duration">
                                <svg width="13px" height="13px" viewBox="0 0 24.00 24.00" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M2 12C2 8.22876 2 6.34315 3.17157 5.17157C4.34315 4 6.22876 4 10 4H14C17.7712 4 19.6569 4 20.8284 5.17157C22 6.34315 22 8.22876 22 12V14C22 17.7712 22 19.6569 20.8284 20.8284C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14V12Z"
                                            stroke="#f0b402" stroke-width="2.4"></path>
                                        <path opacity="0.5" d="M7 4V2.5" stroke="#f0b402" stroke-width="2.4"
                                            stroke-linecap="round"></path>
                                        <path opacity="0.5" d="M17 4V2.5" stroke="#f0b402" stroke-width="2.4"
                                            stroke-linecap="round"></path>
                                        <path opacity="0.5" d="M2 9H22" stroke="#f0b402" stroke-width="2.4"
                                            stroke-linecap="round"></path>
                                        <circle cx="16.5" cy="16.5" r="1.5" stroke="#f0b402" stroke-width="2.4">
                                        </circle>
                                    </g>
                                </svg>21 Hrs
                            </small>
                        </div>
                        <div class="package-info">
                            <h3 class="package-title">
                                <?php echo htmlspecialchars($room['roomtype']); ?>
                            </h3>
                            <p class="package-description">The Standard Room offers a comfortable and affordable stay
                                with essential amenities. Perfect for solo travelers or couples seeking a simple and
                                convenient option.</p>
                            <div class="package-rating">
                                <h3 class="package-price">₱
                                    <?php echo htmlspecialchars($room['roomprice']); ?>
                                </h3>
                            </div>
                        </div>
                        <div class="package-buttons">
                            <a href="" class="btn btn-book-now roombooklink">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <?php
                    }
                }
                $stmt->close();
            }
            ?>
        </div>
    </div>

    <script>
        document.querySelectorAll('.roombooklink').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault(); // Prevent the default anchor behavior
                document.getElementById('bookpage').scrollIntoView({ behavior: 'smooth' });
            });
        });
    </script>
    <!------------------------------------------End For the Room------------------------------------------->

    <!------------------------------------------Start For the Hostel Video------------------------------------------->
    <section class="hostel-container">
        <div class="hostel-flex">
            <div class="hostel-left">
                <div class="hostel-heading">
                    <h2 id="title-header">
                        <?php include '../php/connection.php';
                        $query = "SELECT `title-header` FROM general_setting_section5";
                        $result = mysqli_query($conn, $query);
                        $row = mysqli_fetch_assoc($result);
                        echo $row['title-header']; ?>
                    </h2>
                </div>
                <p id="website-desc">
                    <?php include '../php/connection.php';
                    $query = "SELECT `website-desc` FROM general_setting_section5";
                    $result = mysqli_query($conn, $query);
                    $row = mysqli_fetch_assoc($result);
                    echo $row['website-desc']; ?>
                </p>
                <button class="primary-btn" onclick="openVideoInNewTab()">Watch Video</button>
            </div>
            <div class="hostel-right">
                <?php
                include '../php/connection.php';
                $query = "SELECT `video-hostel` FROM general_setting_section5";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_assoc($result);

                // Create paths for videos
                $video_hostel = '../homepage_details/' . $row['video-hostel'];
                ?>

                <video id="video-hostel" autoplay muted loop>
                    <source src="<?php echo htmlspecialchars($video_hostel); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
            <script>
                function openVideoInNewTab() {
                    // Get the video source URL
                    var videoElement = document.getElementById('video-hostel');
                    var videoSource = videoElement.querySelector('source').src;

                    // Create a new HTML document with just the video
                    var videoHTML = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Hostel Video</title>
            <style>
                body { margin: 0; background: black; height: 100vh; display: flex; align-items: center; justify-content: center; }
                video { max-width: 100%; max-height: 100vh; }
            </style>
        </head>
        <body>
            <video controls autoplay>
                <source src="${videoSource}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </body>
        </html>
    `;

                    // Open new window with the video
                    var newWindow = window.open('', '_blank');
                    newWindow.document.write(videoHTML);
                    newWindow.document.close();
                }
            </script>
        </div>
    </section>
    <!------------------------------------------End For the Hostel Video------------------------------------------->

    <!------------------------------------------Start For the Facility------------------------------------------->
    <div class="packages-container" id="facilitypage">
        <div class="packages-header">
            <h6 class="section-title">Packages</h6>
            <h1 class="packages-title">Featured Facilities</h1>
        </div>
        <div class="packages-inner-container">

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
                fm.facilityname, fm.photos, fm.facilitytype, fm.facilitycapacity, fm.inside_price_short,
        fm.inside_price_long,
        fm.outside_price_short,
        fm.outside_price_long, fm.status 
        ";

            $result = $conn->query($sql);

            if ($result) {
                while ($row = $result->fetch_assoc()) {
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
                    ?>
            <div class="packages-row">
                <div class="package-column">
                    <div class="package-item">
                        <div class="package-image">
                            <?php if (file_exists($fullImagePath) && $firstPhoto): ?>
                            <div class='photo-container'
                                onclick='openGalleryModal(<?php echo $photosJson; ?>, <?php echo htmlspecialchars($row['add_facility_id']); ?>)'>
                                <img src="<?php echo $fullImagePath; ?>" alt="Facility Image" class="img-fluid"
                                    onerror="this.onerror=null; this.src='path/to/default-facility-image.jpg';">
                                <?php if (count($photoArray) > 1): ?>
                                <div class='photo-count'>+
                                    <?php echo count($photoArray) - 1; ?> more
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php else: ?>
                            <div
                                style='height: 150px; width: 100%; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;'>
                                <span style='color: #666;'>No Image Available</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="package-details">
                            <small class="package-people">
                                <svg width="13px" height="13px" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="7" r="5" stroke="#f0b402" stroke-width="2.4"></circle>
                                    <path
                                        d="M17 14H17.3517C18.8646 14 20.1408 15.1266 20.3285 16.6279L20.719 19.7519C20.8682 20.9456 19.9374 22 18.7344 22H5.26556C4.06257 22 3.1318 20.9456 3.28101 19.7519L3.67151 16.6279C3.85917 15.1266 5.13538 14 6.64835 14H7"
                                        stroke="#f0b402" stroke-width="2.4" stroke-linecap="round"
                                        stroke-linejoin="round">
                                    </path>
                                </svg>
                                <?php echo htmlspecialchars($row['facilitycapacity']); ?> Person
                            </small>
                            <small class="package-people">
                                <svg width="13px" height="13px" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M6 6L3 3V21H21L18 18M6 6L9 9M6 6L5 7M9 9L12 12M9 9L8 10M12 12L15 15M12 12L11 13M15 15L14 16M15 15L18 18M18 18L17 19M6 12V18H12L6 12Z"
                                        stroke="#f0b402" stroke-width="1.68" stroke-linecap="round"
                                        stroke-linejoin="round">
                                    </path>
                                </svg>
                                7 Sq m
                            </small>
                            <small class="package-duration">
                                <svg width="13px" height="13px" viewBox="0 0 24.00 24.00" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2 12C2 8.22876 2 6.34315 3.17157 5.17157C4.34315 4 6.22876 4 10 4H14C17.7712 4 19.6569 4 20.8284 5.17157C22 6.34315 22 8.22876 22 12V14C22 17.7712 22 19.6569 20.8284 20.8284C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14V12Z"
                                        stroke="#f0b402" stroke-width="2.4"></path>
                                    <path opacity="0.5" d="M7 4V2.5" stroke="#f0b402" stroke-width="2.4"
                                        stroke-linecap="round"></path>
                                    <path opacity="0.5" d="M17 4V2.5" stroke="#f0b402" stroke-width="2.4"
                                        stroke-linecap="round"></path>
                                    <path opacity="0.5" d="M2 9H22" stroke="#f0b402" stroke-width="2.4"
                                        stroke-linecap="round"></path>
                                    <circle cx="16.5" cy="16.5" r="1.5" stroke="#f0b402" stroke-width="2.4"></circle>
                                </svg>
                                3-4 Hrs
                            </small>
                        </div>
                        <div class="package-info">
                            <h3 class="package-title">
                                <?php echo htmlspecialchars($row['facilityname']); ?>
                            </h3>
                            <p class="package-description">The Function Hall is a versatile space ideal for a variety of
                                events, from corporate meetings to social gatherings. Equipped with modern amenities and
                                designed for comfort, it ensures a seamless and enjoyable experience for all attendees.
                            </p>
                            <div class="package-rating">
                                <div class="col">
                                    <p class="package-price"> Inside 3-4 Hrs: ₱
                                        <?php echo htmlspecialchars($row['inside_price_short']); ?>
                                    </p>
                                    <p class="package-price"> Inside 5-8 Hrs: ₱
                                        <?php echo htmlspecialchars($row['inside_price_long']); ?>
                                    </p>
                                </div>
                                <div class="col">
                                    <p class="package-price"> Outside 3-4 Hrs: ₱
                                        <?php echo htmlspecialchars($row['outside_price_short']); ?>
                                    </p>
                                    <p class="package-price"> Outside 5-8 Hrs: ₱
                                        <?php echo htmlspecialchars($row['outside_price_long']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="package-buttons">
                            <a href="" class="btn btn-book-now facilitybooklink">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
                $result->free(); // Free the result set
            } else {
                echo "Error fetching facilities: " . $conn->error;
            }
            ?>
        </div>
    </div>

    <script>
        document.querySelectorAll('.facilitybooklink').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault(); // Prevent the default anchor behavior
                document.getElementById('bookpage').scrollIntoView({ behavior: 'smooth' });
            });
        });
    </script>
    <!------------------------------------------End For the Facility------------------------------------------->
    <?php
    // Function to get gallery images
    function getGalleryImages()
    {
        global $conn;
        $images = [];
        $sql = "SELECT id, hostel_image FROM gallery ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $images[] = $row;
            }
        }
        return $images;
    }
    ?>
    <!------------------------------------------Start For the Gallery------------------------------------------->
    <section class="gallery-top" id="gallerypage">
        <div class="container">
            <div class="heading-top flex1">
                <div class="heading">
                    <h5 class="small-title">Welcome To Our Photo Gallery</h5>
                    <h2 class="large-title">Photo Gallery of Our Hostel</h2>
                </div>
            </div>
            <div class="owl-carousel owl-theme">
                <?php
                $galleryImages = getGalleryImages();
                if (!empty($galleryImages)) {
                    foreach ($galleryImages as $image) {
                        echo '<div class="item">
            <img src="../uploads/gallery/' . htmlspecialchars($image['hostel_image']) . '" 
                 alt="Hostel Gallery Image"
                 class="gallery-image"
                 loading="lazy">
          </div>';
                    }
                } else {
                    // Fallback images if no gallery images exist
                    echo '<div class="item">
        <img src="assets/img/default-gallery.jpg" alt="Default Gallery Image">
      </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
                nav: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 3
                    }
                },
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true
            });
        });
    </script>
    <!------------------------------------------End For the Gallery------------------------------------------->

    <!------------------------------------------Start of feedback------------------------------------------->
    <section id="testimonials">
        <!-- HEADING-->
        <div class="testimonial-heading" style="text-align: center; padding: 0 60px; margin-bottom: 60px;">
            <h5 style="font-size: 1rem; font-family:  Poppins; font-weight: bold; text-align: center; color: #f0b402;">
                Rating </h5>
            <h1 style="font-size: 29px;"> Feedback & Review </h1>

            <?php
            $stmt = $conn->prepare("SELECT review_id, item_type, name, rating, comment FROM reviews WHERE status = 1");
            $stmt->execute();
            $result = $stmt->get_result();

            // Check if there are any reviews
            if ($result->num_rows > 0) {
                echo '<div class="review-container" style="display: flex; flex-wrap: wrap; overflow-y: auto; max-height: 500px; margin-top: 20px;">';
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="review-card" style="flex: 1 1 calc(50% - 20px); margin: 10px;">';
                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<h2>' . htmlspecialchars($row['item_type']) . '</h2>';
                    echo '<p><strong>Rating:</strong> ';
                    for ($i = 1; $i <= 5; $i++): ?>
                        <i class="fa-solid fa-star"
                            style="color: <?= $i <= htmlspecialchars($row['rating']) ? '#FFD43B' : '#CCC'; ?>"></i>
                    <?php endfor;
                    echo '</p>';
                    echo '<p><strong></strong> ' . htmlspecialchars($row['comment']) . '</p>';
                    echo '</div>';
                }
                echo '</div>';
            } else {
                echo 'No reviews found.';
            }
            $stmt->close();
            ?>
        </div>
    </section>
    <!------------------------------------------End of feedback------------------------------------------->

    <!------------------------------------------Start For the FOOTER------------------------------------------->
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
                        <li id="aboutpagefooter"><a href="">About us</a></li>
                        <li><a href="#" id="privacyPolicyLink">Privacy Policy</a></li>
                    </ul>
                </div>
                <div id="privacyPolicyModal">
                    <div id="modalContent">
                        <div id="policyContent">
                            <!-- Privacy policy content will be loaded here -->
                        </div>
                        <div class="modal-footer">
                            <button class="close-button" onclick="closePrivacyPolicyModal()">Close</button>
                        </div>
                    </div>
                </div>
                <script>
                    $(document).ready(function () {
                        $('#privacyPolicyLink').click(function (e) {
                            e.preventDefault();
                            openPrivacyPolicyModal();
                        });
                    });

                    function openPrivacyPolicyModal() {
                        $.ajax({
                            type: "GET",
                            url: "policy_backup.php",
                            success: function (response) {
                                $('#policyContent').html(response);
                                $('#privacyPolicyModal').show();
                            },
                            error: function (xhr, status, error) {
                                console.error('Error occurred:', error);
                                alert('An error occurred while fetching the privacy policy. Please try again.');
                            }
                        });
                    }

                    function closePrivacyPolicyModal() {
                        $('#privacyPolicyModal').hide();
                    }
                </script>
                <div class="footer-col">
                    <h4>Menu</h4>
                    <ul>
                        <li id="servicepagefooter"><a href="">Service</a></li>
                        <li id="roompagefooter"><a href="">Room</a></li>
                        <li id="facilitypagefooter"><a href="">Facility</a></li>
                        <li id="gallerypagefooter"><a href="">Gallery</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <ul>
                        <li>
                            <p href="#" class="cont">
                                <i class="fa-solid fa-location-dot" id="sss"></i>Hostel Address
                            </p>
                            <p id="footer-address">
                                <?php include '../php/connection.php';
                                $query = "SELECT `footer-address` FROM general_setting_section6";
                                $result = mysqli_query($conn, $query);
                                $row = mysqli_fetch_assoc($result);
                                echo $row['footer-address']; ?>
                            </p>
                        </li>
                        <li>
                            <p href="#" class="cont">
                                <i class="fa-solid fa-envelope" id="sss"></i>Email Address
                            </p>
                            <p id="footer-email">
                                <?php include '../php/connection.php';
                                $query = "SELECT `footer-email` FROM general_setting_section6";
                                $result = mysqli_query($conn, $query);
                                $row = mysqli_fetch_assoc($result);
                                echo $row['footer-email']; ?>
                            </p>
                        </li>
                        <li>
                            <p href="" class="cont">
                                <i class="fa-solid fa-phone" id="sss"></i>Contact
                            </p>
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
    <!------------------------------------------End For the FOOTER------------------------------------------->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js" crossorigin="anonymous"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
        integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js"
        integrity="sha512-gY25nC63ddE0LcLPhxUJGFxa2GoIyA5FLym4UJqHDEMHjp8RET6Zn/SHo1sltt3WuVtqfyxECP38/daUc/WVEA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="https://unpkg.com/scrollreveal"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const scrollBtn = document.querySelector('.scroll-top');

            // Show/hide button based on scroll position
            window.addEventListener('scroll', function () {
                if (window.pageYOffset > 300) {
                    scrollBtn.classList.add('active');
                } else {
                    scrollBtn.classList.remove('active');
                }
            });

            // Smooth scroll to top when clicked
            scrollBtn.addEventListener('click', function () {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    </script>

    <script>
        document.querySelector('.profile-icon').addEventListener('click', function (e) {
            e.stopPropagation();
            document.querySelector('.profile-link').classList.toggle('show');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function (e) {
            const profileLink = document.querySelector('.profile-link');
            const profileIcon = document.querySelector('.profile-icon');

            if (!profileLink.contains(e.target) && !profileIcon.contains(e.target)) {
                profileLink.classList.remove('show');
            }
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
            galleryImages = photos.map(photo => '../addrooms/' + photo.trim());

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
    <script type="text/javascript">


        //To make it responsive the navigation menu
        const menuBtn = document.querySelector(".menu-btn");
        const navigation = document.querySelector(".navigation");


        menuBtn.addEventListener("click", () => {
            menuBtn.classList.toggle("active");
            navigation.classList.toggle("active");
        });

        //for video slider navigation
        const btns = document.querySelectorAll(".nav-btn");
        const slides = document.querySelectorAll(".video-slide");
        const contents = document.querySelectorAll(".content");



        var sliderNav = function (manual) {
            btns.forEach((btn) => {
                btn.classList.remove("active")
            });

            slides.forEach((slide) => {
                slide.classList.remove("active")
            });

            contents.forEach((content) => {
                content.classList.remove("active")
            });

            btns[manual].classList.add("active");
            slides[manual].classList.add("active");
            contents[manual].classList.add("active");
        }

        btns.forEach((btn, i) => {
            btn.addEventListener("click", () => {
                sliderNav(i);
            });
        });


        //------------------------------------------Start For the Scrollreveal content---------------------------------------->
        const scrollRevealOption = {
            distance: "50px",
            origin: "bottom",
            duration: 1000,
        };

        ScrollReveal().reveal(".facility-h", {
            ...scrollRevealOption,
        });

        ScrollReveal().reveal(".facility-p", {
            ...scrollRevealOption,
            delay: 500,
        });

        ScrollReveal().reveal(".heading h1", {
            ...scrollRevealOption,
            interval: 300,
        });

        ScrollReveal().reveal(".heading h2", {
            ...scrollRevealOption,
            delay: 300,
        });

        ScrollReveal().reveal(".left p", {
            ...scrollRevealOption,
            delay: 300,
        });

        ScrollReveal().reveal(".primary-btn", {
            ...scrollRevealOption,
            delay: 300,
        });

        ScrollReveal().reveal(".right", {
            ...scrollRevealOption,
            delay: 300,
        });

        ScrollReveal().reveal(".services span", {
            ...scrollRevealOption,
            delay: 200,
        });

        ScrollReveal().reveal(".box-scale", {
            ...scrollRevealOption,
            interval: 300,
        });
        //------------------------------------------End For the Scrollreveal content---------------------------------------->

        $('.owl-carousel').owlCarousel({
            loop: false,
            margin: 20,
            nav: true,
            navText: ["<i class='fa-solid fa-left-long'></i>", "<i class='fa-solid fa-right-long'></i>"],
            responsive: {
                0: {
                    items: 1
                },

                768: {
                    items: 2
                },
                1000: {
                    items: 4
                }
            }
        })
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

    <script>
        document.getElementById('bookpagelink').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('bookpage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('homepagelink').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('homepage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('aboutpagelink').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('aboutpage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('aboutpagefooter').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('aboutpage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('servicepagelink').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('servicepage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('servicepagefooter').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('servicepage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('roompagelink').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('roompage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('roompagefooter').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('roompage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('facilitypagelink').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('facilitypage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('facilitypagefooter').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('facilitypage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('gallerypagelink').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('gallerypage').scrollIntoView({ behavior: 'smooth' });
        });

        document.getElementById('gallerypagefooter').addEventListener('click', function (event) {
            event.preventDefault(); // Prevent the default anchor behavior
            document.getElementById('gallerypage').scrollIntoView({ behavior: 'smooth' });
        });
    </script>
</body>
<style>
    .package-rating {
        display: flex;
        justify-content: space-between;
        padding: 10px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .col {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .package-price:hover {
        background-color: #f0b402;
        color: #fff;
    }

    .package-rating {
        display: flex;
        flex-direction: row;
        gap: 8px;
        padding: 10px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .package-price {
        font-size: 13px;
        white-space: nowrap;
        font-weight: 500;
        color: #333;
        padding: 5px 10px;
        border-radius: 5px;
        background-color: #fff;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .package-price:hover {
        background-color: #f0b402;
        color: #fff;
    }

    .packages-inner-container {
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        gap: 70px;
        flex-wrap: wrap;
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

    header .navigation .profile-link.show {
        opacity: 1;
        pointer-events: visible;
        top: 100%;
    }

    header .navigation .profile-link {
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

    header .navigation .profile-link.show {
        opacity: 1;
        pointer-events: visible;
        top: 130%;

    }

    header .navigation .profile-link a {
        padding: 10px 16px;
        display: flex;
        grid-gap: 10px;
        font-size: 14px;
        color: black;
        align-items: center;
        transition: all .3s ease;
    }

    header .navigation .profile-link a:hover {
        background-color: lightgray;

    }

    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 999;
        /* Sit on top */
        left: 0;
        top: 0;
        width: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        /* Black w/ opacity */
    }

    .modal-content {
        background-color: #fefefe;
        /* White background */
        margin: 22% auto;
        /* 15% from the top and centered */
        padding: 20px;
        /* Padding */
        border: 1px solid #888;
        /* Border */
        width: 50%;
        border-radius: 8px;
        /* Rounded corners */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        /* Shadow */
    }

    .close {
        color: #aaa;
        /* Gray color */
        float: right;
        /* Float to the right */
        font-size: 28px;
        /* Font size */
        font-weight: bold;
        /* Bold text */
    }

    .close:hover,
    .close:focus {
        color: black;
        /* Change color on hover */
        text-decoration: none;
        /* No underline */
        cursor: pointer;
        /* Pointer cursor */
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
        width: 90%;
    }

    .mod label {
        font-family: 'Times New Roman', Times, serif;
        color: black;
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

    @media (max-width: 1024px) {
        header {
            padding: 12px 20px;
        }

        .book {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .home .media-icons {
            right: 20px;
        }

        header .navigation {
            display: none;
        }

        header .navigation.active {
            position: fixed;
            width: 100%;
            height: 100vh;
            top: 0;
            left: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(1, 1, 1, 0.5);
        }

        header .navigation .navigation-items .links {
            color: #222;
            font-size: 1.2em;
            margin: 20px;
        }

        header .navigation .navigation-items .links-book {
            color: #222;
            font-size: 1.2em;
            margin: 20px;
        }

        header .navigation .navigation-items .btn-link {
            color: #222;
            font-size: 1.2em;
            margin: 20px;
        }

        header .navigation .navigation-items .btn-link-sign {
            color: #222;
            font-size: 1.2em;
            margin: 20px;
        }

        header .navigation .navigation-items .links:before {
            background: #222;
            height: 3px;
        }

        header .navigation.active .navigation-items {
            background: white;
            width: 600px;
            max-width: 600px;
            margin: 20px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            border-radius: 5px;
            box-shadow: 0 5px 25px rgb(1 1 1 / 20%);
        }

        .menu-btn {
            background: url(../website/image/menu.svg) no-repeat;
            background-size: 30px;
            background-position: center;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: 0.5s ease;
        }

        .container {
            flex-direction: column;
        }

        .text {
            margin-right: 0;
            margin-bottom: 20px;
        }

        .form .grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .check-submit {
            width: auto;
        }

        .services .heading span {
            display: block;
            /* Makes the heading take up the full width */
            background-color: #212121;
            color: white;
            padding: 25px 0 0 0;
            text-align: center;
            /* Center the heading text */
        }

        /* Service Heading Text Styling */
        .services .heading p {
            color: #f0b402;
        }

        /* Flexbox for the boxes - Two rows, three columns */

        /* Heading Size Inside Boxes */
        .services .box-container .box h3 {
            font-size: 1rem;
            margin: 6px 0;
        }

        /* Flexbox Alignment for Box Content */
        .box {
            display: flex;
            flex-direction: column;
            /* Align items in a column */
            align-items: center;
            /* Center items horizontally */
            justify-content: center;
            /* Center items vertically */
            text-align: center;
            /* Center text within the items */
        }

        .go-icons {
            width: 74px;
            height: 74px;
        }
    }



    @media (max-width: 1200px) {
        header {
            padding: 12px 20px;
            z-index: 999;
        }

        .home {
            padding: 30px 15px;
            width: 1421px;
        }

        .book {
            padding: 30px 15px;
            width: 1399px;
        }

        .about {
            padding: 30px 15px;
            width: 1420px;
        }

        .services {
            padding: 30px 0;
            width: 1421px;
        }

        .services .box-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-gap: 20px;
            flex-wrap: wrap;
            gap: 2.5rem;
            background-color: #212121;
            padding: 34px 37px 50px 26px;
            width: 1421px;
        }

        .box-container {
            padding: 30px 15px;
            width: 1390px;
        }

        .section-container {
            padding: 30px 15px;
            width: 1420px;
        }

        .banner {
            padding: 30px 15px;
            width: 1421px;
            margin-bottom: 30px;
        }

        .packages-container {
            padding: 30px 30px;
            width: 1420px;
            margin-bottom: 10px;
        }

        .packages-inner-container {
            max-width: 1420px;
            margin: 0 auto;
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
        }

        .hostel-container {
            padding: 30px 15px;
            width: 1421px;
            margin-top: 45px;
            margin-bottom: 30px;
        }

        .gallery-top {
            padding: 30px 50px;
            width: 1420px;
            margin-bottom: 30px;
        }

        #testimonials {
            padding: 30px 50px;
            width: 1420px;
        }

        .testimonial-heading {
            margin: 0 auto;
        }

        .footer {
            padding: 30px 15px;
            width: 1421px;
        }

        .copyright-footer {
            padding: 30px 15px;
            width: 1421px;
        }
    }



    @media (max-width: 768px) {
        header {
            padding: 10px 24px;
        }

        .home {
            padding: 30px 141px;
            width: 1421px;
        }

        .home .media-icons {
            right: 15px;
        }

        header .navigation {
            display: none;
        }

        header .navigation.active {
            position: fixed;
            width: 100%;
            height: 100vh;
            top: 0;
            left: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(1, 1, 1, 0.5);
        }

        header .navigation .navigation-items .links,
        header .navigation .navigation-items .links-book,
        header .navigation .navigation-items .btn-link,
        header .navigation .navigation-items .btn-link-sign {
            color: #222;
            font-size: 1em;
            margin: 15px;
        }

        header .navigation .navigation-items .links:before {
            background: #222;
            height: 2px;
        }

        header .navigation.active .navigation-items {
            background: white;
            width: 90%;
            max-width: 400px;
            margin: 15px;
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            border-radius: 5px;
            box-shadow: 0 5px 25px rgb(1 1 1 / 20%);
        }

        .menu-btn {
            background-size: 32px;
            width: 35px;
            height: 35px;
        }

        .media-icons a {
            width: 30px;
            height: 30px;
            margin: 25px 12px;
        }

        .bi-facebook,
        .bi-instagram,
        .bi-twitter-x {
            font-size: 2rem;
        }

        .container {
            flex-direction: column;
            padding: 15px;
        }

        .text {
            margin-right: 0;
            margin-bottom: 15px;
        }

        .form .grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .check-submit {
            width: 100%;
        }

        /* Services Section */
        .services .heading span {
            padding: 20px 0 0 0;
            font-size: 1.5rem;
        }

        .services .heading p {
            font-size: 1.5rem;
            margin-top: 10px;
        }

        .services .box-container .box {
            padding: 15px;
        }

        .services .box-container .box h3 {
            font-size: 0.9rem;
            margin: 5px 0;
        }

        .go-icons {
            width: 60px;
            height: 60px;
        }

        /* Profile Section Adjustments */
        .profile-con {
            margin-left: 10px;
        }

        .profile-con img {
            width: 32px;
            height: 32px;
        }

        .user-info {
            font-size: 0.8rem;
        }

        /* Navigation Items When Active */
        .navigation-items {
            gap: 10px;
        }

        /* Content Adjustments */
        .content h1 {
            font-size: 2rem;
        }

        .content p {
            font-size: 0.9rem;
            margin: 10px 0;
        }

        /* Slider Navigation */
        .slider-navigation {
            bottom: 20px;
        }

        .nav-btn {
            width: 10px;
            height: 10px;
            margin: 8px;
        }
    }

    @media (max-width: 767px) {
        .footer-col {
            width: 50%;
            margin-bottom: 30px;
        }
    }

    @media (max-width: 574px) {
        .footer-col {
            width: 100%;
        }
    }


    @media (max-width: 425px) {

        .home,
        .services,
        .section-container,
        .banner,
        .packages-container,
        .hostel-container,
        .gallery-top {
            max-width: 425px;
            margin-left: auto;
            margin-right: auto;
        }

        header {
            padding: 10px 10px;
            width: 100%;
            max-width: 425px;
        }

        .main-logo {
            width: 80%;
            height: 10%;
        }

        .logo-container {
            margin: 0;
        }

        .menu-btn {
            background-size: 24px;
            margin-right: 3px;
        }

        .home {
            padding: 15px 0px;
            height: 100vh;
            width: 100%;
            max-width: 425px;
        }

        .home video {
            z-index: 000;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            /* Changed to viewport height for better responsiveness */
            max-width: 425px;
            object-fit: cover;
        }

        .home .content {
            margin-left: 0;
            width: 100%;
            box-sizing: border-box;
            position: relative;
        }

        .home .content h1 {
            font-size: 2.8rem;
            margin: 0;
            line-height: 51px;
            margin-bottom: 15px;
            position: absolute;
            bottom: 105%;
        }

        .home .content.active {
            display: block;
            width: 277px;
        }

        .content p {
            font-size: 0.7rem;
            margin: 10px 0;
        }

        .home .content p {
            margin: 0;
        }

        .home .content a {
            right: auto;
            left: 0%;
            transform: translateX(-50%);
            position: relative;
            top: 24%;
            font-size: 8px;
        }

        .home .media-icons {
            right: auto;
            top: 86%;
            left: 50%;
            transform: translateX(-50%);
            flex-direction: row;
        }

        .media-icons a {
            width: 30px;
            height: 30px;
            margin: 0 7px;
        }

        .bi-facebook,
        .bi-instagram,
        .bi-twitter-x {
            font-size: 1.3rem;
        }

        .book {
            width: 95%;
        }

        .book .book-title {
            text-align: center;
            font-size: 18px;
            margin-bottom: 30px;
        }

        .form .grid {
            display: flex;
            flex-direction: column;
        }

        .book h1 {
            font-size: 12px;
            margin-bottom: 10px;
        }

        .book .check-submit {
            margin-top: 12px;
            font-size: 9px;
            width: 191px;
        }

        .book .input-submit {
            font-size: 9px;
        }

        .about {
            padding: 30px 15px;
            width: 360px;
            margin-top: 20px;
            margin-bottom: 349px;
        }

        .about .left {
            margin: 0 0 0 15px;
        }

        .heading h2 {
            margin: 0 0 12px 0;
            font-size: 21px;
            font-family: serif;
            font-weight: 400;
            width: 274px;
            text-align: center;
            position: absolute;
            right: 40px;
        }

        .left {
            width: 50%;
            padding: 0;
        }

        .about .heading h1 {
            top: 4px;
            left: 64px;
        }

        .heading h1 {
            font-size: 44px;
        }

        .about p {
            font-size: 10px;
            width: 275px;
            position: absolute;
            top: 100px;
            right: 38px;
        }

        .container-flex {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-direction: column;
            text-align: justify;
        }

        .right img {
            width: 255px;
            height: auto;
            position: absolute;
            right: -48px;
            top: 243px;
        }

        .about button {
            margin: 0;
            padding: 8px 14px;
            font-size: 0.4em;
            top: 188%;
            position: absolute;
            left: 140px;
        }

        .services {
            padding: 30px 0;
            width: 353px;
        }

        .services .heading {
            padding: 0;
        }

        .services .heading span {
            font-size: 1rem;
        }

        .services .heading p {
            font-size: 1rem;
        }

        .services .heading .hostel-text {
            width: 237px;
            padding: 13px 0 0 0;
        }

        .services .box-container {
            width: 100%;
            grid-template-columns: repeat(1, 1fr);
        }

        .services .box-container .box {
            width: 304px;
            padding: 20px 15px 20px 15px;
            height: 205px;
        }

        .services .box-container .box h3 {
            font-size: 0.8rem;
        }

        .cf-icon-svg {
            width: 45px;
            margin: 0;
        }

        .bk-icons {
            width: 45px;
            margin: 0;
        }

        .heart-icons {
            width: 45px;
            margin: 0;
        }

        .slot-icons {
            width: 45px;
            margin: 0;
        }

        .coms-icons {
            width: 45px;
            margin: 0;
        }

        .go-icons {
            width: 45px;
            margin: 0;
        }

        .box p {
            font-size: 10px;
        }

        .section-container .section-subheader {
            font-size: 1.4rem;
        }

        .section-container {
            padding: 0 15px 30px 15px;
            width: 352px;
        }

        .section-container .section-header {
            font-size: 15px;
        }

        .service-grid {
            grid-template-columns: repeat(1, 1fr);
        }

        .service-card {
            padding: 0 1rem 2rem 1rem;
        }

        .service-card svg {
            width: 45px;
            height: 45px;
        }

        .service-card h4 {
            font-size: 12.8px;
        }

        .banner {
            padding: 30px 15px;
            width: 352px;
            margin-bottom: 20px;
        }

        .banner .content span {
            font-size: 0.8rem;
            color: #ffffff;
        }

        .banner .content h3 {
            font-size: 1.1rem;
            margin: 0;
        }

        .banner .content p {
            font-size: 0.6rem;
            margin: 1rem 1rem 1.5rem 1rem;
        }

        .banner .content .btn {
            font-size: 10px;
            padding: 8px 25px;
        }

        .packages-container {
            padding: 30px 30px;
            width: 352px;
            margin: 0;
        }

        .section-title {
            font-size: 1.4rem;
        }

        .packages-title {
            font-size: 15px;
        }

        .package-item {
            width: 293px;
        }

        .img-fluid {
            height: 210px;
        }

        .package-people,
        .package-location {
            font-size: 10.5px;
        }

        .photo-count {
            bottom: 15px;
            font-size: 8px;
        }

        .package-title {
            font-size: 14.8px;
            margin-bottom: 10px;
        }

        .package-description {
            margin: 0;
            font-size: 10px;
        }

        .hostel-container {
            width: 352px;
            margin: 0;
        }

        .hostel-flex {
            display: flex;
            align-items: center;
            gap: 0;
            flex-direction: column;
            padding: 0;
        }

        .hostel-heading {
            width: 280px;
            margin-left: 23px;
            margin-bottom: 20px;
        }

        .hostel-heading h2 {
            margin: 0;
            font-size: 17.6px;
            text-align: center;
        }

        .hostel-container .hostel-left {
            width: 259px;
            margin: 0;
            max-height: 148px;
        }

        .hostel-left {
            margin: 0;
            max-width: 80%;
            max-height: 170px;
        }

        .hostel-container p {
            font-size: 9px;
            text-align: justify;
        }

        .hostel-right video {
            width: 150%;
        }

        .hostel-right {
            margin-left: 80px
        }

        .package-price {
            font-size: 9px;
            margin: 0;
        }

        .package-rating {
            padding: 0;
            margin-top: 10px;
        }

        .gallery-top {
            padding: 0;
            width: 352px;
            margin-bottom: 30px;
        }

        .owl-carousel .owl-next,
        .owl-carousel .owl-prev {
            height: 40px;
            width: 40px;
            top: 43%;
        }

        #testimonials {
            width: 352px;
            padding: 20px 0;
            margin: 0 auto;
        }

        .testimonial-heading {
            padding: 0 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .testimonial-heading h5 {
            font-size: 0.9rem;
            font-family: Poppins;
            font-weight: bold;
            color: #f0b402;
            margin-bottom: 10px;
        }

        .testimonial-heading h1 {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .review-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            overflow-y: auto;
            max-height: 400px;
            padding: 0 10px;
        }

        .review-card {
            width: 100%;
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .review-card h3 {
            font-size: 1rem;
            margin-bottom: 5px;
            color: #333;
        }

        .review-card h2 {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 10px;
        }

        .rating {
            margin-bottom: 10px;
        }

        .fa-star {
            font-size: 0.8rem;
            color: #CCC;
        }

        .fa-star.active {
            color: #FFD43B;
        }

        .review-comment {
            font-size: 0.85rem;
            line-height: 1.4;
            color: #444;
        }

        .no-reviews {
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            padding: 20px 0;
        }

        /* Scrollbar Styling */
        .review-container::-webkit-scrollbar {
            width: 6px;
        }

        .review-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .review-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        .review-container::-webkit-scrollbar-thumb:hover {
            background: #555;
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

        /* Modal Styles */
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

        .footer-col h4::before {
            content: "";
            position: absolute;
            left: 166px;
        }

        header .navigation.active {
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
        }

        .profile-con {
            background-color: white;
            padding: 20px;
            bottom: 71%;
            position: relative;
        }

        header .navigation .profile-con .btn-link {
            color: black;
            font-size: 0.8rem;
        }

        header .navigation .profile-con .btn-link-sign {
            color: black;
            font-size: 0.8rem;
        }

        .modal {
            padding: 0;
            height: 100vh;
        }

        .modal-content.gallery-modal {
            width: 83%;
            margin: 44% 19% 0 8%;
            padding: 10px;
            max-width: 400px;
            border-radius: 8px;
        }

        .gallery-close {
            position: absolute;
            right: 10px;
            top: 5px;
            font-size: 24px;
            cursor: pointer;
            z-index: 1000;
            color: #333;
        }

        .gallery-container {
            width: 100%;
        }

        .gallery-main {
            position: relative;
            width: 100%;
            height: 250px;
            margin-bottom: 10px;
        }

        .gallery-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 4px;
        }

        .nav-button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.8);
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 100;
        }

        .nav-button.prev {
            left: 5px;
        }

        .nav-button.next {
            right: 5px;
        }

        .nav-button i {
            font-size: 20px;
            color: #333;
        }

        .image-counter {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
        }

        .gallery-thumbnails {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding: 5px 0;
            scrollbar-width: thin;
            -ms-overflow-style: none;
        }

        .gallery-thumbnails::-webkit-scrollbar {
            height: 4px;
        }

        .gallery-thumbnails::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .gallery-thumbnails::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .gallery-thumbnail {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            cursor: pointer;
            opacity: 0.6;
            transition: opacity 0.3s ease;
        }

        .gallery-thumbnail.active {
            opacity: 1;
            border: 2px solid #007bff;
        }

        .user-info span {
            font-size: 0.8rem;
            color: black;
        }

        .fa-sort-down {
            color: black;
        }

        #down-icon {
            color: black;
        }

        .profile-link {
            position: fixed;
            top: 60px;
            /* Adjust based on your header height */
            right: 15px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .profile-link.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .profile-link ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .profile-link ul li {
            border-bottom: 1px solid #f1f1f1;
        }

        .profile-link ul li:last-child {
            border-bottom: none;
        }

        .profile-link ul li a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: #333333;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .profile-link ul li a:hover {
            background-color: #f8f9fa;
        }

        .profile-link ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            color: #666666;
        }

        /* Animation for menu appearance */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-link.show {
            animation: slideIn 0.3s ease forwards;
        }

        header .navigation.active .navigation-items {
            top: 13%;
        }

        header .navigation .profile-link.show {
            top: 21%;
            width: 268px;
            right: 16.2%;
            border-radius: 0;
        }

        .scroll-top {
            bottom: 20px;
            right: 20px;
            width: 35px;
            height: 35px;
        }

        .scroll-top i {
            font-size: 18px;
        }
    }
</style>


</html>