<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include 'php/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $sql = "SELECT * FROM user_tbl WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $fullname = $user['fullname']; // Retrieve fullname

        require './PHPMailer/src/Exception.php';
        require './PHPMailer/src/PHPMailer.php';
        require './PHPMailer/src/SMTP.php';
        require 'assets/vendor/autoload.php';

        if (isset($_POST["submit"])) {
            $mail = new PHPMailer(true);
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
                $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
                $verification_code = substr(str_shuffle(str_repeat($characters, 6)), 0, 6);
                $mail->Subject = 'Email verification';
                $mail->Body = '<p>Your verification code to reset the password is: <b style="font-size:30px;">' . $verification_code . '</b></p>';

                $mail->send();

                $sql = "UPDATE user_tbl SET reset_token_hash = '$verification_code' WHERE email = '$email'";
                $conn->query($sql);

                header("Location: reset_verification.php?email=" . urlencode($email));
            } catch (Exception $e) {
                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        }
    } else {
        echo "Email does not exist.";
    }

    $stmt->close();
    $conn->close();
}

?>

<?php include 'includes/head.php'; ?>
<div class="header">
    <div class="logo-container">
        <img src="assets/img/navlogo.png" alt="Hostel-Logo" style="width: 156px; height: 48.66px;">
    </div>
    <div class="use-container">
        <a class="btn-link" href="assets/user_login.php">Login</a>
        <a class="btn-link-sign" href="assets/user_registration.php">Signup</a>
    </div>
</div>
<div class="centered-div">
    <form method="post">
        <div class="white-container">
            <div class="white-header">
                <h1>Forgot password</h1>
            </div>
            <div class="white-description">
                <div class="description-con">
                    <span>Please enter your email to identify your account</span>
                </div>
                <div class="email-container">
                    <input type="email" name="email" placeholder="Enter your email">
                </div>
            </div>
            <div class="white-btn">
                <button><a href="assets/user_login.php">Cancel</a></button>
                <input type="submit" id="submit" name="submit" value="Submit">
            </div>
        </div>
    </form>
</div>


<div class="footer">
    <div class="footer-container">
        <div class="footer-row">
            <div class="footer-col">
                <img src="assets/img/navlogo.png" alt="">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. In veritatis alias libero. Tenetur
                    laudantium iure soluta quibusdam dolorum magnam optio magni. Odio beatae deserunt ipsam sapiente
                    possimus error. Reiciendis, accusantium.</p>
            </div>
            <div class="footer-col">
                <h4>Get Help</h4>
                <ul>
                    <li><a href="">FAQs</a></li>
                    <li><a href="">About us</a></li>
                    <li><a href="">Privacy Policy</a></li>

                </ul>
            </div>
            <div class="footer-col">
                <h4>Menu</h4>
                <ul>
                    <li><a href="">Service</a></li>
                    <li><a href="">Room</a></li>
                    <li><a href="">Facility</a></li>
                    <li><a href="">Gallery</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li>
                        <a href="" class="cont">
                            <i class="fa-solid fa-location-dot"></i>Hostel Address
                        </a>
                        <p>Tejeros Convention, General Trias, Cavite
                        </p>
                    </li>
                    <li><a href="" class="cont">
                            <i class="fa-solid fa-envelope"></i>Email Address
                        </a>
                        <p>yourmail@gmail.com
                        </p>
                    </li>
                    <li><a href="" class="cont">
                            <i class="fa-solid fa-phone"></i>Contact
                        </a>
                        <p>+53 345 7953 32453
                        </p>
                    </li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Follow us</h4>
                <div class="footer-links">
                    <a href="https://www.facebook.com/CvsuCcatCampusHostel" target="_blank"><i
                            class="fa-brands fa-facebook"></i></a>
                    <a href=""><i class="fa-brands fa-instagram"></i></a>
                    <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="copyright-footer">
    <span>2024 All Rights Reserved</span>
</section>

<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap");
    @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css");

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 25px;
        width: 100%;
        transition: 0.5s ease;
        background-color: #1c2531;
        box-shadow: 0px -15px 4px -1px rgba(0, 0, 0, 0.13);
        -webkit-box-shadow: 1px -4px 8px 0px rgb(0 0 0 / 27%);
        -moz-box-shadow: 0px -15px 4px -1px rgba(0, 0, 0, 0.13);
    }

    .footer {
        padding: 40px 50px 10px 50px;
        transition: 0.5s ease;
        background-color: #1c2531;
        box-shadow: 0px -15px 4px -1px rgba(0, 0, 0, 0.13);
        -webkit-box-shadow: 1px -4px 8px 0px rgb(0 0 0 / 27%);
        -moz-box-shadow: 0px -15px 4px -1px rgba(0, 0, 0, 0.13);
    }

    .footer-container {
        max-width: 1500px;
        margin: auto;
    }

    .footer-row {
        display: flex;
        flex-wrap: wrap;
    }

    .footer-col {
        width: 20%;
        padding: 0 15px;
    }

    .footer-col img {
        width: 150px;
    }

    .footer-col p {
        color: #bbbbbb;
        font-size: 0.6rem;
    }

    .footer-col h4 {
        font-size: 18px;
        color: white;
        text-transform: capitalize;
        margin-bottom: 30px;
        position: relative;
    }

    .footer-col h4::before {
        content: "";
        position: absolute;
        left: 0;
        bottom: -10px;
        background-color: #f0b402;
        height: 2px;
        width: 50px;
    }

    ul {
        list-style: none;
    }

    .footer-col ul li .cont {
        color: #f0b402;
    }

    .footer-col ul li a:hover {
        color: white;
        padding-left: 8px;
    }

    .footer-col ul li p {
        margin-top: 5px;
        margin-left: 20px;
    }

    .footer-col ul li a {
        font-size: 12px;
        text-transform: capitalize;
        text-decoration: none;
        font-weight: 300;
        color: #bbbbbb;
        display: block;
        transition: all 0.3s ease;
    }

    .footer-col ul li:not(:last-child) {
        margin-bottom: 10px;
    }

    .centered-div {
        background-color: #e9ebee;
        padding: 10% 0;
    }

    .white-container {
        border: none;
        border-radius: 8px;
        box-shadow: 0px 1px 2px rgba(0, 0, 0, .1), 0px 2px 4px rgba(0, 0, 0, .1);
        margin: auto;
        width: 500px;
    }

    .white-header h1 {
        border-bottom: 1px solid rgba(0, 0, 0, .1);
        padding-bottom: 0;
        font-family: Helvetica, Arial, sans-serif;
        font-size: 20px;
        line-height: 24px;
        margin-top: -15px;
        padding: 18px 16px 18px 28px;
        background-color: white;
    }

    .white-description {
        padding: 20px 5px 20px 30px;
        background-color: white;
        font-family: Helvetica, Arial, sans-serif;
    }

    .white-description span {
        font-size: 14px;
        line-height: 20px;

    }

    .white-btn {
        border-top: 1px solid rgba(0, 0, 0, .1);
        padding: 16px 28px 16px 28px;
        background-color: white;
        font-family: Helvetica, Arial, sans-serif;
        display: flex;
        justify-content: end;
        align-items: center;
    }

    .white-btn a {
        text-decoration: none;
        color: white;
    }

    .white-btn button {
        border: none;
        background-color: #f0b402;
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        font-weight: bold;
        transition: 0.3s;
        cursor: pointer;
        margin-right: 15px;
    }

    .white-btn button:hover {
        background-color: #1c2531;
    }

    .description-con {
        margin-bottom: 16px;
    }

    .email-container input {
        border-radius: 6px;
        font-family: Helvetica, Arial, sans-serif;
        font-size: 14px;
        height: auto;
        margin-bottom: 0px;
        padding: 14px 0px 14px 16px;
        width: 444px;
        border: 1px solid #ccd0d5;
    }

    .copyright-footer {
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #1c2531;
        color: #bbbbbb;
        font-size: 12px;
        padding: 20px;
    }

    .footer-col ul li a i {
        margin-right: 10px;
    }

    .fa-solid,
    .fas {
        font-weight: 900;
    }

    .footer-col .footer-links a {
        display: inline-block;
        height: 40px;
        width: 40px;
        background-color: rgba(255, 255, 255, 0.2);
        margin: 0 10px 10px 0;
        text-align: center;
        line-height: 40px;
        border-radius: 50%;
        color: white;
        transition: all 0.5s ease;
    }

    .footer-col .footer-links a:hover {
        background-color: #f0b402;
        color: white;
    }

    .white-btn input {
        border: none;
        background-color: #f0b402;
        color: white;
        padding: 10px 20px;
        border-radius: 20px;
        font-weight: bold;
        transition: 0.3s;
        cursor: pointer;
    }

    .white-btn input:hover {
        background-color: #1c2531;
    }

    .use-container {
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .use-container .btn-link {
        position: relative;
        color: white;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
        margin-right: 30px;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .use-container .btn-link:before {
        content: "";
        position: absolute;
        background-color: #ffbf00;
        width: 0;
        height: 3px;
        bottom: -5px;
        left: 0;
        transition: 0.5s;
    }

    .use-container .btn-link:hover:before {
        width: 100%;
    }

    .use-container .btn-link-sign {
        position: relative;
        color: white;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .use-container .btn-link-sign:before {
        content: "";
        position: absolute;
        background-color: #ffbf00;
        width: 0;
        height: 3px;
        bottom: -5px;
        left: 0;
        transition: 0.5s;
    }

    .use-container .btn-link-sign:hover:before {
        width: 100%;
    }
</style>