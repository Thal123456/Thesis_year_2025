<?php
session_start();
include('../session/sessioncheck.php');
include '../php/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST['message'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];

    if (isset($_FILES['fileInput']) && $_FILES['fileInput']['error'] == 0) {
        $filePath = '../uploads/' . basename($_FILES['fileInput']['name']);
        move_uploaded_file($_FILES['fileInput']['tmp_name'], $filePath);
        $message .= "\n[File: $filePath]"; // Store the file path in the message
    }

    $sql = "INSERT INTO compose_messages (Email, Subject, message_content) VALUES ('$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo '<script>alert("Successfully Added")</script>';
        echo '<script>window.location.href = "admin_guest_confirmation.php";</script>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_picture);
$stmt->fetch();
$stmt->close();
?>

<?php include 'admin-includes/admin_head.php'; ?>
<title> Guest Confirmation | Hostel Management </title>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>
        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Guest Confirmation Management</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                Here is the guest confirmation management
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="admin_confirmed_request.php" style="color: #0175FE">Verification</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Guest Confirmation</span>
                </div>
            </div>

            <div class="four-box-container">
                <div class="guest-details">
                    <h2>Email Address</h2>
                    <form method="post" action="send.php" enctype="multipart/form-data">
                        <?php
                        $emailQuery = "SELECT email FROM user_tbl WHERE permission = 'User' AND email_verify IS NOT NULL";
                        $emailResult = $conn->query($emailQuery);

                        $emails = [];
                        if ($emailResult->num_rows > 0) {
                            while ($row = $emailResult->fetch_assoc()) {
                                $emails[] = $row['email'];
                            }
                        }
                        ?>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>Email:<span style="color:red"> *</span></label>
                                <input type="text" id="emailSearch" class="form-control" name="email" required
                                    placeholder="Search Email">
                            </div>
                        </div>

                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>Subject:<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="subject">
                            </div>
                        </div>

                        <div class="guest-info-row">
                            <div class="form-group">
                                <div class="textarea-wrapper">
                                    <textarea id="messageContent" rows="10" cols="50" name="message"
                                        placeholder="Type your message here..." required></textarea>
                                    <button data-tooltip='Delete File' type="button" class="delete-icon"
                                        onclick="deleteMessage()">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    <div class="icon-container">
                                        <button data-tooltip='Insert File' type="button" class="icon-button"
                                            onclick="insertFile()">
                                            <i class="fas fa-paperclip"></i>
                                        </button>
                                        <button data-tooltip='Insert Photo' type="button" class="icon-button"
                                            onclick="insertPhoto()">
                                            <i class="fas fa-image"></i>
                                        </button>
                                        <button data-tooltip='Insert Link' type="button" class="icon-button"
                                            onclick="insertLink()">
                                            <i class="fas fa-link"></i>
                                        </button>
                                    </div>
                                </div>
                                <input type="file" name="attachment" id="fileInput" style="display: none;"
                                    accept=".pdf,.doc,.docx">
                                <input type="file" name="photoInput" id="photoInput" style="display: none;"
                                    accept="image/*">
                                <div class="button-container">
                                    <button type="submit" name="send" class="send-button">Send Message</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
    </div>
    </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

    <script>
        $(function () {
            var emails = <?php echo json_encode($emails); ?>;
            $("#emailSearch").autocomplete({
                source: emails
            });
        });

        function insertFile() {
            document.getElementById('fileInput').click();
        }

        function insertPhoto() {
            document.getElementById('photoInput').click();
        }

        function insertLink() {
            const url = prompt("Enter the URL:");
            if (url) {
                const linkText = prompt("Enter the link text:");
                const link = `<a href="${url}">${linkText || url}</a>`;
                insertToTextarea(link);
            }
        }

        function insertToTextarea(text) {
            const textarea = document.getElementById('messageContent');
            const cursorPos = textarea.selectionStart;
            const textBefore = textarea.value.substring(0, cursorPos);
            const textAfter = textarea.value.substring(cursorPos);
            textarea.value = textBefore + text + textAfter;
        }

        document.getElementById('fileInput').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                insertToTextarea(`[File: ${file.name}]`);
            }
        });

        document.getElementById('photoInput').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                insertToTextarea(`[Photo: ${file.name}]`);
            }
        });

        function deleteMessage() {
            if (confirm("Are you sure you want to delete this message?")) {
                document.getElementById('messageContent').value = '';
                showNotification('Message deleted');
            }
        }

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.textContent = message;
            notification.style.position = 'fixed';
            notification.style.bottom = '20px';
            notification.style.right = '20px';
            notification.style.padding = '10px';
            notification.style.backgroundColor = '#333';
            notification.style.color = '#fff';
            document.body.appendChild(notification);
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        function insertImage() {
            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.accept = 'image/*';
            fileInput.onchange = (event) => {
                const file = event.target.files[0];
                const reader = new FileReader();
                reader.onloadend = function () {
                    const base64String = reader.result;
                    // You can handle the base64String here if needed
                    // For example, you could display it in an <img> tag elsewhere
                }
                if (file) {
                    reader.readAsDataURL(file);
                }
            };
            fileInput.click();
        }

        function handleFileUpload(event) {
            const file = event.target.files[0];
            if (file) {
                // You can handle the file information here if needed
                // For example, you could log the filename or display it elsewhere
                console.log(`Attached file: ${file.name}`); // Log the filename
            }
        }

        document.getElementById('fileInput').addEventListener('change', handleFileUpload);
        document.getElementById('photoInput').addEventListener('change', insertImage);
    </script>
</body>
<style>
    .icon-button {
        position: relative;
        text-decoration: none;
    }

    .icon-button:before {
        content: attr(data-tooltip);
        position: absolute;
        top: -150%;
        left: 50%;
        transform: translateX(-50%);
        padding: 5px 10px;
        background-color: #333;
        color: white;
        font-size: 12px;
        white-space: nowrap;
        border-radius: 4px;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.2s ease, visibility 0.2s ease;
        z-index: 1000;
    }

    .icon-button:after {
        content: '';
        position: absolute;
        top: -150%;
        left: 50%;
        transform: translateX(-50%);
        border: 5px solid transparent;
        border-top-color: #333;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }

    .icon-button:hover:before,
    .icon-button:hover:after {
        visibility: visible;
        opacity: 1;
    }

    /* For disabled links */
    .icon-button[style*="pointer-events: none"]:before,
    .icon-button[style*="pointer-events: none"]:after {
        display: none;
    }

    main {
        position: relative;
        left: 265px;
        width: 82%;
        transition: all 0.3s ease;
        padding: 30px 30px 0 30px;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        float: right;
        margin-left: 25.2%;
    }

    .horizontal-box {
        border-radius: 5px;
    }

    .four-box-container {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin: 5px 0 20px 0;
    }

    .box-info-container {
        margin: 14px 0 0 0;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .box-container-title {
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }

    .guest-details {
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 20px 20px 0 20px;
        margin-bottom: 20px;
        width: 100%;
    }

    .guest-details h2 {
        margin-top: 0;
        margin-bottom: 15px;
        color: #333;
    }

    .guest-info-form {
        width: 100%;
    }

    .guest-info-row {
        display: flex;
        gap: 10px;
    }

    .guest-info-row input {
        flex: 1;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }

    .guest-info-row input:focus {
        outline: none;
        border-color: #4caf50;
        box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
    }

    .button-container {
        display: flex;
        justify-content: end;
        align-items: center;
        margin-top: 20px;
    }

    .button-container button {
        border-radius: 50px;
        padding: 13px 30px;
        background-color: #01968F;
        border: none;
        cursor: pointer;
        color: white;
    }

    /* Custom styles for jQuery UI Autocomplete */
    .ui-autocomplete {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        width: 20%;
        font-size: 15px;
    }

    .ui-menu-item {
        padding: 8px 12px;
        cursor: pointer;
    }

    .ui-menu-item:hover {
        background-color: #f0f0f0;
    }

    @media (max-width: 768px) {
        .guest-info-row {
            flex-direction: column;
        }
    }
</style>

</html>