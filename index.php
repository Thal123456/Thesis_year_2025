<?php
session_start();
//include '../loader.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="icon" href="assets/img/logo_tab.png" type="x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Hostel Management </title>
    <link rel="stylesheet" href="assets/css/index.css">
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
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .signup-redirect-3 a:hover {
            text-decoration: underline;
            text-decoration-thickness: 2px;
            text-decoration-skip-ink: none;
        }
    </style>
</head>

<body>
    <?php
    // Initialize attempt tracking
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['last_attempt_time'] = 0;
    }

    // Check if lockout period has passed
    $lockout_duration = 120; // 2 minutes in seconds
    $current_time = time();
    $time_remaining = 0;

    if ($_SESSION['login_attempts'] >= 3) {
        $time_elapsed = $current_time - $_SESSION['last_attempt_time'];
        if ($time_elapsed < $lockout_duration) {
            $time_remaining = $lockout_duration - $time_elapsed;
        } else {
            // Reset attempts after lockout period
            $_SESSION['login_attempts'] = 0;
        }
    }
    ?>
    <div class="container">
        <h1 class="form-title">Login Form</h1>
        <?php if ($time_remaining > 0): ?>
            <p style="color: red; text-align: center; margin-bottom: 15px;">Too many failed attempts. Please try again after
                <?php echo ceil($time_remaining); ?> seconds.</p>
        <?php endif; ?>
        <form id="form" class="form" method="POST">
            <div class="main-user-info">
                <div class="user-input-box">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter email" autocomplete="email">
                    <small>Error Message</small>
                </div>
                <div class="user-input-box">
                    <label for="password">Password</label>
                    <div class="password-container">
                        <input type="password" id="password" name="password" placeholder="Enter password"
                            autocomplete="new-password">
                        <i class="fas fa-eye password-toggle"></i>
                    </div>
                    <small>Error Message</small>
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
                <a href="#" class="forgot-password">Forgot Password?</a>
            </div>
            <div class="form-submit-btn">
                <input type="submit" value="Login" <?php echo $time_remaining > 0 ? 'disabled' : ''; ?>>
            </div>
        </form>
        <!--<div class="signup-container">
            <div class="signup-redirect">
                <p style="font-size: 16px;">Not a Admin? <a href="hk_login.php">Login as staff</a></p>
                <hr style="margin: 10px;">
                <p>Or back to <a href="user_login.php">Login as user</a></p>
            </div>
        </div>-->
        <div class="signup-container">
            <div class="signup-redirect">
                <p>Not a Admin? <a href="assets/user_login.php">Login as User</a></p>
            </div>
            <div class="line"></div>
            <div class="signup-redirect-3">
                <p><a href="website/homepage.php">Go to Website</a></p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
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
    if ($_SESSION['login_attempts'] >= 3 && (time() - $_SESSION['last_attempt_time']) < 120) {
        echo '<script>
            Swal.fire({
                title: "Account Locked",
                text: "Too many failed attempts. Please try again after 2 minutes.",
                icon: "error",
                confirmButtonText: "OK"
            });
        </script>';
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
            echo '<script>
                Swal.fire({
                    title: "Account Blocked",
                    text: "Your account is blocked!",
                    icon: "error",
                    confirmButtonText: "OK"
                });
            </script>';
        } elseif (password_verify($password, $hashed_password)) {
            // Reset login attempts on successful login
            $_SESSION['login_attempts'] = 0;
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

            if ($permission === 'admin') {
                $_SESSION['permission'] = 'admin';
                echo '<script>window.location.href = "admin-side/admin_dashboard.php";</script>';
            } elseif ($permission === 'Super Admin') {
                $_SESSION['permission'] = 'Super Admin';
                echo '<script>window.location.href = "dashboard.php";</script>';
            } elseif ($permission === 'House_Keeping') {
                $_SESSION['permission'] = 'House_Keeping';
                echo '<script>window.location.href = "housekeep-side/hroom_management.php";</script>';
            } elseif ($permission === 'User') {
                echo '<script>
                    Swal.fire({
                        title: "Access Denied",
                        text: "Not for USER! Directing to USER LOGIN",
                        icon: "warning",
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    }).then(() => {
                        window.location.href = "assets/user_login.php";
                    });
                </script>';
            }
        } else {
            // Increment failed attempts
            $_SESSION['login_attempts']++;
            $_SESSION['last_attempt_time'] = time();

            $attempts_left = 3 - $_SESSION['login_attempts'];
            $message = $attempts_left > 0 ?
                "Invalid credentials! {$attempts_left} attempts remaining." :
                "Too many failed attempts. Please try again after 2 minutes.";

            echo "<script>
                Swal.fire({
                    title: 'Invalid Credentials',
                    text: '$message',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            </script>";
        }
    } else {
        // Increment failed attempts for non-existent users too
        $_SESSION['login_attempts']++;
        $_SESSION['last_attempt_time'] = time();
        echo '<script>
            Swal.fire({
                title: "User Not Found",
                text: "User not found!",
                icon: "error",
                confirmButtonText: "OK"
            });
        </script>';
    }

    $stmt->close();
}

$conn->close();
?>

</html>