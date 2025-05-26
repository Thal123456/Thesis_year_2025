<?php
session_start();
include('../session/sessioncheck.php');
include '../php/connection.php';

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
                                <li><a href="hprofile.php">View Profile<i class="fa-solid fa-chevron-right"></i></a>
                                </li>
                            </div>
                            <div class="links">
                                <li class="active"><a href="haccount.php">Account Settings<i
                                            class="fa-solid fa-chevron-right"></i></a></li>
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
                        <form method="POST">
                            <div class="white-container">
                                <div class="white-header">
                                    <h3>Set New Password</h3>
                                </div>
                                <div class="white-description">
                                    <div class="description-con" style="padding-bottom: 15px;">
                                        <span style="color: #a1aab2; font-size: 13px;">Please enter
                                            new
                                            password</span>
                                    </div>
                                    <hr>
                                    <div class="email-container" style="margin-top: 30px;">
                                        <p style="font-weight: bold; font-size: 15px; margin-bottom: 10px;">
                                            Email</p>
                                        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"
                                            readonly>
                                        <p style="font-weight: bold; font-size: 15px; margin-bottom: 10px;">
                                            New Password</p>
                                        <input type="password" id="new_password" name="new_password"
                                            placeholder="New Password" required />
                                        <p style="font-weight: bold; font-size: 15px; margin-bottom: 10px;">
                                            New Confirm Password</p>
                                        <input type="password" name="confirm_password" placeholder="Confirm Password"
                                            required />
                                        <p id="message" style="display: none; font-size: 12px;">
                                            Password is <span id="strength"
                                                style="font-size: 12px; font-weight: 500;"></span></p>
                                    </div>
                                </div>
                                <div class="white-btn"
                                    style="display: flex; justify-content: end; align-items: center;">
                                    <input type="submit" name="update_password" value="Update"
                                        style="border-radius: 50px; padding: 13px 30px; background-color: #01968F; border: none; cursor: pointer; text-decoration: none; color: white;">
                                </div>
                            </div>
                            <?php
                            include '../php/connection.php';

                            $email = htmlspecialchars($_GET['email']);

                            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_password'])) {
                                $new_password = $_POST['new_password'];
                                $confirm_password = $_POST['confirm_password'];

                                if ($new_password !== $confirm_password) {
                                    echo "<p>Passwords do not match!</p>";
                                } else {
                                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                                    $stmt = $conn->prepare("UPDATE user_tbl SET password = ? WHERE email = ?");
                                    $stmt->bind_param("ss", $hashed_password, $email);

                                    if ($stmt->execute()) {
                                        echo "<script>
                                                Swal.fire({
                                                    title: 'Success!',
                                                    text: 'Password updated successfully!',
                                                    icon: 'success',
                                                    confirmButtonText: 'OK'
                                                }).then(() => {
                                                    window.location.href='user_profile.php';
                                                });
                                              </script>";
                                    } else {
                                        echo "<script>
                                                Swal.fire({
                                                    title: 'Error!',
                                                    text: 'Error updating password: " . $stmt->error . "',
                                                    icon: 'error',
                                                    confirmButtonText: 'OK'
                                                });
                                              </script>";
                                    }

                                    $stmt->close();
                                }
                            }
                            ?>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js" crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var pass = document.getElementById("new_password");
            var msg = document.getElementById("message");
            var strength = document.getElementById("strength");
            var form = document.querySelector("form"); // Adjusted to select the form correctly
            var passwordStrength = ""; // Variable to track password strength

            pass.addEventListener("input", () => {
                if (pass.value.length > 0) {
                    msg.style.display = "block"; // Show message
                } else {
                    msg.style.display = "none"; // Hide message
                }

                // Password strength criteria
                var hasUpperCase = /[A-Z]/.test(pass.value);
                var hasLowerCase = /[a-z]/.test(pass.value);
                var hasNumbers = /\d/.test(pass.value);
                var hasSpecialChars = /[!@#$%^&*(),.?":{}|<>]/.test(pass.value);
                var strengthCriteriaMet = hasUpperCase && hasLowerCase && hasNumbers && hasSpecialChars;

                if (pass.value.length >= 4 && !strengthCriteriaMet) {
                    strength.innerHTML = "weak (Requires uppercase, lowercase, number, and symbol)";
                    pass.style.borderColor = "#ff5925";
                    msg.style.color = "#ff5925";
                    passwordStrength = "weak"; // Update password strength variable
                } else if (pass.value.length >= 5 && pass.value.length < 8 && strengthCriteriaMet) {
                    strength.innerHTML = "medium";
                    pass.style.borderColor = "yellow";
                    msg.style.color = "yellow";
                    passwordStrength = "medium"; // Update password strength variable
                } else if (pass.value.length >= 8 && strengthCriteriaMet) {
                    strength.innerHTML = "strong";
                    pass.style.borderColor = "#26d730";
                    msg.style.color = "#26d730";
                    passwordStrength = "strong"; // Update password strength variable
                }
            });

            form.addEventListener("submit", function (event) {
                if (passwordStrength !== "strong") {
                    event.preventDefault(); // Prevent form submission
                    alert("Please choose a stronger password!"); // Alert the user
                }
            });
        });
    </script>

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

    .email-container {
        margin-top: 15px;
    }

    .email-container input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 0px;
        margin-bottom: 25px;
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

        /* Title and Header Section */
        .box-container-title {
            padding: 0;
        }

        .box-container-title span {
            font-size: 20px !important;
        }

        .four-box-container {
            padding: 0;
            flex-direction: column;
            gap: 10px;
        }

        .four-box-container span {
            font-size: 13px !important;
        }

        /* Breadcrumb */
        .breadcrumb {
            display: none;
        }

        /* Flex Container Layout */
        .flex-container {
            flex-direction: column-reverse;
            gap: 20px;
            margin-top: 15px;
        }

        /* Sidebar Settings */
        .sidebar-settings {
            width: 100%;
            margin-bottom: 15px;
        }

        .settings-links ul {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 0;
            margin: 0;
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
            transition: all 0.3s ease;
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Form Styling */
        .settings-form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #333;
        }

        .form-group span {
            display: block;
            margin-top: 5px;
            color: #a1aab2;
            font-size: 12px !important;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            border-color: #0175FE;
            outline: none;
        }

        nav .form-group input {
            display: none;
        }

        /* Read-only Input Styling */
        input[readonly] {
            background-color: #f5f5f5;
            cursor: not-allowed;
        }

        /* Password Input Specific */
        input[type="password"] {
            letter-spacing: 0.1em;
        }

        /* Submit Button */
        .button-container {
            margin-top: 25px;
            width: 100%;
        }

        .button-container input[type="submit"] {
            width: 100% !important;
            padding: 14px 30px !important;
            background-color: #01968F !important;
            color: white;
            border: none;
            border-radius: 50px !important;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        /* Error Message Styling */
        .error-message {
            color: #ff3333;
            font-size: 12px !important;
            margin-top: 5px;
            padding: 8px;
            border-radius: 4px;
            background-color: rgba(255, 51, 51, 0.1);
        }

        /* Divider */
        hr {
            margin: 15px 0;
            border: none;
            border-top: 1px solid #eee;
        }

        /* Section Title */
        .form-group label[style*="font-size: 18px"] {
            font-size: 16px !important;
            margin-bottom: 5px;
        }
    }

    /* Touch Device Optimizations */
    @media (max-width: 425px) and (hover: none) {
        .settings-links li a:active {
            opacity: 0.9;
        }

        .button-container input[type="submit"]:active {
            transform: scale(0.98);
            opacity: 0.9;
        }

        /* Improve touch targets */
        input,
        button,
        .settings-links li a {
            min-height: 44px;
        }
    }

    /* iOS Specific Adjustments */
    @supports (-webkit-touch-callout: none) {
        .main-content {
            padding-bottom: env(safe-area-inset-bottom);
        }

        input {
            font-size: 16px !important;
            /* Prevent zoom on iOS */
        }

        .button-container input[type="submit"] {
            -webkit-appearance: none;
            /* Remove iOS default button styling */
            margin: 0;
        }
    }
</style>