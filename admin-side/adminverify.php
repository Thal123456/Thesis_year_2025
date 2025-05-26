<?php
session_start();
include('../session/sessioncheck.php');
include '../php/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['verify_email'])) {
    $email = htmlspecialchars($_POST['email']);
    $verification_code = htmlspecialchars($_POST['verification_code']);

    $stmt = $conn->prepare("SELECT * FROM user_tbl WHERE email = ? AND reset_token_hash = ?");
    $stmt->bind_param("ss", $email, $verification_code);

    if ($stmt->execute()) {
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            header("Location: admin_newpassword.php?email=" . urlencode($email));
            exit();
        } else {
            echo "<script>alert('Invalid email or verification code.');</script>";
        }
    } else {
        echo "<script>alert('Error executing query!');</script>";
        echo "<script>window.location.href='assets/user_login.php';</script>";
    }

    $stmt->close();
}


// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Get user information
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT fullname, email, phone, permission, profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($full_name, $email, $contact_number, $permission, $profile_picture);
$stmt->fetch();
$stmt->close();

$conn->close();
?>

<?php include 'admin-includes/admin_head.php'; ?>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>
        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">View Profile</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                <span>Information about the Guest</span>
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
                                <li><a href="admin_section_1.php">General Settings
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="admin_settings_view_profile.php">View Profile
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li class="active"><a href="admin_account.php">Account Settings
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="admin_userregister.php">User Register
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="admin_auditlog.php">Audit Logs
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="../website/homepage.php">Go to Website
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>
                            </div>
                        </ul>
                    </div>
                </div>
                <div class="main-content">
                    <div class="settings-form-container">
                        <form class="settings-form" method="POST" enctype="multipart/form-data">
                            <div class="form-group" style="margin-bottom: 13px;">
                                <label for="" style="font-size: 18px;">Change Password</label>
                                <span style="color: #a1aab2; font-size: 13px;">To change your password please confirm
                                    here</span>
                            </div>
                            <hr>

                            <p></p>
                            <?php
                            // Get the email from URL parameter
                            $email = isset($_GET['email']) ? $_GET['email'] : '';

                            // Get the user_id and verification code
                            $stmt = $conn->prepare("
                                SELECT ar.token 
                                FROM admin_reset ar
                                JOIN user_tbl u ON ar.admin_reset_id = u.user_id
                                WHERE u.email = ? 
                                AND DATE(ar.created_at) = CURDATE()
                            ");
                            $stmt->bind_param("s", $email);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($row = $result->fetch_assoc()) {
                                echo "<div class='form-group'>";
                                echo "<label>Your Verification Code:</label>";
                                echo "<div style='padding: 10px; background-color: #f5f5f5; border: 1px solid #ddd; margin: 10px 0;'>";
                                echo htmlspecialchars($row['token']);
                                echo "</div>";
                                echo "</div>";
                            } else {
                                echo "<div class='form-group'>";
                                echo "<label>Wait for the Super Admin to send the code</label>";
                                echo "</div>";
                            }
                            ?>

                            <div class="main-form" style="margin-top: 30px;">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="text" name="email" value="<?php echo $_GET['email']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="verification_code">Verification Code</label>
                                    <input type="text" id="verification_code" name="verification_code" required>
                                </div>
                                <span style="color: #a1aab2; font-size: 13px;">Contact the superadmin to get the
                                    verification code</span>
                            </div>
                            <div class="white-btn" style="display: flex; justify-content: end; align-items: center;">
                                <input type="submit" name="verify_email" value="Verify"
                                    style="border-radius: 50px; padding: 13px 30px; background-color: #01968F; border: none; cursor: pointer; text-decoration: none; color: white;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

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