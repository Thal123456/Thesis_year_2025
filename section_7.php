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
<title> General Settings - Section 7 | Hostel Management </title>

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
                    <span style="cursor: default; color: #5C5C5C">Section 7</span>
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
                    <div class="tab" id="facilityInfoTab">
                        Section 6
                    </div>
                </a>
                <a href="section_7.php">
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

                            // Handle logo upload
                            if (!empty($_FILES['footer-logo']['name'])) {
                                $footer_logo = $_FILES['footer-logo']['name'];
                                $target_dir = "homepage_details/";
                                $target_file = $target_dir . basename($footer_logo);
                                move_uploaded_file($_FILES['footer-logo']['tmp_name'], $target_file);
                                $fieldsToUpdate[] = "`footer-logo` = ?";
                                $params[] = $footer_logo;
                                $types .= 's';
                            }

                            // Handle other fields
                            if (!empty($_POST['footer-description'])) {
                                $fieldsToUpdate[] = "`footer-description` = ?";
                                $params[] = $_POST['footer-description'];
                                $types .= 's';
                            }

                            if (!empty($_POST['footer-address'])) {
                                $fieldsToUpdate[] = "`footer-address` = ?";
                                $params[] = $_POST['footer-address'];
                                $types .= 's';
                            }

                            if (!empty($_POST['footer-email'])) {
                                $fieldsToUpdate[] = "`footer-email` = ?";
                                $params[] = $_POST['footer-email'];
                                $types .= 's';
                            }

                            if (!empty($_POST['footer-contact'])) {
                                $fieldsToUpdate[] = "`footer-contact` = ?";
                                $params[] = $_POST['footer-contact'];
                                $types .= 's';
                            }

                            if (!empty($_POST['footer-fb'])) {
                                $fieldsToUpdate[] = "`footer-fb` = ?";
                                $params[] = $_POST['footer-fb'];
                                $types .= 's';
                            }

                            if (!empty($_POST['footer-ig'])) {
                                $fieldsToUpdate[] = "`footer-ig` = ?";
                                $params[] = $_POST['footer-ig'];
                                $types .= 's';
                            }

                            if (!empty($_POST['footer-tw'])) {
                                $fieldsToUpdate[] = "`footer-tw` = ?";
                                $params[] = $_POST['footer-tw'];
                                $types .= 's';
                            }

                            // Check if there are fields to update
                            if (!empty($fieldsToUpdate)) {
                                $query = "UPDATE general_setting_section6 SET " . implode(', ', $fieldsToUpdate);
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
                            window.location.href = 'section_9.php';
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
                        $query = "SELECT * FROM general_setting_section6 LIMIT 1";
                        $result = mysqli_query($conn, $query);
                        $settings = mysqli_fetch_assoc($result);
                        ?>
                        <form class="settings-form" enctype="multipart/form-data" method="POST">
                            <div class="form-group">
                                <div class="section-container"
                                    style="display:flex; justify-content:center; align-items: center; margin-bottom: 10px;">
                                    <span
                                        style="color: gray; font-size:14px; font-style:italic; margin-right: 10px;">Footer
                                        Section</span>
                                    <i class="fa-regular fa-circle-question footer" id="footer"
                                        style="cursor: pointer; font-size: 17px;"></i>
                                </div>
                                <div class="label_logo" style="display: flex; align-items: center;">
                                    <label for="footer-logo" style="margin-right: 39%;">Hostel Logo </label>
                                </div>
                                <div class="image-container">
                                    <input type="file" id="footer-logo" name="footer-logo" accept="image/*">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="footer-description">Description</label>
                                <input type="text" id="footer-description" name="footer-description"
                                    value="<?php echo isset($settings['footer-description']) ? htmlspecialchars($settings['footer-description']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="footer-address">Hostel Address</label>
                                <input type="text" id="footer-address" name="footer-address"
                                    value="<?php echo isset($settings['footer-address']) ? htmlspecialchars($settings['footer-address']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="footer-email">Email Address</label>
                                <input type="text" id="footer-email" name="footer-email"
                                    value="<?php echo isset($settings['footer-email']) ? htmlspecialchars($settings['footer-email']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="footer-contact">Contact</label>
                                <input type="text" id="footer-contact" name="footer-contact"
                                    value="<?php echo isset($settings['footer-contact']) ? htmlspecialchars($settings['footer-contact']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="footer-fb">Facebook URL</label>
                                <input type="text" id="footer-fb" name="footer-fb"
                                    value="<?php echo isset($settings['footer-fb']) ? htmlspecialchars($settings['footer-fb']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="footer-ig">Instagram URL</label>
                                <input type="text" id="footer-ig" name="footer-ig"
                                    value="<?php echo isset($settings['footer-ig']) ? htmlspecialchars($settings['footer-ig']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="footer-tw">Twitter URL</label>
                                <input type="text" id="footer-tw" name="footer-tw"
                                    value="<?php echo isset($settings['footer-tw']) ? htmlspecialchars($settings['footer-tw']) : ''; ?>">
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const questionIcons = document.querySelectorAll('.footer');

                                    questionIcons.forEach((icon) => {
                                        icon.addEventListener('click', function (e) {
                                            e.preventDefault();

                                            Swal.fire({
                                                title: 'Footer Section Guide',
                                                html: `
                    <div style="text-align: left; padding: 20px;">
                        <div style="border: 1px dashed #ccc; margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 20px;">
                                <div style="text-align: center;">
                                    <img src="assets/img/footer_section.png" alt="Sample Footer Section" style="max-width: 100%; border-radius: 5px;">
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 15px;">
                            <h4 style="margin-bottom: 15px; color: #01968F;">Footer Components:</h4>
                            
                            <div style="margin-bottom: 20px;">
                                <h5 style="color: #333; margin-bottom: 8px;">1. Hostel Logo</h5>
                                <p style="color: #666; margin-left: 15px;">
                                    • Required dimensions: 176px × 58.66px<br>
                                    • Accepted formats: PNG, JPEG<br>
                                    • Maximum file size: 2MB<br>
                                    • Preferably with transparent background<br>
                                    • Should be clear and readable at smaller sizes
                                </p>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <h5 style="color: #333; margin-bottom: 8px;">2. Description</h5>
                                <p style="color: #666; margin-left: 15px;">
                                    • Brief summary of your hostel<br>
                                    • Recommended length: 15-25 words<br>
                                    • Include key unique selling points<br>
                                    • Example:<br>
                                    "A comfortable and affordable hostel in the heart of the city, offering modern amenities and a welcoming atmosphere for travelers."
                                </p>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <h5 style="color: #333; margin-bottom: 8px;">3. Contact Information</h5>
                                <p style="color: #666; margin-left: 15px;">
                                    <strong>Hostel Address:</strong><br>
                                    • Complete physical address<br>
                                    • Include landmarks if helpful<br><br>
                                    
                                    <strong>Email Address:</strong><br>
                                    • Use a professional email address<br>
                                    • Example: "infoyourhostel@gmail.com"<br><br>
                                    
                                    <strong>Contact Number:</strong><br>
                                    • Include country code<br>
                                    • Example: "+63 X XXXX XXXX"
                                </p>
                            </div>

                            <div style="margin-bottom: 20px;">
                                <h5 style="color: #333; margin-bottom: 8px;">4. Social Media Links</h5>
                                <p style="color: #666; margin-left: 15px;">
                                    • Facebook URL: Complete profile URL<br>
                                    • Instagram URL: Complete profile URL<br>
                                    • Twitter URL: Complete profile URL<br>
                                    • Example format: "https://www.facebook.com/yourhostel"<br>
                                    • Ensure all links are active and correct
                                </p>
                            </div>
                        </div>

                        <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                            <h4 style="margin-bottom: 10px; color: #01968F;">Best Practices:</h4>
                            <ul style="list-style-type: none; padding-left: 0;">
                                <li style="margin-bottom: 8px; color: #666;">• Keep contact information up-to-date</li>
                                <li style="margin-bottom: 8px; color: #666;">• Ensure all social media links are active</li>
                                <li style="margin-bottom: 8px; color: #666;">• Use consistent branding across all elements</li>
                                <li style="margin-bottom: 8px; color: #666;">• Make contact information easily readable</li>
                            </ul>
                        </div>

                        <div style="margin-top: 15px; padding: 10px; background: #e5f6ff; border-radius: 5px;">
                            <p style="color: #0066cc; margin: 0;">
                                <i class="fas fa-lightbulb"></i> Tip: The footer is often the go-to place for contact information. 
                                Ensure all details are accurate and easily accessible to your potential guests.
                            </p>
                        </div>
                    </div>
                `,
                                                width: '600px',
                                                showCloseButton: true,
                                                showConfirmButton: false,
                                                customClass: {
                                                    container: 'footer-section-modal',
                                                    popup: 'footer-section-popup',
                                                    content: 'footer-section-content'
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