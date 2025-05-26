<?php
session_start();
include('session/sessioncheck.php');
include 'php/connection.php';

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

<?php include 'includes/head.php'; ?>

<body>
    <?php include 'includes/sidebar.php'; ?>
    <div id="main-content">
        <?php include 'includes/header.php'; ?>
        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">View Profile</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                <span>Allows administrators to view and update their information.
                </span>
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="section_1.php" style="color: #0175FE">Settings</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">View Profile</span>
                </div>
            </div>
            <div class="flex-container">
                <div class="sidebar-settings">
                    <div class="settings-links">
                        <ul>
                            <div class="links">
                                <li><a href="section_1.php">General Settings<i
                                            class="fa-solid fa-chevron-right"></i></a>
                                </li>
                            </div>
                            <div class="links">
                                <li class="active"><a href="settings_view_profile.php">View Profile<i
                                            class="fa-solid fa-chevron-right"></i></a></li>
                            </div>
                            <div class="links">
                                <li><a href="superadmin_account.php">Account Details<i
                                            class="fa-solid fa-chevron-right"></i></a></li>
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
                                <li><a href="userregister.php">User Register<i
                                            class="fa-solid fa-chevron-right"></i></a></li>
                            </div>
                            <div class="links">
                                <li><a href="auditlog.php">Audit Logs<i class="fa-solid fa-chevron-right"></i></a></li>
                            </div>
                            <div class="links">
                                <li><a href="website/homepage.php">Go to Website<i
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
                                <img src="profile/<?php echo htmlspecialchars($profile_picture); ?>"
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
                                        value="<?php echo htmlspecialchars($email); ?>" required>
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
                            include 'php/connection.php';

                            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                                $updated_fullname = $_POST['fullname'];
                                $updated_email = $_POST['email'];
                                $updated_contact = $_POST['contact'];

                                if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == UPLOAD_ERR_OK) {
                                    $file_tmp_path = $_FILES['profile_picture']['tmp_name'];
                                    $file_name = $_FILES['profile_picture']['name'];
                                    $file_size = $_FILES['profile_picture']['size'];
                                    $file_type = $_FILES['profile_picture']['type'];

                                    $upload_dir = 'profile/';
                                    $new_file_name = uniqid() . '-' . $file_name;
                                    $destination = $upload_dir . $new_file_name;

                                    if (move_uploaded_file($file_tmp_path, $destination)) {
                                        $update_stmt = $conn->prepare("UPDATE user_tbl SET fullname = ?, email = ?, phone = ?, profile = ? WHERE user_id = ?");
                                        $update_stmt->bind_param("ssssi", $updated_fullname, $updated_email, $updated_contact, $new_file_name, $user_id);
                                    } else {
                                        echo "<script>alert('Error uploading file.');</script>";
                                    }
                                } else {
                                    $update_stmt = $conn->prepare("UPDATE user_tbl SET fullname = ?, email = ?, phone = ? WHERE user_id = ?");
                                    $update_stmt->bind_param("sssi", $updated_fullname, $updated_email, $updated_contact, $user_id);
                                }

                                // Execute the update statement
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
                                            window.location.href = 'settings_view_profile.php';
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