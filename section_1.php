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
<title> General Settings - Section 1 | Hostel Management </title>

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
                <span>General settings allow you to customize various aspects of your homepage</span>
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="section_1.php" style="color: #0175FE">Settings</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">General Settings</span>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Section 1</span>
                </div>
            </div>
            <div class="tab-container">
                <a href="section_1.php">
                    <div class="tab active" id="roomInfoTab">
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

                            // Check each field and prepare the update query
                            if (!empty($_FILES['hostel_logo']['name'])) {
                                $hostel_logo = $_FILES['hostel_logo']['name'];
                                $target_dir = "homepage_details/";
                                $target_file = $target_dir . basename($hostel_logo);
                                move_uploaded_file($_FILES['hostel_logo']['tmp_name'], $target_file);
                                $fieldsToUpdate[] = "`hostel_logo` = ?";
                                $params[] = $hostel_logo;
                                $types .= 's';
                            }

                            if (!empty($_POST['first-title'])) {
                                $fieldsToUpdate[] = "`first-title` = ?";
                                $params[] = $_POST['first-title'];
                                $types .= 's';
                            }

                            if (!empty($_POST['first-description'])) {
                                $fieldsToUpdate[] = "`first-description` = ?";
                                $params[] = $_POST['first-description'];
                                $types .= 's';
                            }

                            if (!empty($_FILES['first-video']['name'])) {
                                $first_video = $_FILES['first-video']['name'];
                                $target_dir = "homepage_details/";
                                $target_file = $target_dir . basename($first_video);
                                move_uploaded_file($_FILES['first-video']['tmp_name'], $target_file);
                                $fieldsToUpdate[] = "`first-video` = ?";
                                $params[] = $first_video;
                                $types .= 's';
                            }

                            if (!empty($_POST['second-title'])) {
                                $fieldsToUpdate[] = "`second-title` = ?";
                                $params[] = $_POST['second-title'];
                                $types .= 's';
                            }

                            if (!empty($_POST['second-description'])) {
                                $fieldsToUpdate[] = "`second-description` = ?";
                                $params[] = $_POST['second-description'];
                                $types .= 's';
                            }

                            if (!empty($_FILES['second-video']['name'])) {
                                $second_video = $_FILES['second-video']['name'];
                                $target_dir = "homepage_details/";
                                $target_file = $target_dir . basename($second_video);
                                move_uploaded_file($_FILES['second-video']['tmp_name'], $target_file);
                                $fieldsToUpdate[] = "`second-video` = ?";
                                $params[] = $second_video;
                                $types .= 's';
                            }

                            if (!empty($_POST['third-title'])) {
                                $fieldsToUpdate[] = "`third-title` = ?";
                                $params[] = $_POST['third-title'];
                                $types .= 's';
                            }

                            if (!empty($_POST['third-description'])) {
                                $fieldsToUpdate[] = "`third-description` = ?";
                                $params[] = $_POST['third-description'];
                                $types .= 's';
                            }

                            if (!empty($_FILES['third-video']['name'])) {
                                $third_video = $_FILES['third-video']['name'];
                                $target_dir = "homepage_details/";
                                $target_file = $target_dir . basename($third_video);
                                move_uploaded_file($_FILES['third-video']['tmp_name'], $target_file);
                                $fieldsToUpdate[] = "`third-video` = ?";
                                $params[] = $third_video;
                                $types .= 's';
                            }

                            if (!empty($_POST['facebook-link'])) {
                                $fieldsToUpdate[] = "`facebook-link` = ?";
                                $params[] = $_POST['facebook-link'];
                                $types .= 's';
                            }

                            if (!empty($_POST['instagram-link'])) {
                                $fieldsToUpdate[] = "`instagram-link` = ?";
                                $params[] = $_POST['instagram-link'];
                                $types .= 's';
                            }

                            if (!empty($_POST['twitter-link'])) {
                                $fieldsToUpdate[] = "`twitter-link` = ?";
                                $params[] = $_POST['twitter-link'];
                                $types .= 's';
                            }

                            // Check if there are fields to update
                            if (!empty($fieldsToUpdate)) {
                                $query = "UPDATE general_setting SET " . implode(', ', $fieldsToUpdate);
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
                            window.location.href = 'section_1.php';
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
                        $query = "SELECT * FROM general_setting LIMIT 1";
                        $result = mysqli_query($conn, $query);
                        $settings = mysqli_fetch_assoc($result);
                        $conn->close();
                        ?>

                        <form class="settings-form" enctype="multipart/form-data" method="POST">
                            <div class="form-group">
                                <div class="label_logo" style="display: flex; align-items: center; margin-bottom: 7px;">
                                    <label for="hostel-logo" style="margin-right: 2%; margin-bottom: 0;">Hostel Logo
                                    </label><i class="fa-regular fa-circle-question" id="logo"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="image-container">
                                    <input type="file" id="hostel-logo" name="hostel_logo" accept="image/*">
                                </div>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const questionIcon = document.querySelector('#logo');
                                    questionIcon.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        Swal.fire({
                                            title: 'Logo Requirements',
                                            html: `
                <div style="text-align: left; padding: 20px;">
                    <div style="border: 1px dashed #ccc; margin-bottom: 20px; text-align: center;">
                        <div style=" background: #f5f5f5; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                            <img src = "assets/img/hostel_logo.jpg" alt = "Logo" style = "width: 100%;">
                        </div>
                    </div>
                    <div style="margin-top: 15px;">
                        <h4 style="margin-bottom: 10px;">Required Specifications:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 8px;">✓ Width: 176 pixels</li>
                            <li style="margin-bottom: 8px;">✓ Height: 58.66 pixels</li>
                            <li style="margin-bottom: 8px;">✓ Accepted formats: PNG, JPG</li>
                            <li style="margin-bottom: 8px;">✓ Maximum file size: 2MB</li>
                        </ul>
                    </div>
                </div>
            `,
                                            width: '600px',
                                            showCloseButton: true,
                                            showConfirmButton: false,
                                            customClass: {
                                                container: 'logo-guide-modal',
                                                popup: 'logo-guide-popup',
                                                content: 'logo-guide-content'
                                            }
                                        });
                                    });
                                });
                            </script>
                            <div class="form-group">
                                <div class="section-container"
                                    style="display:flex; justify-content:center; align-items: center; margin-bottom: 10px;">
                                    <span
                                        style="color: gray; font-size:14px; font-style:italic; margin-right: 10px;">1st
                                        Section</span>
                                    <i class="fa-regular fa-circle-question" id="video-presentation"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="sub-container">
                                    <div class="title-container">
                                        <label for="first-title">Video Title</label>
                                        <input type="text" id="first-title" name="first-title"
                                            value="<?php echo isset($settings['first-title']) ? htmlspecialchars($settings['first-title']) : ''; ?>">
                                    </div>
                                    <div class="description-container">
                                        <label for="first-description">Video Description</label>
                                        <input type="text" id="first-description" name="first-description"
                                            value="<?php echo isset($settings['first-description']) ? htmlspecialchars($settings['first-description']) : ''; ?>">
                                    </div>
                                    <div class="video-container">
                                        <label for="first-video">Background Video</label>
                                        <input type="file" id="first-video" name="first-video" accept="video/*">
                                    </div>
                                </div>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const questionIcon = document.querySelector('#video-presentation');
                                    questionIcon.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        Swal.fire({
                                            title: 'Video Section Guide',
                                            html: `
                <div style="text-align: left; padding: 20px;">
                    <div style="border: 1px dashed #ccc; margin-bottom: 20px; text-align: center;">
                        <div style="background: #f5f5f5; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                            <video width="100%" controls>
                                <source src="website/video/slide1.mp4" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                    <div style="margin-top: 15px;">
                        <h4 style="margin-bottom: 10px;">Section Requirements:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 12px;">
                                <strong>Video Title:</strong>
                                <p style="margin: 5px 0; color: #666;">✓ Keep it concise and descriptive</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <strong>Video Description:</strong>
                                <p style="margin: 5px 0; color: #666;">✓ Brief explanation of the video content</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <strong>Background Video:</strong>
                                <p style="margin: 5px 0; color: #666;">✓ Accepted formats: MP4, WebM</p>
                                <p style="margin: 5px 0; color: #666;">✓ Maximum file size: 50MB</p>
                                <p style="margin: 5px 0; color: #666;">✓ Recommended resolution: 1920x1080</p>
                                <p style="margin: 5px 0; color: #666;">✓ Maximum duration: 1 minute</p>
                            </li>
                        </ul>
                    </div>
                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h4 style="margin-bottom: 10px; color: #01968F;">Tips:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 8px; color: #666;">• Use high-quality, engaging video content</li>
                            <li style="margin-bottom: 8px; color: #666;">• Ensure good lighting and clear visuals</li>
                            <li style="margin-bottom: 8px; color: #666;">• Avoid shaky or blurry footage</li>
                            <li style="margin-bottom: 8px; color: #666;">• Test video playback before saving</li>
                        </ul>
                    </div>
                </div>
            `,
                                            width: '600px',
                                            showCloseButton: true,
                                            showConfirmButton: false,
                                            customClass: {
                                                container: 'video-guide-modal',
                                                popup: 'video-guide-popup',
                                                content: 'video-guide-content'
                                            }
                                        });
                                    });
                                });
                            </script>
                            <div class="form-group">
                                <div class="section-container"
                                    style="display:flex; justify-content:center; align-items: center; margin-bottom: 10px;">
                                    <span
                                        style="color: gray; font-size:14px; font-style:italic; margin-right: 10px;">2nd
                                        Section</span>
                                    <i class="fa-regular fa-circle-question" id="video-presentation-2"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="sub-container">
                                    <div class="title-container">
                                        <label for="second-title">Video Title</label>
                                        <input type="text" id="second-title" name="second-title"
                                            value="<?php echo isset($settings['second-title']) ? htmlspecialchars($settings['second-title']) : ''; ?>">
                                    </div>
                                    <div class="description-container">
                                        <label for="second-description">Video Description</label>
                                        <input type="text" id="second-description" name="second-description"
                                            value="<?php echo isset($settings['second-description']) ? htmlspecialchars($settings['second-description']) : ''; ?>">
                                    </div>
                                    <div class="video-container">
                                        <label for="second-video">Background Video</label>
                                        <input type="file" id="second-video" name="second-video" accept="video/*">
                                    </div>
                                </div>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const questionIcon = document.querySelector('#video-presentation-2');
                                    questionIcon.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        Swal.fire({
                                            title: 'Video Section Guide',
                                            html: `
                <div style="text-align: left; padding: 20px;">
                    <div style="border: 1px dashed #ccc; margin-bottom: 20px; text-align: center;">
                        <div style="background: #f5f5f5; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                            <video width="100%" controls>
                                <source src="website/video/slide2.mp4" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                    <div style="margin-top: 15px;">
                        <h4 style="margin-bottom: 10px;">Section Requirements:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 12px;">
                                <strong>Video Title:</strong>
                                <p style="margin: 5px 0; color: #666;">✓ Keep it concise and descriptive</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <strong>Video Description:</strong>
                                <p style="margin: 5px 0; color: #666;">✓ Brief explanation of the video content</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <strong>Background Video:</strong>
                                <p style="margin: 5px 0; color: #666;">✓ Accepted formats: MP4, WebM</p>
                                <p style="margin: 5px 0; color: #666;">✓ Maximum file size: 50MB</p>
                                <p style="margin: 5px 0; color: #666;">✓ Recommended resolution: 1920x1080</p>
                                <p style="margin: 5px 0; color: #666;">✓ Maximum duration: 1 minute</p>
                            </li>
                        </ul>
                    </div>
                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h4 style="margin-bottom: 10px; color: #01968F;">Tips:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 8px; color: #666;">• Use high-quality, engaging video content</li>
                            <li style="margin-bottom: 8px; color: #666;">• Ensure good lighting and clear visuals</li>
                            <li style="margin-bottom: 8px; color: #666;">• Avoid shaky or blurry footage</li>
                            <li style="margin-bottom: 8px; color: #666;">• Test video playback before saving</li>
                        </ul>
                    </div>
                </div>
            `,
                                            width: '600px',
                                            showCloseButton: true,
                                            showConfirmButton: false,
                                            customClass: {
                                                container: 'video-guide-modal',
                                                popup: 'video-guide-popup',
                                                content: 'video-guide-content'
                                            }
                                        });
                                    });
                                });
                            </script>
                            <div class="form-group">
                                <div class="section-container"
                                    style="display:flex; justify-content:center; align-items: center; margin-bottom: 10px;">
                                    <span
                                        style="color: gray; font-size:14px; font-style:italic; margin-right: 10px;">3rd
                                        Section</span>
                                    <i class="fa-regular fa-circle-question" id="video-presentation-3"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="sub-container">
                                    <div class="title-container">
                                        <label for="third-title">Video Title</label>
                                        <input type="text" id="third-title" name="third-title"
                                            value="<?php echo isset($settings['third-title']) ? htmlspecialchars($settings['third-title']) : ''; ?>">
                                    </div>
                                    <div class="description-container">
                                        <label for="third-description">Video Description</label>
                                        <input type="text" id="third-description" name="third-description"
                                            value="<?php echo isset($settings['third-description']) ? htmlspecialchars($settings['third-description']) : ''; ?>">
                                    </div>
                                    <div class="video-container">
                                        <label for="third-video">Background Video</label>
                                        <input type="file" id="third-video" name="third-video" accept="video/*">
                                    </div>
                                </div>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const questionIcon = document.querySelector('#video-presentation-3');
                                    questionIcon.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        Swal.fire({
                                            title: 'Video Section Guide',
                                            html: `
                <div style="text-align: left; padding: 20px;">
                    <div style="border: 1px dashed #ccc; margin-bottom: 20px; text-align: center;">
                        <div style="background: #f5f5f5; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                            <video width="100%" controls>
                                <source src="website/video/slide3.mp4" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                    <div style="margin-top: 15px;">
                        <h4 style="margin-bottom: 10px;">Section Requirements:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 12px;">
                                <strong>Video Title:</strong>
                                <p style="margin: 5px 0; color: #666;">✓ Keep it concise and descriptive</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <strong>Video Description:</strong>
                                <p style="margin: 5px 0; color: #666;">✓ Brief explanation of the video content</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <strong>Background Video:</strong>
                                <p style="margin: 5px 0; color: #666;">✓ Accepted formats: MP4, WebM</p>
                                <p style="margin: 5px 0; color: #666;">✓ Maximum file size: 50MB</p>
                                <p style="margin: 5px 0; color: #666;">✓ Recommended resolution: 1920x1080</p>
                                <p style="margin: 5px 0; color: #666;">✓ Maximum duration: 1 minute</p>
                            </li>
                        </ul>
                    </div>
                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h4 style="margin-bottom: 10px; color: #01968F;">Tips:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 8px; color: #666;">• Use high-quality, engaging video content</li>
                            <li style="margin-bottom: 8px; color: #666;">• Ensure good lighting and clear visuals</li>
                            <li style="margin-bottom: 8px; color: #666;">• Avoid shaky or blurry footage</li>
                            <li style="margin-bottom: 8px; color: #666;">• Test video playback before saving</li>
                        </ul>
                    </div>
                </div>
            `,
                                            width: '600px',
                                            showCloseButton: true,
                                            showConfirmButton: false,
                                            customClass: {
                                                container: 'video-guide-modal',
                                                popup: 'video-guide-popup',
                                                content: 'video-guide-content'
                                            }
                                        });
                                    });
                                });
                            </script>
                            <div class="form-group">
                                <div style="display: flex; align-items: center; margin-bottom: 7px;">
                                    <label for="facebook-link" style="margin: 0 10px 0 0; ">Facebook URL</label>
                                    <i class="fa-regular fa-circle-question" id="facebook"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <input type="text" id="facebook-link" name="facebook-link"
                                    value="<?php echo isset($settings['facebook-link']) ? htmlspecialchars($settings['facebook-link']) : ''; ?>">
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const questionIcon = document.querySelector('#facebook');
                                    questionIcon.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        Swal.fire({
                                            title: 'Facebook URL Guide',
                                            html: `
                <div style="text-align: left; padding: 20px;">
                    <div style="border: 1px dashed #ccc; padding: 15px; margin-bottom: 20px; background: #f8f9fa;">
                        <h4 style="margin-bottom: 10px;">Example Format:</h4>
                        <code style="display: block; padding: 10px; background: #fff; border-radius: 5px; color: #666;">
                            https://www.facebook.com/YourPageName
                        </code>
                    </div>
                    <div style="margin-top: 15px;">
                        <h4 style="margin-bottom: 10px;">Requirements:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 12px;">
                                <p style="margin: 5px 0; color: #666;">✓ Must start with "https://www.facebook.com/"</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <p style="margin: 5px 0; color: #666;">✓ Include your page name or ID after the domain</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <p style="margin: 5px 0; color: #666;">✓ Ensure the URL is publicly accessible</p>
                            </li>
                        </ul>
                    </div>
                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h4 style="margin-bottom: 10px; color: #01968F;">How to get your Facebook URL:</h4>
                        <ol style="padding-left: 20px; color: #666;">
                            <li style="margin-bottom: 8px;">Go to your Facebook page</li>
                            <li style="margin-bottom: 8px;">Copy the URL from your browser's address bar</li>
                            <li style="margin-bottom: 8px;">Ensure it's your page's public URL</li>
                        </ol>
                    </div>
                    <div style="margin-top: 15px; padding: 10px; background: #fff4e5; border-radius: 5px;">
                        <p style="color: #856404; margin: 0;">
                            <i class="fas fa-info-circle"></i> Note: Make sure your Facebook page is public and the URL is valid before saving.
                        </p>
                    </div>
                </div>
            `,
                                            width: '600px',
                                            showCloseButton: true,
                                            showConfirmButton: false,
                                            customClass: {
                                                container: 'facebook-guide-modal',
                                                popup: 'facebook-guide-popup',
                                                content: 'facebook-guide-content'
                                            }
                                        });
                                    });
                                });
                            </script>
                            <div class="form-group">
                                <div style="display: flex; align-items: center; margin-bottom: 7px;">
                                    <label for="facebook-link" style="margin: 0 10px 0 0; ">Instagram URL</label>
                                    <i class="fa-regular fa-circle-question" id="instagram"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <input type="text" id="instagram-link" name="instagram-link"
                                    value="<?php echo isset($settings['instagram-link']) ? htmlspecialchars($settings['instagram-link']) : ''; ?>">
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const questionIcon = document.querySelector('#instagram');
                                    questionIcon.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        Swal.fire({
                                            title: 'Instagram URL Guide',
                                            html: `
                <div style="text-align: left; padding: 20px;">
                    <div style="border: 1px dashed #ccc; padding: 15px; margin-bottom: 20px; background: #f8f9fa;">
                        <h4 style="margin-bottom: 10px;">Example Format:</h4>
                        <code style="display: block; padding: 10px; background: #fff; border-radius: 5px; color: #666;">
                            https://www.instagram.com/YourPageName
                        </code>
                    </div>
                    <div style="margin-top: 15px;">
                        <h4 style="margin-bottom: 10px;">Requirements:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 12px;">
                                <p style="margin: 5px 0; color: #666;">✓ Must start with "https://www.instagram.com/"</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <p style="margin: 5px 0; color: #666;">✓ Include your page name or ID after the domain</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <p style="margin: 5px 0; color: #666;">✓ Ensure the URL is publicly accessible</p>
                            </li>
                        </ul>
                    </div>
                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h4 style="margin-bottom: 10px; color: #01968F;">How to get your Instagram URL:</h4>
                        <ol style="padding-left: 20px; color: #666;">
                            <li style="margin-bottom: 8px;">Go to your Instagram page</li>
                            <li style="margin-bottom: 8px;">Copy the URL from your browser's address bar</li>
                            <li style="margin-bottom: 8px;">Ensure it's your page's public URL</li>
                        </ol>
                    </div>
                    <div style="margin-top: 15px; padding: 10px; background: #fff4e5; border-radius: 5px;">
                        <p style="color: #856404; margin: 0;">
                            <i class="fas fa-info-circle"></i> Note: Make sure your Instagram page is public and the URL is valid before saving.
                        </p>
                    </div>
                </div>
            `,
                                            width: '600px',
                                            showCloseButton: true,
                                            showConfirmButton: false,
                                            customClass: {
                                                container: 'instagram-guide-modal',
                                                popup: 'instagram-guide-popup',
                                                content: 'instagram-guide-content'
                                            }
                                        });
                                    });
                                });
                            </script>
                            <div class="form-group">
                                <div style="display: flex; align-items: center; margin-bottom: 7px;">
                                    <label for="facebook-link" style="margin: 0 10px 0 0; ">Twitter URL</label>
                                    <i class="fa-regular fa-circle-question" id="twitter"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <input type="text" id="twitter-link" name="twitter-link"
                                    value="<?php echo isset($settings['twitter-link']) ? htmlspecialchars($settings['twitter-link']) : ''; ?>">
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const questionIcon = document.querySelector('#twitter');
                                    questionIcon.addEventListener('click', function (e) {
                                        e.preventDefault();
                                        Swal.fire({
                                            title: 'Twitter URL Guide',
                                            html: `
                <div style="text-align: left; padding: 20px;">
                    <div style="border: 1px dashed #ccc; padding: 15px; margin-bottom: 20px; background: #f8f9fa;">
                        <h4 style="margin-bottom: 10px;">Example Format:</h4>
                        <code style="display: block; padding: 10px; background: #fff; border-radius: 5px; color: #666;">
                            https://www.twitter.com/YourPageName
                        </code>
                    </div>
                    <div style="margin-top: 15px;">
                        <h4 style="margin-bottom: 10px;">Requirements:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 12px;">
                                <p style="margin: 5px 0; color: #666;">✓ Must start with "https://www.twitter.com/"</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <p style="margin: 5px 0; color: #666;">✓ Include your page name or ID after the domain</p>
                            </li>
                            <li style="margin-bottom: 12px;">
                                <p style="margin: 5px 0; color: #666;">✓ Ensure the URL is publicly accessible</p>
                            </li>
                        </ul>
                    </div>
                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h4 style="margin-bottom: 10px; color: #01968F;">How to get your Twitter URL:</h4>
                        <ol style="padding-left: 20px; color: #666;">
                            <li style="margin-bottom: 8px;">Go to your Twitter page</li>
                            <li style="margin-bottom: 8px;">Copy the URL from your browser's address bar</li>
                            <li style="margin-bottom: 8px;">Ensure it's your page's public URL</li>
                        </ol>
                    </div>
                    <div style="margin-top: 15px; padding: 10px; background: #fff4e5; border-radius: 5px;">
                        <p style="color: #856404; margin: 0;">
                            <i class="fas fa-info-circle"></i> Note: Make sure your Twitter page is public and the URL is valid before saving.
                        </p>
                    </div>
                </div>
            `,
                                            width: '600px',
                                            showCloseButton: true,
                                            showConfirmButton: false,
                                            customClass: {
                                                container: 'twitter-guide-modal',
                                                popup: 'twitter-guide-popup',
                                                content: 'twitter-guide-content'
                                            }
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
    .logo-guide-popup {
        border-radius: 10px;
    }

    .logo-guide-content ul li {
        color: #666;
        font-size: 14px;
        padding-left: 20px;
        position: relative;
    }

    .logo-guide-content ul li:before {
        content: "•";
        position: absolute;
        left: 0;
        color: #01968F;
    }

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
        font-weight: bold;
        font-size: 17px;
        margin: 0;
    }

    .form-group label {
        margin: 0;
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

    .sub-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        border-bottom: 1px solid #ccc;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .title-container {
        width: 100%;
    }

    .sub-container .title-container label {
        font-size: 15px;
    }

    .description-container {
        width: 100%;
    }

    .sub-container .description-container label {
        font-size: 15px;
    }

    .video-container {
        width: 100%;
    }

    .sub-container .video-container label {
        font-size: 15px;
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