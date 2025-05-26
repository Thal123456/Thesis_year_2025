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
<title> General Settings - Section 3 | Hostel Management </title>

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
                <span>IGeneral settings allow you to customize various aspects of your homepage.</span>
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="section_1.php" style="color: #0175FE">Settings</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">General Settings</span>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Section 3</span>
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
                    <div class="tab active" id="facilityInfoTab">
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

                            // Handle image uploads and prepare update query for each section
                            $sections = ['first', 'second', 'third', 'fourth', 'fifth', 'sixth'];
                            foreach ($sections as $section) {
                                $logoVar = $section . '-guide-logo';
                                $titleVar = $section . '-guide-title';
                                $descVar = $section . '-guide-description';

                                // Handle logo upload
                                if (!empty($_FILES[$logoVar]['name'])) {
                                    $logoName = $_FILES[$logoVar]['name'];
                                    $target_dir = "homepage_details/";
                                    $target_file = $target_dir . basename($logoName);
                                    move_uploaded_file($_FILES[$logoVar]['tmp_name'], $target_file);
                                    $fieldsToUpdate[] = "`$logoVar` = ?";
                                    $params[] = $logoName;
                                    $types .= 's';
                                }

                                // Handle title update
                                if (!empty($_POST[$titleVar])) {
                                    $fieldsToUpdate[] = "`$titleVar` = ?";
                                    $params[] = $_POST[$titleVar];
                                    $types .= 's';
                                }

                                // Handle description update
                                if (!empty($_POST[$descVar])) {
                                    $fieldsToUpdate[] = "`$descVar` = ?";
                                    $params[] = $_POST[$descVar];
                                    $types .= 's';
                                }
                            }

                            // Check if there are fields to update
                            if (!empty($fieldsToUpdate)) {
                                $query = "UPDATE general_setting_section3 SET " . implode(', ', $fieldsToUpdate);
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
                                                   window.location.href = 'section_3.php';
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

                        // Fetch existing settings
                        $query = "SELECT * FROM general_setting_section3 LIMIT 1";
                        $result = mysqli_query($conn, $query);
                        $settings = mysqli_fetch_assoc($result);
                        ?>

                        <form class="settings-form" enctype="multipart/form-data" method="POST">
                            <div class="form-group">
                                <div class="section-container"
                                    style="display:flex; justify-content:center; align-items: center; margin-bottom: 10px;">
                                    <span
                                        style="color: gray; font-size:14px; font-style:italic; margin-right: 10px;">1st
                                        Section</span>
                                    <i class="fa-regular fa-circle-question works" id="works"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="sub-container">
                                    <div class="guide-logo-container">
                                        <label for="first-guide-logo">Guide Logo</label>
                                        <input type="file" id="first-guide-logo" name="first-guide-logo"
                                            accept="image/*">
                                    </div>
                                    <div class="guide-title-container">
                                        <label for="first-guide-title">Guide Title</label>
                                        <input type="text" id="first-guide-title" name="first-guide-title"
                                            value="<?php echo isset($settings['first-guide-title']) ? htmlspecialchars($settings['first-guide-title']) : ''; ?>">
                                    </div>
                                    <div class="guide-description-container">
                                        <label for="first-guide-description">Guide Description</label>
                                        <input type="text" id="first-guide-description" name="first-guide-description"
                                            value="<?php echo isset($settings['first-guide-description']) ? htmlspecialchars($settings['first-guide-description']) : ''; ?>">
                                    </div>
                                </div>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    // Select all elements with class 'works'
                                    const questionIcons = document.querySelectorAll('.works');

                                    // Add click event listener to each icon
                                    questionIcons.forEach((icon, index) => {
                                        icon.addEventListener('click', function (e) {
                                            e.preventDefault();

                                            Swal.fire({
                                                title: `Section Guide`,
                                                html: `
                    <div style="text-align: left; padding: 20px;">
                        <div style="border: 1px dashed #ccc; margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 20px;">
                                <div style="text-align: center;">
                                    <img src="assets/img/works_section.jpg" alt="Sample Guide Logo" style="max-width: 100%; border-radius: 5px; ">
                                </div>
                            </div>
                        </div>
    
                        <div style="margin-top: 15px;">
                            <h4 style="margin-bottom: 15px; color: #01968F;">Section Components:</h4>
                            
                            <div style="margin-bottom: 20px;">
                                <h5 style="color: #333; margin-bottom: 8px;">1. Guide Logo</h5>
                                <p style="color: #666; margin-left: 15px;">
                                    • Recommended size: 64x64 pixels<br>
                                    • Accepted formats: PNG, SVG (preferred for icons)<br>
                                    • Maximum file size: 1MB<br>
                                    • Use transparent background if possible
                                </p>
                            </div>
    
                            <div style="margin-bottom: 20px;">
                                <h5 style="color: #333; margin-bottom: 8px;">2. Guide Title</h5>
                                <p style="color: #666; margin-left: 15px;">
                                    • Short, descriptive title for the step<br>
                                    • Recommended length: 2-4 words<br>
                                    • Should be action-oriented<br>
                                    • Example: "Choose Room Type"
                                </p>
                            </div>
    
                            <div style="margin-bottom: 20px;">
                                <h5 style="color: #333; margin-bottom: 8px;">3. Guide Description</h5>
                                <p style="color: #666; margin-left: 15px;">
                                    • Clear explanation of the step<br>
                                    • Recommended length: 10-15 words<br>
                                    • Use simple, straightforward language<br>
                                    • Focus on user benefits
                                </p>
                            </div>
                        </div>
    
                        <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                            <h4 style="margin-bottom: 10px; color: #01968F;">Best Practices:</h4>
                            <ul style="list-style-type: none; padding-left: 0;">
                                <li style="margin-bottom: 8px; color: #666;">• Keep information concise and clear</li>
                                <li style="margin-bottom: 8px; color: #666;">• Use consistent style across all sections</li>
                                <li style="margin-bottom: 8px; color: #666;">• Ensure icon matches the step description</li>
                                <li style="margin-bottom: 8px; color: #666;">• Maintain professional tone</li>
                            </ul>
                        </div>
    
                        <div style="margin-top: 15px; padding: 10px; background: #e5f6ff; border-radius: 5px;">
                            <p style="color: #0066cc; margin: 0;">
                                <i class="fas fa-lightbulb"></i> Tip: This section should clearly explain one step in the process of using your hostel's services.
                            </p>
                        </div>
                    </div>
                `,
                                                width: '600px',
                                                showCloseButton: true,
                                                showConfirmButton: false,
                                                customClass: {
                                                    container: 'guide-section-modal',
                                                    popup: 'guide-section-popup',
                                                    content: 'guide-section-content'
                                                }
                                            });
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
                                    <i class="fa-regular fa-circle-question works" id="works"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="sub-container">
                                    <div class="guide-logo-container">
                                        <label for="second-guide-logo">Guide Logo</label>
                                        <input type="file" id="second-guide-logo" name="second-guide-logo"
                                            accept="image/*">
                                    </div>
                                    <div class="guide-title-container">
                                        <label for="second-guide-title">Guide Title</label>
                                        <input type="text" id="second-guide-title" name="second-guide-title"
                                            value="<?php echo isset($settings['second-guide-title']) ? htmlspecialchars($settings['second-guide-title']) : ''; ?>">
                                    </div>
                                    <div class="guide-description-container">
                                        <label for="second-guide-description">Guide Description</label>
                                        <input type="text" id="second-guide-description" name="second-guide-description"
                                            value="<?php echo isset($settings['second-guide-description']) ? htmlspecialchars($settings['second-guide-description']) : ''; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="section-container"
                                    style="display:flex; justify-content:center; align-items: center; margin-bottom: 10px;">
                                    <span
                                        style="color: gray; font-size:14px; font-style:italic; margin-right: 10px;">3rd
                                        Section</span>
                                    <i class="fa-regular fa-circle-question works" id="works"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="sub-container">
                                    <div class="guide-logo-container">
                                        <label for="third-guide-logo">Guide Logo</label>
                                        <input type="file" id="third-guide-logo" name="third-guide-logo"
                                            accept="image/*">
                                    </div>
                                    <div class="guide-title-container">
                                        <label for="third-guide-title">Guide Title</label>
                                        <input type="text" id="third-guide-title" name="third-guide-title"
                                            value="<?php echo isset($settings['third-guide-title']) ? htmlspecialchars($settings['third-guide-title']) : ''; ?>">
                                    </div>
                                    <div class="guide-description-container">
                                        <label for="third-guide-description">Guide Description</label>
                                        <input type="text" id="third-guide-description" name="third-guide-description"
                                            value="<?php echo isset($settings['third-guide-description']) ? htmlspecialchars($settings['third-guide-description']) : ''; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="section-container"
                                    style="display:flex; justify-content:center; align-items: center; margin-bottom: 10px;">
                                    <span
                                        style="color: gray; font-size:14px; font-style:italic; margin-right: 10px;">4th
                                        Section</span>
                                    <i class="fa-regular fa-circle-question works" id="works"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="sub-container">
                                    <div class="guide-logo-container">
                                        <label for="fourth-guide-logo">Guide Logo</label>
                                        <input type="file" id="fourth-guide-logo" name="fourth-guide-logo"
                                            accept="image/*">
                                    </div>
                                    <div class="guide-title-container">
                                        <label for="fourth-guide-title">Guide Title</label>
                                        <input type="text" id="fourth-guide-title" name="fourth-guide-title"
                                            value="<?php echo isset($settings['fourth-guide-title']) ? htmlspecialchars($settings['fourth-guide-title']) : ''; ?>">
                                    </div>
                                    <div class="guide-description-container">
                                        <label for="fourth-guide-description">Guide Description</label>
                                        <input type="text" id="fourth-guide-description" name="fourth-guide-description"
                                            value="<?php echo isset($settings['fourth-guide-description']) ? htmlspecialchars($settings['fourth-guide-description']) : ''; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="section-container"
                                    style="display:flex; justify-content:center; align-items: center; margin-bottom: 10px;">
                                    <span
                                        style="color: gray; font-size:14px; font-style:italic; margin-right: 10px;">5th
                                        Section</span>
                                    <i class="fa-regular fa-circle-question works" id="works"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="sub-container">
                                    <div class="guide-logo-container">
                                        <label for="fifth-guide-logo">Guide Logo</label>
                                        <input type="file" id="fifth-guide-logo" name="fifth-guide-logo"
                                            accept="image/*">
                                    </div>
                                    <div class="guide-title-container">
                                        <label for="fifth-guide-title">Guide Title</label>
                                        <input type="text" id="fifth-guide-title" name="fifth-guide-title"
                                            value="<?php echo isset($settings['fifth-guide-title']) ? htmlspecialchars($settings['fifth-guide-title']) : ''; ?>">
                                    </div>
                                    <div class="guide-description-container">
                                        <label for="fifth-guide-description">Guide Description</label>
                                        <input type="text" id="fifth-guide-description" name="fifth-guide-description"
                                            value="<?php echo isset($settings['fifth-guide-description']) ? htmlspecialchars($settings['fifth-guide-description']) : ''; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="section-container"
                                    style="display:flex; justify-content:center; align-items: center; margin-bottom: 10px;">
                                    <span
                                        style="color: gray; font-size:14px; font-style:italic; margin-right: 10px;">6th
                                        Section</span>
                                    <i class="fa-regular fa-circle-question works" id="works"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="sub-container">
                                    <div class="guide-logo-container">
                                        <label for="sixth-guide-logo">Guide Logo</label>
                                        <input type="file" id="sixth-guide-logo" name="sixth-guide-logo"
                                            accept="image/*">
                                    </div>
                                    <div class="guide-title-container">
                                        <label for="sixth-guide-title">Guide Title</label>
                                        <input type="text" id="sixth-guide-title" name="sixth-guide-title"
                                            value="<?php echo isset($settings['sixth-guide-title']) ? htmlspecialchars($settings['sixth-guide-title']) : ''; ?>">
                                    </div>
                                    <div class="guide-description-container">
                                        <label for="sixth-guide-description">6th-Guide Description</label>
                                        <input type="text" id="sixth-guide-description" name="sixth-guide-description"
                                            value="<?php echo isset($settings['sixth-guide-description']) ? htmlspecialchars($settings['sixth-guide-description']) : ''; ?>">
                                    </div>
                                </div>
                            </div>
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
        margin-bottom: 10px;
    }



    .guide-logo-container {
        width: 100%;
    }

    .sub-container .guide-logo-container label {
        font-size: 16px;
    }

    .guide-title-container {
        width: 100%;
    }

    .sub-container .guide-title-container label {
        font-size: 16px;
    }

    .guide-description-container {
        width: 100%;
    }

    .sub-container .guide-description-container label {
        font-size: 16px;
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