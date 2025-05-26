<?php
session_start();
include('../session/sessioncheck.php');
include '../php/connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT fullname, email, phone, permission, profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($full_name, $email, $contact_number, $permission, $profile_picture);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<?php include 'user-include/user_head.php'; ?>

<body>
    <?php include 'user-include/user_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'user-include/user_header.php'; ?>
        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">View Profile</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                <span>Allows administrators to view and update their information.
                </span>
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="settings.php" style="color: #0175FE">Settings</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">View Profile</span>
                </div>
            </div>
            <div class="flex-container">
                <div class="sidebar-settings">
                    <div class="settings-links">
                        <ul>
                            <div class="links">
                                <li class="active"><a href="user_profile.php">View Profile<i
                                            class="fa-solid fa-chevron-right"></i></a></li>
                            </div>
                            <div class="links">
                                <li><a href="user_account.php">Account Settings<i
                                            class="fa-solid fa-chevron-right"></i></a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="user_history.php" style="white-space: nowrap;">Transaction History<i
                                            class="fa-solid fa-chevron-right"></i></a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="../website/homepage.php">Go to Website<i
                                            class="fa-solid fa-chevron-right"></i></a></li>
                            </div>
                        </ul>
                    </div>
                </div>
                <div class="main-content">
                    <div class="settings-form-container">
                        <form class="settings-form" method="POST" enctype="multipart/form-data">
                            <div class="form-group"
                                style="display: flex; align-items: center; justify-content: center;">
                                <label for="profile_picture">Change Profile</label>
                                <img src="../profile/<?php echo htmlspecialchars($profile_picture); ?>"
                                    alt="Profile Picture" id="current-profile-picture"
                                    style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 10px;">
                                <span style="color: #a1aab2; font-size: 13px;">Change your profile picture from
                                    here</span>
                                <input type="file" id="profile_picture" name="profile_picture" accept="image/*"
                                    style="display: none;" onchange="updateProfilePicture(this)">
                                <div class="upload-container"
                                    style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 20px;">
                                    <button type="button"
                                        onclick="document.getElementById('profile_picture').click();">Upload</button>
                                    <button type="button" onclick="resetProfilePicture();">Reset</button>
                                </div>
                            </div>
                            <div class="form-group" style="margin-bottom: 13px;">
                                <label for="" style="font-size: 18px;">Personal Information</label>
                                <span style="color: #a1aab2; font-size: 13px;">To change your personal detail , edit and
                                    save from here</span>
                            </div>
                            <hr>
                            <div class="main-form" style="margin-top: 30px;">
                                <div class="form-group">
                                    <label for="fullname">Fullname</label>
                                    <input type="text" id="fullname" name="fullname"
                                        value="<?php echo htmlspecialchars($full_name); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email"
                                        value="<?php echo htmlspecialchars($email); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="contact">Contact Number</label>
                                    <input type="text" id="contact" name="contact"
                                        value="<?php echo htmlspecialchars($contact_number); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="permission">Role</label>
                                    <input type="text" id="permission" name="permission"
                                        value="<?php echo htmlspecialchars($permission); ?>" readonly>
                                </div>
                            </div>
                            <div class="button-container">
                                <button type="submit" class="update-button">Update</button>
                            </div>
                            <?php
                            include '../php/connection.php';

                            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                                $updated_fullname = $_POST['fullname'];
                                $updated_contact = $_POST['contact'];

                                if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == UPLOAD_ERR_OK) {
                                    $file_tmp_path = $_FILES['profile_picture']['tmp_name'];
                                    $file_name = $_FILES['profile_picture']['name'];
                                    $file_size = $_FILES['profile_picture']['size'];
                                    $file_type = $_FILES['profile_picture']['type'];

                                    $upload_dir = '../profile/';
                                    $new_file_name = uniqid() . '-' . $file_name;
                                    $destination = $upload_dir . $new_file_name;

                                    if (move_uploaded_file($file_tmp_path, $destination)) {
                                        $update_stmt = $conn->prepare("UPDATE user_tbl SET fullname = ?, phone = ?, profile = ? WHERE user_id = ?");
                                        $update_stmt->bind_param("sssi", $updated_fullname, $updated_contact, $new_file_name, $user_id);
                                    } else {
                                        echo "<script>alert('Error uploading file.');</script>";
                                    }
                                } else {
                                    $update_stmt = $conn->prepare("UPDATE user_tbl SET fullname = ?, phone = ? WHERE user_id = ?");
                                    $update_stmt->bind_param("ssi", $updated_fullname, $updated_contact, $user_id);
                                }

                                if ($update_stmt->execute()) {
                                    echo "<script>
                                            Swal.fire({
                                                title: 'Success!',
                                                text: 'Profile updated successfully!',
                                                icon: 'success',
                                                confirmButtonText: 'OK',
                                                showCloseButton: true,
                                                timer: 3000,
                                                timerProgressBar: true,
                                                willClose: () => {
                                                    window.location.href = 'user_profile.php';
                                                }
                                            });
                                          </script>";
                                } else {
                                    echo "<script>
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Error updating profile',
                                                text: '" . $conn->error . "',
                                                confirmButtonText: 'Try Again',
                                                showCloseButton: true,
                                                footer: '<a href=\"help.php\">Need help?</a>'
                                            });
                                          </script>";
                                }

                                $update_stmt->close();
                            }
                            ?>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        function updateProfilePicture(input) {
            const file = input.files[0];
            const fileName = file ? file.name : 'No file chosen';
            Swal.fire({
                position: 'top-end',
                icon: 'info',
                title: 'Selected file',
                text: fileName,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                toast: true,
                background: '#fff',
                color: '#333',
                top: '200px',
                right: '20px'
            });

            // Preview the selected image
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('current-profile-picture').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }

        function resetProfilePicture() {
            document.getElementById('profile_picture').value = ''; // Clear the file input
            document.getElementById('current-profile-picture').src = '../profile/<?php echo htmlspecialchars($profile_picture); ?>'; // Reset to original image
            Swal.fire({
                position: 'top-end',
                icon: 'info',
                title: 'Profile picture selection reset.',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                toast: true,
                background: '#fff',
                color: '#333'
            });

        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js" crossorigin="anonymous"></script>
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
        padding: 27px 30px 0 35px;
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

    .settings-links a:hover {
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

    .form-group {
        display: flex;
        flex-direction: column;
        margin-bottom: 15px;
        width: 100%;
    }


    .form-group input {
        margin-bottom: 10px;
    }

    .settings-form .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: bold;
        font-size: 15px;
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
        margin-left: 16%;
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

    #current-profile-picture {
        border: 2px solid #01968F;
        /* Add a border around the profile picture */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        /* Add shadow for depth */
        transition: transform 0.3s;
        /* Smooth transition for hover effect */
    }

    #current-profile-picture:hover {
        transform: scale(1.05);
        /* Slightly enlarge on hover */
    }

    .form-group input[type="file"] {
        margin-top: 10px;
        /* Space between the image and the file input */
        padding: 5px;
        /* Add padding for better touch targets */
        border: 1px solid #ddd;
        /* Border for the file input */
        border-radius: 5px;
        /* Rounded corners */
        background-color: #f9f9f9;
        /* Light background for the input */
    }

    nav .form-group input {
        width: 100%;
        background-color: white;
        border-radius: 5px;
        border: 1px solid var(--secondary-color);
        outline: none;
        padding: 10px 36px 10px 16px;
        transition: all 0.3s ease;
        margin-top: 40px;
        display: flex;
    }

    @media (max-width: 425px) {
        #main-content {
            width: 100%;
            overflow-x: hidden;
        }

        main {
            position: relative;
            width: 106%;
            transition: all 0.3s ease;
            padding: 30px 30px;
            left: -3%;
        }

        /* Title Section */
        .box-container-title {
            padding: 0;
        }

        .box-container-title span {
            font-size: 20px !important;
        }

        .four-box-container {
            padding: 5px 0;
            flex-direction: column;
            gap: 10px;
        }

        .four-box-container span {
            font-size: 12px;
        }

        .breadcrumb {
            display: none;
        }

        /* Flex Container Layout */
        .flex-container {
            flex-direction: column;
            gap: 20px;
            padding: 0;
            flex-direction: column-reverse;
        }

        /* Sidebar Settings */
        .sidebar-settings {
            width: 100%;
            margin-bottom: 20px;
            margin-top: 2%;
        }

        .settings-links ul {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 0;
        }

        .settings-links .links {
            width: 100%;
        }

        .settings-links li a {
            padding: 12px 15px;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f5f5f5;
            border-radius: 8px;
        }

        .settings-links li.active a {
            color: white;
        }

        /* Main Content Area */
        .main-content {
            width: 100%;
            padding: 0;
        }

        .settings-form-container {
            padding: 15px;
            background: #fff;
            border-radius: 10px;
            margin-top: 2%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Form Styling */
        .settings-form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 20px;
            width: 100%;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        /* Profile Picture Section */
        .form-group img {
            width: 80px !important;
            height: 80px !important;
            margin: 10px 0;
        }

        .upload-container {
            flex-wrap: wrap;
            gap: 10px;
        }

        .upload-container button {
            padding: 8px 20px;
            font-size: 13px;
            border-radius: 5px;
            border: none;
            color: white;
            cursor: pointer;
        }

        .upload-container button:last-child {
            background-color: #f5f5f5;
            color: #333;
        }

        /* Form Groups Layout */
        .main-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .main-form .form-group {
            margin-bottom: 15px;
        }

        /* Update Button */
        .button-container {
            margin-top: 20px;
            width: 100%;
        }

        .update-button {
            width: 100%;
            padding: 12px;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        /* Additional Styling */
        hr {
            margin: 15px 0;
            border: none;
            border-top: 1px solid #eee;
        }

        /* Form Group Text Styles */
        .form-group span {
            display: block;
            margin-top: 5px;
            font-size: 12px !important;
        }

        /* Read-only Input Fields */
        input[readonly] {
            background-color: #f5f5f5;
            cursor: not-allowed;
        }

        nav .form-group input {
            display: none;
        }

        /* Touch-friendly Improvements */
        input,
        button {
            min-height: 44px;
            /* Minimum touch target size */
        }

        /* Error Messages */
        .error-message {
            color: #ff3333;
            font-size: 12px;
            margin-top: 5px;
        }

        /* Success Messages */
        .success-message {
            color: #00a854;
            font-size: 12px;
            margin-top: 5px;
        }
    }

    /* Additional Touch Device Optimizations */
    @media (max-width: 425px) and (hover: none) {

        .upload-container button:active,
        .update-button:active {
            opacity: 0.8;
            transform: scale(0.98);
        }

        .settings-links li a:active {
            opacity: 0.9;
        }
    }

    /* iOS-specific Adjustments */
    @supports (-webkit-touch-callout: none) {
        .main-content {
            padding-bottom: env(safe-area-inset-bottom);
        }

        input,
        button {
            font-size: 16px;
            /* Prevent zoom on iOS */
        }
    }
</style>