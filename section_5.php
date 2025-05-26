<?php
session_start();
include('session/sessioncheck.php');
include 'php/connection.php';
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_picture);
$stmt->fetch();
$stmt->close();
?>

<?php include 'includes/head.php'; ?>
<title> General Settings - Section 5 | Hostel Management </title>

<body>
    <?php include 'includes/sidebar.php'; ?>
    <div id="main-content">
        <?php include 'includes/header.php'; ?>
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
                    <span style="cursor: default; color: #5C5C5C">Section 5</span>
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
                    <div class="tab active" id="facilityInfoTab">
                        Section 5
                    </div>
                </a>
                <a href="section_6.php">
                    <div class="tab" id="facilityInfoTab">
                        Section 6
                    </div>
                </a>
                <a href="section_7.php">
                    <div class="tab" id="facilityInfoTab">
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
                                <li class="active"><a href="section_1.php">General Settings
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
                                <li><a href="superadmin_account.php">Account Details
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="manage_verification.php" style="white-space: nowrap;">Admin Verification
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="manage_feedback.php" style="white-space: nowrap;">Manage Feedback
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
                        <?php
                        include 'php/connection.php';

                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $fieldsToUpdate = [];
                            $params = [];
                            $types = '';

                            // Handle title header update
                            if (!empty($_POST['title-header'])) {
                                $fieldsToUpdate[] = "`title-header` = ?";
                                $params[] = $_POST['title-header'];
                                $types .= 's';
                            }

                            // Handle website description update
                            if (!empty($_POST['website-desc'])) {
                                $fieldsToUpdate[] = "`website-desc` = ?";
                                $params[] = $_POST['website-desc'];
                                $types .= 's';
                            }

                            // Handle video upload
                            if (!empty($_FILES['video-hostel']['name'])) {
                                $video_hostel = $_FILES['video-hostel']['name'];
                                $target_dir = "homepage_details/";
                                $target_file = $target_dir . basename($video_hostel);
                                move_uploaded_file($_FILES['video-hostel']['tmp_name'], $target_file);
                                $fieldsToUpdate[] = "`video-hostel` = ?";
                                $params[] = $video_hostel;
                                $types .= 's';
                            }

                            // Check if there are fields to update
                            if (!empty($fieldsToUpdate)) {
                                $query = "UPDATE general_setting_section5 SET " . implode(', ', $fieldsToUpdate);
                                $stmt = $conn->prepare($query);
                                $stmt->bind_param($types, ...$params);

                                if ($stmt->execute()) {
                                    echo "<script>
                    Swal.fire({
                        title: 'Success!',
                        text: 'Updated Successfully',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'section_6.php';
                        }
                    });
                  </script>";
                                } else {
                                    echo "<script>
                    Swal.fire({
                        title: 'Error!',
                        text: 'Error: " . $stmt->error . "',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                  </script>";
                                }

                                $stmt->close();
                            }

                            $conn->close();
                        }
                        ?>
                        <?php
                        include 'php/connection.php';
                        // Fetch existing settings
                        $query = "SELECT * FROM general_setting_section5 LIMIT 1";
                        $result = mysqli_query($conn, $query);
                        $settings = mysqli_fetch_assoc($result);
                        ?>
                        <form class="settings-form" enctype="multipart/form-data" method="POST">
                            <div class="form-group">
                                <div class="label_logo" style="display: flex; align-items: center; margin-bottom: 7px;">
                                    <label for="header-title" style="margin: 0; margin-right: 10px;">Header
                                        Title</label>
                                    <i class="fa-regular fa-circle-question discover" id="discover"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <input type="text" id="title-header" name="title-header"
                                    value="<?php echo isset($settings['title-header']) ? htmlspecialchars($settings['title-header']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="website-desc">Description</label>
                                <input type="text" id="website-desc" name="website-desc"
                                    value="<?php echo isset($settings['website-desc']) ? htmlspecialchars($settings['website-desc']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="video-hostel">Hostel Video</label>
                                <input type="file" id="video-hostel" name="video-hostel" accept="video/*">
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const questionIcons = document.querySelectorAll('.discover');

                                    questionIcons.forEach((icon, index) => {
                                        icon.addEventListener('click', function (e) {
                                            e.preventDefault();

                                            Swal.fire({
                                                title: 'Discover Section Guide',
                                                html: `
                    <div style="text-align: left; padding: 20px;">
                        <div style="border: 1px dashed #ccc; margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 20px;">
                                <div style="text-align: center;">
                                    <img src="assets/img/discover_section.jpg" alt="Sample Discover Section" style="max-width: 100%; border-radius: 5px;">
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 15px;">
                            <h4 style="margin-bottom: 15px; color: #01968F;">Section Components:</h4>
                            
                            <div style="margin-bottom: 20px;">
                                <h5 style="color: #333; margin-bottom: 8px;">1. Header Title</h5>
                                <p style="color: #666; margin-left: 15px;">
                                    • Engaging, attention-grabbing title<br>
                                    • Recommended length: 2-5 words<br>
                                    • Should be compelling and inviting<br>
                                    • Examples:<br>
                                    - "Discover Our Hostel"<br>
                                    - "Experience Comfort & Adventure"<br>
                                    - "Your Home Away From Home"
                                </p>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <h5 style="color: #333; margin-bottom: 8px;">2. Description</h5>
                                <p style="color: #666; margin-left: 15px;">
                                    • Compelling overview of your hostel<br>
                                    • Recommended length: 20-30 words<br>
                                    • Include key features and atmosphere<br>
                                    • Example:<br>
                                    "Experience the perfect blend of comfort and adventure in our centrally-located hostel. 
                                    Enjoy modern amenities while connecting with fellow travelers from around the world."
                                </p>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <h5 style="color: #333; margin-bottom: 8px;">3. Hostel Video</h5>
                                <p style="color: #666; margin-left: 15px;">
                                    • High-quality video showcasing your hostel<br>
                                    • Recommended length: 30-60 seconds<br>
                                    • Maximum file size: 50MB<br>
                                    • Recommended resolution: 1920x1080 (Full HD)<br>
                                    • Accepted formats: MP4, WebM<br>
                                </p>
                            </div>
                        </div>

                        <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                            <h4 style="margin-bottom: 10px; color: #01968F;">Best Practices:</h4>
                            <ul style="list-style-type: none; padding-left: 0;">
                                <li style="margin-bottom: 8px; color: #666;">• Use engaging, welcoming language</li>
                                <li style="margin-bottom: 8px; color: #666;">• Ensure video is well-lit and stable</li>
                                <li style="margin-bottom: 8px; color: #666;">• Keep content authentic and honest</li>
                                <li style="margin-bottom: 8px; color: #666;">• Highlight what makes your hostel unique</li>
                            </ul>
                        </div>

                        <div style="margin-top: 15px; padding: 10px; background: #e5f6ff; border-radius: 5px;">
                            <p style="color: #0066cc; margin: 0;">
                                <i class="fas fa-lightbulb"></i> Tip: Your video should tell a story and give potential guests 
                                a genuine feel for the experience they'll have at your hostel.
                            </p>
                        </div>
                    </div>
                `,
                                                width: '600px',
                                                showCloseButton: true,
                                                showConfirmButton: false,
                                                customClass: {
                                                    container: 'discover-section-modal',
                                                    popup: 'discover-section-popup',
                                                    content: 'discover-section-content'
                                                }
                                            });
                                        });
                                    });
                                });
                            </script>
                            <div class="button-container">
                                <button type="submit" id="update-button">Update</button>
                            </div>
                        </form>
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
        margin-bottom: 30px;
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
        margin-left: 22.6%;
        margin-top: 5px;
        margin-bottom: 1px;
    }

    .tab-container .tab.active {
        background-color: #01968F;
        color: white;
    }

    .tab-container .tab {
        padding: 8px 29px;
        text-align: center;
        cursor: pointer;
        border: 1px solid transparent;
        border-radius: 10px 10px 0 0;
        margin-right: 20px;
        transition: 0.3s;
        background-color: white;
        font-size: 12px;
        background-color: #1c2531;
        color: white;
        border-bottom: 1px solid white;
        text-decoration: none;
        white-space: nowrap;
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
        margin-top: 30px;
        display: flex;
    }
</style>