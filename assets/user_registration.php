<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';
require './vendor/autoload.php';

if (isset($_POST["register"])) {
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = $_POST["password"];
    $confirmpass = $_POST["confirmpass"];
    $gender = $_POST["gender"];
    $permission = $_POST["permission"];
    $idType = isset($_POST["idType"]) ? $_POST["idType"] : '';
    $status = 1;
    $idnumber = $_POST["idnumber"];
    $photo = $_FILES["photo"];
    $targetDir = "Photos/";
    $targetFile = $targetDir . basename($photo["name"]);
    $mail = new PHPMailer(true);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<script>alert("Invalid email address.");</script>';
        echo '<script>window.location.href = "user_registration.php";</script>';
        exit; // Stop further execution
    }

    // Ensure email is not empty before sending
    if (empty($email)) {
        echo '<script>alert("Email cannot be empty.");</script>';
        echo '<script>window.location.href = "user_registration.php";</script>';
        exit; // Stop further execution
    }

    try {
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'nhatalie.paras@cvsu.edu.ph';
        $mail->Password = 'qajx tgpe pcgw qrpv';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->setFrom('your_email@gmail.com', 'adnan-tech.com');
        $mail->addAddress($email, $fullname);

        $mail->isHTML(true);
        $verification_code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);
        $mail->Subject = 'Email verification';
        $mail->Body = '<p>Your verification code is: <b style="font-size:30px;">' . $verification_code . '</b></p>';

        // Send the email
        $mail->send();

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Database connection
        $conn = mysqli_connect("localhost", "root", "", "hostel_database");
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Check if email already exists
        $email_check_sql = "SELECT * FROM user_tbl WHERE email ='$email'";
        $email_check_result = $conn->query($email_check_sql);
        if ($email_check_result->num_rows > 0) {
            echo '<script>alert("Email already exists");</script>';
            echo '<script>window.location.href = "user_registration.php";</script>';
        } else {
            $sql = "SELECT IFNULL(MAX(user_id), 0) + 1 AS NextUserID FROM user_tbl";
            $stmt = mysqli_query($conn, $sql);

            if ($stmt === false) {
                die("Error fetching next UserID: " . mysqli_error($conn));
            }

            $row = mysqli_fetch_assoc($stmt);
            $nextUserID = $row['NextUserID'];

            $newUsername = 'user_' . str_pad($nextUserID, 4, '0', STR_PAD_LEFT);

            $photoPath = 'default_photo.jpg'; // Default photo

            if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['name']) {
                $photo = $_FILES['profile_photo']['name'];
                $photoPath = 'profile/' . basename($photo);

                if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $photoPath)) {
                } else {
                    // Handle the error if the file could not be moved
                    echo '<script>alert("Error moving uploaded file.");</script>';
                }
            }

            // Now $photoPath will either be the uploaded photo or the default photo

            $sql = "INSERT INTO user_tbl (status, fullname, email, phone, password, gender, idType, idnumber, photo, permission, verification_code, email_verify, unique_identifier, profile) 
                    VALUES ('$status', '$fullname', '$email', '$phone', '$hashed_password', '$gender', '$idType', '$idnumber', '$targetFile', '$permission', '$verification_code', NULL, '$newUsername', '$photoPath')";

            if (mysqli_query($conn, $sql)) {
                $modal_email = htmlspecialchars($email);
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }


}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration | Hostel Management </title>
    <link rel="stylesheet" href="../assets/css/style_register.css">
    <link rel="icon" href="img/logo_tab.png" type="x-icon">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .user-input-box {
            position: relative;
            margin-bottom: 15px;
        }

        .user-input-box input[type="password"] {
            padding-right: 35px;
        }

        .user-input-box .password-toggle {
            position: absolute;
            right: 21px;
            top: 55%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 15px;
            color: #666;
        }

        .user-input-box .confirmpass-toggle {
            position: absolute;
            right: 9px;
            top: 55%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 15px;
            color: #666;
        }

        .g-recaptcha {
            margin-top: 20px;
        }

        .form-submit-btn {
            margin-top: 20px;
        }

        .form-submit-btn input.enabled {
            cursor: pointer;
            /* Change to pointer when enabled */
        }

        .modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 1;
            /* Sit on top */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: hidden;
            /* Prevent scrolling */
            background-color: rgba(0, 0, 0, 0.4);
            /* Black w/ opacity */
        }

        .modal-content {
            background-color: #fefefe;
            margin: auto;
            /* Center horizontally */
            padding: 20px;
            border: 1px solid #888;
            width: 40%;
            max-width: 500px;
            /* Optional: Limit maximum width */
            height: auto;
            /* Adjust height based on content */
            position: relative;
            /* Position relative to allow absolute positioning inside */
            top: 50%;
            /* Center vertically */
            transform: translateY(-50%);
            /* Adjust for center alignment */
            text-align: center;
            /* Center text */
        }

        .modal-footer {
            position: absolute;
            /* Position absolutely relative to the modal-content */
            bottom: 20px;
            /* Adjust as needed */
            left: 50%;
            /* Center horizontally */
            transform: translateX(-50%);
            /* Adjust for center alignment */
            width: 100%;
            /* Full width of the modal-content */
            text-align: center;
            /* Center the text inside */
        }


        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .btn {
            padding: 10px 20px;
            margin: 10px;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }

        .btn-primary {
            background-color: #3085d6;
        }

        .btn-secondary {
            background-color: #6c757d;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0 0 0 / 60%);
            padding-top: 60px;
        }

        .codeMod {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0 0 0 / 60%);
            padding-top: 60px;

        }

        .modal-content {
            background-color: #fefefe;
            margin: -5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 100%;
            border-radius: 5px;
        }

        .modal-content p {
            padding: 0 0 15px;
            margin: 20px 20px;
            border-bottom: 1px solid gray;
            font-size: 16px;
            letter-spacing: 1px;
        }

        .modal-content h2 {
            padding: 10px;
            margin-bottom: 16px;
            border-bottom: 0.5px solid gray;
        }

        .code-email {
            border-radius: 50px;
            padding: 13px 30px;
            background-color: #01968F;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
        }

        .go-to-email {
            border-radius: 50px;
            padding: 13px 30px;
            background-color: #01968F;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
        }

        .go-to-verify {
            border-radius: 50px;
            padding: 13px 30px;
            background-color: #01968F;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
        }

        .modal-content input {
            padding: 10px 15px;
            border: 1px solid gray;
            border-radius: 5px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .back-btn {
            padding: 10px 30px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
            background-color: #1c2531;
            width: 100%;
            letter-spacing: 1px;
            font-size: 11px;
        }

        .back-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 10px;
        }

        .input-container {
            display: flex;
            align-items: center;
            position: relative;
            width: 100%;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="form-title">User Registration Form</h1>
        <form id="form" class="settings-form" method="POST" enctype="multipart/form-data">
            <div class="main-user-info">
                <div class="user-input-box">
                    <input type="hidden" name="profile_photo" required>
                    <input type="hidden" id="permission" name="permission" value="User">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" placeholder="Enter Full Name" autocomplete="name">
                    <p id="fullnameMessage" style="display: none; font-size: 12px;"></p>
                </div>
                <div class="user-input-box">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter Email" autocomplete="email">
                    <p id="emailMessage" style="display: none; font-size: 12px;"></p>
                </div>
                <div class="user-input-box">
                    <label for="address">Complete Address</label>
                    <input type="text" id="address" name="address" placeholder="Enter Complete Address"
                        autocomplete="add">
                    <p id="addressMessage" style="display: none; font-size: 12px;"></p>
                </div>
                <div class="user-input-box">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter Phone Number" autocomplete="tel">
                    <p id="phoneMessage" style="display: none; font-size: 12px;"></p>
                </div>
                <div class="user-input-box">
                    <label for="password">Password</label>
                    <div class="input-container">
                        <input type="password" id="password" name="password" placeholder="Enter Password"
                            autocomplete="new-password">
                        <i class="fas fa-eye password-toggle" id="password-toggle"></i>
                    </div>
                    <p id="message" style="display: none; font-size: 12px;">Password is <span id="strength"></span></p>
                </div>
                <div class="user-input-box">
                    <label for="confirmpass">Confirm Password</label>
                    <input type="password" id="confirmpass" name="confirmpass" placeholder="Confirm Password"
                        autocomplete="new-password">
                    <p id="message" style="display: none; font-size: 12px;">Password is <span id="strength"></span></p>
                    <p id="confirmpassMessage" style="display: none; font-size: 12px;"></p>
                </div>
                <div class="user-input-box">
                    <label for="idType">ID Type</label>
                    <select id="idType" name="idType">
                        <option value="" disabled selected>Select ID Type</option>
                        <option value="School ID">School ID</option>
                        <option value="Voters ID">Voters ID</option>
                        <option value="PhilHealth ID">PhilHealth ID</option>
                        <option value="SSS ID">SSS ID</option>
                        <option value="Postal ID">Postal ID</option>
                        <option value="Company ID">Company ID</option>
                        <option value="passport">Passport</option>
                        <option value="driver_license">Driver's License</option>
                        <option value="PhilSys ID">Philippine Identification System (PhilSys) ID</option>
                        <option value="Barangay Certification">Barangay Certification</option>
                        <option value="Others">Others</option>
                    </select>
                    <p id="idTypeMessage" style="display: none; font-size: 12px;"></p>
                </div>
                <div class="user-input-box">
                    <label for="idnumber">ID Number</label>
                    <input type="text" id="idnumber" name="idnumber" placeholder="Enter ID Number"
                        autocomplete="new-password">
                    <p id="idnumberMessage" style="display: none; font-size: 12px;"></p>
                </div>
                <div class="user-input-box">
                    <div class="pht">
                        <label for="photo">Upload ID Photo</label>
                        <input type="file" id="photo" name="photo" autocomplete="upload-photo"
                            onchange="previewPhoto()">
                        <img id="photoPreview" src="" alt="Photo Preview" style="display: none;">
                    </div>

                </div>
                <script>
                    function previewPhoto() {
                        const fileInput = document.getElementById('photo');
                        const photoPreview = document.getElementById('photoPreview');

                        if (fileInput.files && fileInput.files[0]) {
                            const reader = new FileReader();

                            reader.onload = function (e) {
                                photoPreview.src = e.target.result;
                                photoPreview.style.display = 'block'; // Show the preview image
                            }

                            reader.readAsDataURL(fileInput.files[0]);
                        } else {
                            photoPreview.style.display = 'none'; // Hide the preview image if no file is chosen
                        }
                    }
                </script>
                <div class="gender-details-box">
                    <span class="gender-title">Gender</span>
                    <div class="gender-category">
                        <input type="radio" name="gender" id="male" value="male">
                        <label for="male">Male</label>
                        <input type="radio" name="gender" id="female" value="female">
                        <label for="female">Female</label>
                    </div>
                </div>
            </div>
            <div class="g-recaptcha" data-sitekey="6LecvTQqAAAAADf6YlyB-eP9JZzItJI_a3IEsscV"></div>
            <label class="terms">By creating an account you agree to our <a href="#">Terms and Conditions</a> and our <a
                    href="#">Privacy Policy</a></label>
            <div class="form-submit-btn">
                <input type="submit" name="register" value="Register">
            </div>
        </form>
        <div class="login-redirect">
            <p>Already have an account? <a href="user_login.php">Login here</a></p>
        </div>
    </div>

    <div id="verificationModal" class="modal" style="display: <?php echo isset($modal_email) ? 'block' : 'none'; ?>;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Verify Your Email</h2>
            <p>We've sent a verification code to your email. Please check your inbox.</p>
            <button id="goToEmailBtn" style="margin-left: 10px;" class="go-to-email">Go to Email</button>
            <button id="openCodeModalBtn" style="margin-left: 10px;" class="go-to-verify">Verify Account</button>
        </div>
    </div>

    <div id="codeModal" class="codeMod">
        <div class="modal-content">
            <span class="close">&times;</span>
            <form method="POST" style="display: inline;">
                <h2>Verify Your Email</h2>
                <input type="hidden" name="email" value="<?php echo $modal_email ?? ''; ?>" required>
                <input type="text" name="verification_code" placeholder="Enter verification code" required />
                <input type="submit" name="verify_email" value="Verify Email" class="code-email">
                <?php
                if (isset($_POST["verify_email"])) {
                    $email = $_POST["email"];
                    $verification_code = $_POST["verification_code"];

                    $conn = mysqli_connect("localhost", "root", "", "hostel_database");

                    $sql = "UPDATE user_tbl SET email_verify = NOW() WHERE email = '$email' AND verification_code = '$verification_code'";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_affected_rows($conn) == 0) {
                        // Delete all user data if verification code fails
                        $delete_sql = "DELETE FROM user_tbl WHERE email = '$email'";
                        if (mysqli_query($conn, $delete_sql)) {
                            echo '<script>alert("User data deleted due to failed verification.");</script>';
                            echo "<script>window.location.href='user_registration.php';</script>";
                        } else {
                            echo "Error deleting user data: " . mysqli_error($conn);
                        }
                        die("Verification code failed");
                    }
                    echo "<script>alert('You can log in now');</script>";
                    echo "<script>window.location.href='user_login.php';</script>";
                    exit;
                }
                ?>
            </form>
            <div class="back-container">
                <button id="backToVerificationBtn" class="back-btn" style="margin-top: 10px;">Back to Verification
                    Instructions</button>
            </div>
            <?php if (isset($verification_message))
                echo "<p>$verification_message</p>"; ?>
        </div>
    </div>

    <script>
        //=--------------------------------------------- Show Modal ---------------------------------------------------

        var verificationModal = document.getElementById("verificationModal");
        var codeModal = document.getElementById("codeModal");
        var closeButtons = document.getElementsByClassName("close");
        var goToEmailBtn = document.getElementById("goToEmailBtn");
        var openCodeModalBtn = document.getElementById("openCodeModalBtn");

        for (let i = 0; i < closeButtons.length; i++) {
            closeButtons[i].onclick = function () {
                verificationModal.style.display = "none";
                codeModal.style.display = "none";
            }
        }

        window.onclick = function (event) {
            if (event.target == verificationModal) {
                verificationModal.style.display = "none";
            } else if (event.target == codeModal) {
                codeModal.style.display = "none";
            }
        }

        goToEmailBtn.onclick = function () {
            window.open("https://mail.google.com", "_blank");
        }


        openCodeModalBtn.onclick = function () {
            verificationModal.style.display = "none";
            codeModal.style.display = "block";
        }

        backToVerificationBtn.onclick = function () {
            codeModal.style.display = "none"; // 
            verificationModal.style.display = "block";
        }

        //=--------------------------------------------- Show Password ---------------------------------------------------

        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('password-toggle');
            const confirmpassInput = document.getElementById('confirmpass');
            const confirmpassToggle = document.getElementById('confirmpass-toggle');
            const submitBtn = document.getElementById('submit-btn');

            function togglePasswordVisibility(input, icon) {
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }

            passwordToggle.addEventListener('click', function () {
                togglePasswordVisibility(passwordInput, passwordToggle);
            });

            confirmpassToggle.addEventListener('click', function () {
                togglePasswordVisibility(confirmpassInput, confirmpassToggle);
            });

            // Function to enable the submit button after reCAPTCHA validation
            window.enableSubmitBtn = function () {
                submitBtn.classList.add('enabled');
                submitBtn.disabled = false; // Enable the submit button
            }

            // Disable submit button initially
            submitBtn.disabled = true;
        });

    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var pass = document.getElementById("password");
            var confirmPass = document.getElementById("confirmpass"); // Reference to confirm password field
            var msg = document.getElementById("message");
            var strength = document.getElementById("strength");
            var form = document.querySelector(".settings-form"); // Get the form element
            var submitButton = document.querySelector("input[type='submit']"); // Reference to the submit button

            function checkPasswordStrength() {
                const hasUpperCase = /[A-Z]/.test(pass.value);
                const hasLowerCase = /[a-z]/.test(pass.value);
                const hasNumbers = /\d/.test(pass.value);
                const hasSymbols = /[!@#$%^&*(),.?":{}|<>]/.test(pass.value);

                if (pass.value.length > 0) {
                    msg.style.display = "block";
                } else {
                    msg.style.display = "none";
                    submitButton.disabled = true;
                    return;
                }

                if (pass.value.length < 5 || !hasUpperCase || !hasLowerCase || !hasNumbers || !hasSymbols) {
                    strength.innerHTML = " Weak (Requires uppercase, lowercase, number, and symbol)";
                    pass.style.borderColor = "#ff5925";
                    msg.style.color = "#ff5925";
                    strength.style.color = "#ff5925";
                    submitButton.disabled = true;
                } else if (pass.value.length >= 5 && pass.value.length < 8) {
                    strength.innerHTML = " Medium (Consider using a longer password)";
                    pass.style.borderColor = "#FFA500";
                    msg.style.color = "#FFA500";
                    strength.style.color = "#FFA500";
                    submitButton.disabled = true;
                } else if (pass.value.length >= 8 && hasUpperCase && hasLowerCase && hasNumbers && hasSymbols) {
                    strength.innerHTML = " Strong";
                    pass.style.borderColor = "#26d730";
                    msg.style.color = "#26d730";
                    strength.style.color = "#26d730";
                    // Only enable submit if passwords also match
                    submitButton.disabled = !(pass.value === confirmPass.value);
                }
            }

            pass.addEventListener("input", checkPasswordStrength); // Call the function on input
            confirmPass.addEventListener("input", checkPasswordStrength); // Call the function on confirm password input

            form.addEventListener("submit", function (event) {
                if (pass.value.length < 5 || !/[A-Z]/.test(pass.value) || !/[a-z]/.test(pass.value) || !/\d/.test(pass.value) || !/[!@#$%^&*(),.?":{}|<>]/.test(pass.value)) {
                    event.preventDefault(); // Prevent form submission
                    alert("Please choose a stronger password!"); // Alert the user
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var fullname = document.getElementById("fullname");
            var fullnameMsg = document.getElementById("fullnameMessage");
            var form = document.querySelector(".settings-form");

            fullname.addEventListener("input", () => {
                if (fullname.value.length > 0) {
                    fullnameMsg.style.display = "none";
                    fullname.style.borderColor = "";
                } else {
                    fullnameMsg.innerText = "Full name is required.";
                    fullnameMsg.style.display = "block";
                    fullnameMsg.style.color = "red";
                    fullname.style.borderColor = "red";
                }
            });

            form.addEventListener("submit", function (event) {
                if (fullname.value.trim() === "") {
                    event.preventDefault();
                    fullnameMsg.innerText = "Full name is required.";
                    fullnameMsg.style.display = "block";
                    fullnameMsg.style.color = "red";
                    fullname.style.borderColor = "red";
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var email = document.getElementById("email");
            var emailMsg = document.getElementById("emailMessage");
            var form = document.querySelector(".settings-form");

            email.addEventListener("input", () => {
                if (email.value.length > 0) {
                    emailMsg.style.display = "none";
                    email.style.borderColor = "";
                } else {
                    emailMsg.innerText = "Email is required.";
                    emailMsg.style.display = "block";
                    emailMsg.style.color = "red";
                    email.style.borderColor = "red";
                }
            });

            form.addEventListener("submit", function (event) {
                if (email.value.trim() === "") {
                    event.preventDefault();
                    emailMsg.innerText = "Email is required.";
                    emailMsg.style.display = "block";
                    emailMsg.style.color = "red";
                    email.style.borderColor = "red";
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var address = document.getElementById("address");
            var addressMsg = document.getElementById("addressMessage");
            var form = document.querySelector(".settings-form"); // Get the form element

            address.addEventListener("input", () => {
                if (address.value.length > 0) {
                    addressMsg.style.display = "none"; // Hide message if address is provided
                    address.style.borderColor = ""; // Reset border color
                } else {
                    addressMsg.innerText = "Address is required."; // Set message
                    addressMsg.style.display = "block"; // Show message
                    addressMsg.style.color = "red"; // Change message color to red
                    address.style.borderColor = "red"; // Change border color to indicate error
                }
            });

            form.addEventListener("submit", function (event) {
                if (address.value.trim() === "") {
                    event.preventDefault(); // Prevent form submission
                    addressMsg.innerText = "Address is required."; // Set message
                    addressMsg.style.display = "block"; // Show message
                    addressMsg.style.color = "red"; // Change message color to red
                    address.style.borderColor = "red"; // Change border color to indicate error
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var phone = document.getElementById("phone");
            var phoneMsg = document.getElementById("phoneMessage");
            var form = document.querySelector(".settings-form"); // Get the form element

            phone.addEventListener("input", () => {
                if (phone.value.length > 0) {
                    phoneMsg.style.display = "none"; // Hide message if phone is provided
                    phone.style.borderColor = ""; // Reset border color
                } else {
                    phoneMsg.innerText = "Phone number is required."; // Set message
                    phoneMsg.style.display = "block"; // Show message
                    phoneMsg.style.color = "red"; // Change message color to red
                    phone.style.borderColor = "red"; // Change border color to indicate error
                }
            });

            form.addEventListener("submit", function (event) {
                if (phone.value.trim() === "") {
                    event.preventDefault(); // Prevent form submission
                    phoneMsg.innerText = "Phone number is required."; // Set message
                    phoneMsg.style.display = "block"; // Show message
                    phoneMsg.style.color = "red"; // Change message color to red
                    phone.style.borderColor = "red"; // Change border color to indicate error
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var phone = document.getElementById("phone");
            var phoneMsg = document.getElementById("phoneMessage");
            var form = document.querySelector(".settings-form"); // Get the form element

            phone.addEventListener("input", () => {
                if (phone.value.length > 0) {
                    phoneMsg.style.display = "none"; // Hide message if phone number is provided
                    phone.style.borderColor = ""; // Reset border color
                } else {
                    phoneMsg.innerText = "Phone number is required."; // Set message
                    phoneMsg.style.display = "block"; // Show message
                    phoneMsg.style.color = "red"; // Change message color to red
                    phone.style.borderColor = "red"; // Change border color to indicate error
                }
            });

            form.addEventListener("submit", function (event) {
                if (phone.value.trim() === "") {
                    event.preventDefault(); // Prevent form submission
                    phoneMsg.innerText = "Phone number is required."; // Set message
                    phoneMsg.style.display = "block"; // Show message
                    phoneMsg.style.color = "red"; // Change message color to red
                    phone.style.borderColor = "red"; // Change border color to indicate error
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var confirmpass = document.getElementById("confirmpass");
            var confirmpassMsg = document.getElementById("confirmpassMessage");
            var password = document.getElementById("password"); // Reference to the original password field
            var form = document.querySelector(".settings-form"); // Get the form element

            confirmpass.addEventListener("input", () => {
                if (confirmpass.value.length > 0) {
                    confirmpassMsg.style.display = "none"; // Hide message if confirm password is provided
                    confirmpass.style.borderColor = ""; // Reset border color
                } else {
                    confirmpassMsg.innerText = "Confirm password is required."; // Set message
                    confirmpassMsg.style.display = "block"; // Show message
                    confirmpassMsg.style.color = "red"; // Change message color to red
                    confirmpass.style.borderColor = "red"; // Change border color to indicate error
                }

                // Check if passwords match
                if (confirmpass.value !== password.value) {
                    confirmpassMsg.innerText = "Passwords do not match."; // Set message for mismatch
                    confirmpassMsg.style.display = "block"; // Show message
                    confirmpassMsg.style.color = "red"; // Change message color to red
                    confirmpass.style.borderColor = "red"; // Change border color to indicate error
                } else {
                    confirmpassMsg.style.display = "none"; // Hide message if passwords match
                    confirmpass.style.borderColor = "";
                }
            });

            form.addEventListener("submit", function (event) {
                if (confirmpass.value.trim() === "") {
                    event.preventDefault(); // Prevent form submission
                    confirmpassMsg.innerText = "Confirm password is required."; // Set message
                    confirmpassMsg.style.display = "block"; // Show message
                    confirmpassMsg.style.color = "red"; // Change message color to red
                    confirmpass.style.borderColor = "red"; // Change border color to indicate error
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var idType = document.getElementById("idType");
            var idTypeMsg = document.getElementById("idTypeMessage");
            var form = document.querySelector(".settings-form"); // Get the form element

            idType.addEventListener("change", () => {
                if (idType.value) {
                    idTypeMsg.style.display = "none"; // Hide message if ID Type is selected
                    idType.style.borderColor = ""; // Reset border color
                } else {
                    idTypeMsg.innerText = "ID Type is required."; // Set message
                    idTypeMsg.style.display = "block"; // Show message
                    idTypeMsg.style.color = "red"; // Change message color to red
                    idType.style.borderColor = "red"; // Change border color to indicate error
                }
            });

            form.addEventListener("submit", function (event) {
                if (!idType.value) {
                    event.preventDefault(); // Prevent form submission
                    idTypeMsg.innerText = "ID Type is required."; // Set message
                    idTypeMsg.style.display = "block"; // Show message
                    idTypeMsg.style.color = "red"; // Change message color to red
                    idType.style.borderColor = "red"; // Change border color to indicate error
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var idnumber = document.getElementById("idnumber");
            var idnumberMsg = document.getElementById("idnumberMessage");
            var form = document.querySelector(".settings-form"); // Get the form element

            idnumber.addEventListener("input", () => {
                if (idnumber.value.length > 0) {
                    idnumberMsg.style.display = "none";
                    idnumber.style.borderColor = "";
                } else {
                    idnumberMsg.innerText = "ID Number is required."; // Set message
                    idnumberMsg.style.display = "block";
                    idnumberMsg.style.color = "red";
                    idnumber.style.borderColor = "red";
                }
            });

            form.addEventListener("submit", function (event) {
                if (idnumber.value.trim() === "") {
                    event.preventDefault(); // Prevent form submission
                    idnumberMsg.innerText = "ID Number is required.";
                    idnumberMsg.style.display = "block";
                    idnumberMsg.style.color = "red";
                    idnumber.style.borderColor = "red";
                }
            });
        });
    </script>

</body>

</html>