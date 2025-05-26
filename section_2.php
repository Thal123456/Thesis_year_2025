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
<title> General Settings - Section 2 | Hostel Management </title>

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
                    <span style="cursor: default; color: #5C5C5C">Section 2</span>
                </div>
            </div>
            <div class="tab-container">
                <a href="section_1.php">
                    <div class="tab" id="roomInfoTab">
                        Section 1
                    </div>
                </a>
                <a href="section_2.php">
                    <div class="tab active" id="archiveInfoTab">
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
                            if (!empty($_POST['header-title'])) {
                                $fieldsToUpdate[] = "`header-title` = ?";
                                $params[] = $_POST['header-title'];
                                $types .= 's';
                            }

                            if (!empty($_POST['website-name'])) {
                                $fieldsToUpdate[] = "`website-name` = ?";
                                $params[] = $_POST['website-name'];
                                $types .= 's';
                            }

                            if (!empty($_POST['website-description'])) {
                                $fieldsToUpdate[] = "`website-description` = ?";
                                $params[] = $_POST['website-description'];
                                $types .= 's';
                            }

                            if (!empty($_FILES['hostel-image']['name'])) {
                                $hostel_image = $_FILES['hostel-image']['name'];
                                $target_dir = "homepage_details/";
                                $target_file = $target_dir . basename($hostel_image);
                                move_uploaded_file($_FILES['hostel-image']['tmp_name'], $target_file);
                                $fieldsToUpdate[] = "`hostel-image` = ?";
                                $params[] = $hostel_image;
                                $types .= 's';
                            }

                            // Check if there are fields to update
                            if (!empty($fieldsToUpdate)) {
                                $query = "UPDATE general_setting_section2 SET " . implode(', ', $fieldsToUpdate);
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
                            window.location.href = 'section_2.php';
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
                        }
                        ?>
                        <?php
                        include 'php/connection.php';
                        // Fetch existing settings
                        $query = "SELECT * FROM general_setting_section2 LIMIT 1";
                        $result = mysqli_query($conn, $query);
                        $settings = mysqli_fetch_assoc($result);
                        ?>
                        <form class="settings-form" enctype="multipart/form-data" method="POST">
                            <div class="form-group">
                                <div class="label_logo" style="display: flex; align-items: center; margin-bottom: 7px;">
                                    <label for="header-title" style="margin: 0; margin-right: 10px;">Header
                                        Title</label>
                                    <i class="fa-regular fa-circle-question" id="welcome"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <input type="text" id="header-title" name="header-title"
                                    value="<?php echo isset($settings['header-title']) ? htmlspecialchars($settings['header-title']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="website-name">Website Name</label>
                                <input type="text" id="website-name" name="website-name"
                                    value="<?php echo isset($settings['website-name']) ? htmlspecialchars($settings['website-name']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="website-description">Website Description</label>
                                <input type="text" id="website-description" name="website-description"
                                    value="<?php echo isset($settings['website-description']) ? htmlspecialchars($settings['website-description']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="hostel-image">Hostel Image</label>
                                <input type="file" id="hostel-image" name="hostel-image" accept="image/*">
                            </div>
                            <div class="button-container">
                                <button type="submit" id="update-button">Update</button>
                            </div>
                        </form>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const questionIcon = document.querySelector('#welcome');
                                questionIcon.addEventListener('click', function (e) {
                                    e.preventDefault();
                                    Swal.fire({
                                        title: 'Welcome Section Guide',
                                        html: `
                <div style="text-align: left; padding: 20px;">
                    <div style="border: 1px dashed #ccc; margin-bottom: 20px; text-align: center;">
                        <img src="assets/img/welcome_section.jpg" alt="Sample Welcome Section" style="max-width: 100%; border-radius: 5px;">
                    </div>
                    <div style="margin-top: 15px;">
                        <h4 style="margin-bottom: 15px; color: #01968F;">Section Components:</h4>
                        
                        <div style="margin-bottom: 20px;">
                            <h5 style="color: #333; margin-bottom: 8px;">1. Header Title</h5>
                            <p style="color: #666; margin-left: 15px;">
                                • Keep it concise and welcoming<br>
                                • Recommended length: 1-3 words
                            </p>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <h5 style="color: #333; margin-bottom: 8px;">2. Website Name</h5>
                            <p style="color: #666; margin-left: 15px;">
                                • Your hostel's official name<br>
                                • Will appear in browser tabs and search results<br>
                            </p>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <h5 style="color: #333; margin-bottom: 8px;">3. Website Description</h5>
                            <p style="color: #666; margin-left: 15px;">
                                • Brief overview of your hostel<br>
                                • Highlight key features or unique selling points<br>
                            </p>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <h5 style="color: #333; margin-bottom: 8px;">4. Hostel Image</h5>
                            <p style="color: #666; margin-left: 15px;">
                                • High-quality exterior or interior shot<br>
                                • Recommended resolution: 1920x1080 pixels<br>
                                • Accepted formats: JPG, PNG<br>
                                • Maximum file size: 5MB<br>
                                • Aspect ratio: 16:9 (landscape)
                            </p>
                        </div>
                    </div>

                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h4 style="margin-bottom: 10px; color: #01968F;">Best Practices:</h4>
                        <ul style="list-style-type: none; padding-left: 0;">
                            <li style="margin-bottom: 8px; color: #666;">• Ensure all text is error-free</li>
                            <li style="margin-bottom: 8px; color: #666;">• Choose high-quality, well-lit images</li>
                            <li style="margin-bottom: 8px; color: #666;">• Maintain consistent branding</li>
                        </ul>
                    </div>

                    <div style="margin-top: 15px; padding: 10px; background: #fff4e5; border-radius: 5px;">
                        <p style="color: #856404; margin: 0;">
                            <i class="fas fa-info-circle"></i> Note: All fields are required for optimal website presentation.
                        </p>
                    </div>
                </div>
            `,
                                        width: '600px',
                                        showCloseButton: true,
                                        showConfirmButton: false,
                                        customClass: {
                                            container: 'welcome-guide-modal',
                                            popup: 'welcome-guide-popup',
                                            content: 'welcome-guide-content'
                                        }
                                    });
                                });
                            });
                        </script>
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