<?php
session_start();
//include '../loader.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="img/logo_tab.png" type="x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login | Hostel Management</title>
    <link rel="stylesheet" href="../assets/css/user_logins.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .signup-redirect-3 {
            text-align: start;
            margin-top: 20px;
        }

        .signup-redirect-3 p {
            font-size: 12px;
            color: #fefdfd;
            margin: 0;
        }

        .signup-redirect-3 a {
            color: #feffff;
            text-decoration: none;
            font-weight: bold;
        }

        .signup-redirect-3 a:hover {
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-decoration-skip-ink: none;
        }

        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <?php
    // Initialize attempt tracking
    if (!isset($_SESSION['user_login_attempts'])) {
        $_SESSION['user_login_attempts'] = 0;
        $_SESSION['user_last_attempt_time'] = 0;
    }

    // Check if lockout period has passed
    $lockout_duration = 120; // 2 minutes in seconds
    $current_time = time();
    $time_remaining = 0;

    if ($_SESSION['user_login_attempts'] >= 3) {
        $time_elapsed = $current_time - $_SESSION['user_last_attempt_time'];
        if ($time_elapsed < $lockout_duration) {
            $time_remaining = $lockout_duration - $time_elapsed;
        } else {
            // Reset attempts after lockout period
            $_SESSION['user_login_attempts'] = 0;
        }
    }
    ?>
    <div class="container">
        <h1 class="form-title">User Login Form</h1>
        <div class="error-message" id="error-message"></div>
        <form id="form" class="form" method="POST">
            <div class="main-user-info">
                <div class="user-input-box">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter email" required autocomplete="email">
                </div>
                <div class="user-input-box">
                    <label for="password">Password</label>
                    <div class="password-container">
                        <input type="password" id="password" name="password" placeholder="Enter password" required
                            autocomplete="new-password">
                        <i class="fas fa-eye password-toggle"></i>
                    </div>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const passwordInput = document.getElementById('password');
                        const passwordToggle = document.querySelector('.password-toggle');

                        passwordToggle.addEventListener('click', function () {
                            if (passwordInput.type === 'password') {
                                passwordInput.type = 'text';
                                passwordToggle.classList.remove('fa-eye');
                                passwordToggle.classList.add('fa-eye-slash');
                            } else {
                                passwordInput.type = 'password';
                                passwordToggle.classList.remove('fa-eye-slash');
                                passwordToggle.classList.add('fa-eye');
                            }
                        });
                    });
                </script>
            </div>
            <div class="remember-forgot">
                <label class="remember-me">
                    <input type="checkbox" id="remember" name="remember"> Remember me
                </label>
                <a href="../forgot_password.php" class="forgot-password">Forgot Password?</a>
            </div>
            <div class="form-submit-btn">
                <input type="submit" value="Login" <?php echo $time_remaining > 0 ? 'disabled' : ''; ?>>
                <?php if ($time_remaining > 0): ?>
                    <p style="color: red; font-size: 14px;">Please wait <?php echo ceil($time_remaining); ?> seconds before
                        trying again.</p>
                <?php endif; ?>
            </div>
        </form>
        <div class="signup-container">
            <div class="signup-redirect">
                <p>Don't have an account? <a href="user_registration.php">Sign up</a></p>
            </div>
            <div class="line"></div>
            <div class="signup-redirect-2">
                <p>Not a User? <a href="../index.php">Login as Admin</a></p>
            </div>
            <div class="signup-redirect-3">
                <p><a href="../website/homepage.php">Go to Website</a></p>
            </div>
        </div>
    </div>

    <?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "hostel_database";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Check if not locked out
        if ($_SESSION['user_login_attempts'] >= 3 && (time() - $_SESSION['user_last_attempt_time']) < 120) {
            echo '<script>document.getElementById("error-message").innerText = "Too many failed attempts. Please try again after 2 minutes.";</script>';
            exit;
        }

        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT user_id, password, status, email_verify FROM user_tbl WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $hashed_password, $status, $email_verify);
            $stmt->fetch();

            if ($status == 0) {
                echo '<script>document.getElementById("error-message").innerText = "Account is blocked!";</script>';
            } elseif (password_verify($password, $hashed_password)) {
                // Reset login attempts on successful login
                $_SESSION['user_login_attempts'] = 0;
                $_SESSION['email'] = $email;
                $_SESSION['user_id'] = $user_id;

                $t = time();
                $t_plus_8_hours = $t + (7 * 3600);
                $current_time = date("Y-m-d g:i A", $t_plus_8_hours);

                $update_query = "UPDATE user_tbl SET login='$current_time' WHERE user_id='$user_id'";
                if (!mysqli_query($conn, $update_query)) {
                    echo "Error updating record: " . mysqli_error($conn);
                }

                // Second query
                $stmt = $conn->prepare("SELECT permission, email_verify FROM user_tbl WHERE user_id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $stmt->bind_result($permission, $email_verify);
                $stmt->fetch();

                if ($permission === 'User') {
                    if ($email_verify == null) {
                        echo '<script>document.getElementById("error-message").innerText = "Please verify your email before logging in!";</script>';
                    } else {
                        $_SESSION['permission'] = 'User';
                        echo '<script>window.location.href = "../website/homepage.php";</script>';
                    }
                } else {
                    echo '<script>
                        Swal.fire({
                            title: "Access Denied",
                            text: "Not for SUPER ADMIN, ADMIN or House Keeping! Directing to your right login page",
                            icon: "warning",
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        }).then(() => {
                            window.location.href = "index.php";
                        });
                    </script>';
                }
            } else {
                // Increment failed attempts
                $_SESSION['user_login_attempts']++;
                $_SESSION['user_last_attempt_time'] = time();

                $attempts_left = 3 - $_SESSION['user_login_attempts'];
                $message = $attempts_left > 0 ?
                    "Invalid Email Or Password! {$attempts_left} attempts remaining." :
                    "Too many failed attempts. Please try again after 2 minutes.";

                echo '<script>document.getElementById("error-message").innerText = "' . $message . '";</script>';
            }
        } else {
            // Increment failed attempts for non-existent users too
            $_SESSION['user_login_attempts']++;
            $_SESSION['user_last_attempt_time'] = time();

            $attempts_left = 3 - $_SESSION['user_login_attempts'];
            $message = $attempts_left > 0 ?
                "User not found! {$attempts_left} attempts remaining." :
                "Too many failed attempts. Please try again after 2 minutes.";

            echo '<script>document.getElementById("error-message").innerText = "' . $message . '";</script>';
        }

        $stmt->close();
    }

    $conn->close();
    ?>
</body>

</html>