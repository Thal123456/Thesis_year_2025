<?php
session_start();
include('../session/sessioncheck.php');
include 'php/connection.php';
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_picture);
$stmt->fetch();
$stmt->close();
?>

<?php include 'admin-includes/admin_head.php'; ?>
<title> General Settings - Section 6 | Hostel Management </title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<body>
<?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>
        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">General Settings</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                <span>General settings allow you to customize various aspects of your homepage.</span>
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="section_1.php" style="color: #0175FE">Settings</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">General Settings</span>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Section 6</span>
                </div>
            </div>
            <div class="tab-container">
                <a href="section_1.php">
                    <div class="tab" id="roomInfoTab">
                        Section 1
                    </div>
                </a>
                <a href="section_2.php">
                    <div class="tab" id="archiveInfoTab">
                        Section 2
                    </div>
                </a>
                <a href="section_3.php">
                    <div class="tab" id="facilityInfoTab">
                        Section 3
                    </div>
                </a>
                <a href="section_4.php">
                    <div class="tab" id="facilityInfoTab">
                        Section 4
                    </div>
                </a>
                <a href="section_5.php">
                    <div class="tab" id="facilityInfoTab">
                        Section 5
                    </div>
                </a>
                <a href="section_6.php">
                    <div class="tab active" id="facilityInfoTab">
                        Section 6
                    </div>
                </a>
                <a href="feedback.php">
                    <div class="tab active" id="facilityInfoTab">
                        Section 7
                    </div>
                </a>
            </div>
            <div class="flex-container">
                <!-- Sidebar -->
                <div class="sidebar-settings">
                    <!-- Sidebar content goes here -->
                    <div class="settings-links">
                        <ul>
                            <div class="links">
                                <li class="active"><a href="settings.php">General Settings
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="settings_view_profile.php">View Profile
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="superadmin_account.php">Account Settings
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="userregister.php">User Register
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="auditlog.php">Audit Logs
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="website/homepage.php">Go to Website
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                        </ul>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="main-content">
                    <!-- Main content goes here -->
                    <div class="settings-form-container">
                    <h2>Selected Featured Feedbacks</h2>


                    <?php
                            // Fetch reviews with status = 0
                            $stmt = $conn->prepare("SELECT review_id, item_type, name, rating, comment FROM reviews WHERE status = 1");
                            $stmt->execute();
                            $result = $stmt->get_result();

                            // Check if there are any reviews
                            if ($result->num_rows > 0) {
                                echo '<div class="review-card-container">';
                                // Output data of each row
                                while ($row = $result->fetch_assoc()) {
                                    echo '<div class="review-card">';
                                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                                    echo '<h2>' . htmlspecialchars($row['item_type']) . '</2>';
                                    echo '<p><strong>Rating:</strong> ';
                                    for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa-solid fa-star" style="color: <?= $i <= htmlspecialchars($row['rating']) ? '#FFD43B' : '#CCC'; ?>"></i>
                                    <?php endfor;
                                    echo '</p>';
                                    echo '<p><strong>Comment:</strong> ' . htmlspecialchars($row['comment']) . '</p>';
                                    
                                    // Add button to update status
                                    echo '<form action="update_status_delete_.php" method="POST">';
                                    echo '<input type="hidden" name="review_id" value="' . htmlspecialchars($row['review_id']) . '">'; // Assuming you have an 'id' field in your reviews table
                                    echo '<button type="submit" name="update_status" value="0">Remove</button>';
                                    echo '</form>';
                                    
                                    echo '</div>';
                                }
                                echo '</div>';
                            } else {
                                echo 'No reviews found.';
                            }
                            $stmt->close();
                        ?>

                    <hr class="feedback-line"/>
                    <h2>Feedbacks</h2>

                        <?php
                            $stmt = $conn->prepare("SELECT review_id, name, rating, item_type, comment FROM reviews WHERE status = 0");
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                echo '<div class="review-card-container">';
                                // Output data of each row
                                while ($row = $result->fetch_assoc()) {
                                    echo '<div class="review-card">';
                                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                                    echo '<h2>' . htmlspecialchars($row['item_type']) . '</2>';
                                    echo '<p><strong>Rating:</strong> ';
                                    for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa-solid fa-star" style="color: <?= $i <= htmlspecialchars($row['rating']) ? '#FFD43B' : '#CCC'; ?>"></i>
                                    <?php endfor;
                                    echo '</p>';
                                    echo '<p><strong>Comment:</strong> ' . htmlspecialchars($row['comment']) . '</p>';
                                    
                                    // Add button to update status
                                    echo '<form action="update_status.php" method="POST">';
                                    echo '<input type="hidden" name="review_id" value="' . htmlspecialchars($row['review_id']) . '">'; // Assuming you have an 'id' field in your reviews table
                                    echo '<button type="submit" name="update_status" value="1">Add</button>';
                                    echo '</form>';
                                    
                                    echo '</div>';
                                }
                                echo '</div>';
                            } else {
                                echo 'No reviews found.';
                            }
                            $stmt->close();
                        ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>
</body>
<style>
    body {
        box-sizing: border-box;
    }

    main {
        position: relative;
        left: 255px;
        width: 83%;
        transition: all 0.3s ease;
        padding: 20px 30px 35px 35px;
    }

    .flex-container {
        display: flex;
        gap: 20px;
    }

    .sidebar-settings {
        display: flex;
        flex-direction: column;
        width: 230px;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 35px 15px 15px 15px;
        align-items: center;
        justify-content: center;
    }

    .settings-links {
        width: 100%
    }

    .settings-links ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .settings-links li {
        margin-bottom: 10px;
        text-align: center;
    }

    .settings-links a {
        text-decoration: none;
        color: #333;
        padding: 10px 15px;
        border-radius: 5px;
        transition: 0.3s;
    }

    .links a:hover {
        background-color: #ddd;
    }

    .settings-links .links {
        margin-bottom: 60px;
    }

    .main-content {
        flex: 1;
        padding: 25px;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .form-group input {
        margin-bottom: 5px;
    }

    .settings-form .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        font-size: 17px;
    }

    .settings-form .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 0px;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        float: right;
        margin-left: 22%;
        margin-bottom: 15px;
    }

    .four-box-container {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin: 5px 0 0 0;
    }

    .links {
        border-bottom: 1px solid #ccc;
    }

    .links:last-child {
        border-bottom: none;
    }

    .links i {
        font-size: 12px;
    }

    .links li a {
        display: flex;
        align-items: center;
        gap: 20px;
        font-size: 15px;
        font-weight: 600;
        padding: 15px 20px;
        transition: all 0.3s;
        justify-content: space-between;
    }

    .links .active a {
        background-color: #1c2531;
        color: white;
        border-radius: 10px 10px 10px 10px;
    }

    .button-container {
        display: flex;
        justify-content: end;
    }

    button {
        border-radius: 50px;
        padding: 13px 30px;
        background-color: #01968F;
        border: none;
        cursor: pointer;
        text-decoration: none;
        color: white;
    }

    .settings-form .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        font-size: 18px;
    }

    .tab-container {
        display: flex;
        margin-left: 27.5%;
        margin-top: 5px;
        margin-bottom: 1px;
    }

    .tab-container .tab.active {
        background-color: #01968F;
        color: white;
    }

    .tab-container .tab {
        padding: 8px 29.8px;
        text-align: center;
        cursor: pointer;
        border: 1px solid transparent;
        border-radius: 10px 10px 0 0;
        margin-right: 21px;
        transition: 0.3s;
        background-color: white;
        font-size: 12px;
        background-color: #1c2531;
        color: white;
        border-bottom: 1px solid white;
        text-decoration: none;
    }

    .tab:hover {
        background-color: #0175FE;
        color: white;
    }

    nav .form-group input {
        width: 100%;
        background-color: white;
        border-radius: 5px;
        border: 1px solid var(--secondary-color);
        outline: none;
        padding: 10px 36px 10px 16px;
        transition: all 0.3s ease;
        margin-top: 13px;
        display: flex;
    }

    .review-card-container {
        display: flex;
        flex-direction: column;
        gap: 15px; /* Space between cards */
    }

    .review-card {
        border: 1px solid #ddd; /* Light gray border */
        border-radius: 8px; /* Rounded corners */
        padding: 15px; /* Inner spacing */
        background-color: #f9f9f9; /* Light background color */
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        transition: transform 0.2s; /* Smooth transition for hover effect */
    }

    .review-card:hover {
        transform: scale(1.02); /* Slightly enlarge card on hover */
    }

    .review-card h3 {
        margin: 0 0 10px 0; /* Margin below the heading */
        font-size: 18px; /* Font size for the name */
    }

    .review-card p {
        margin: 5px 0; /* Margin for paragraphs */
        font-size: 14px; /* Font size for comments and ratings */
    }

    .feedback-line {
        margin-top: 20px; /* Adjust the value as needed */
        margin-bottom: 20px; /* Adjust the value as needed */
        border: 1px solid #ccc; /* Optional: Customize the border color */
    }
</style>