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
<title> General Settings - Section 6 | Hostel Management </title>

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
                    <span style="cursor: default; color: #5C5C5C">Section 6</span>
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
                    <div class="tab active" id="facilityInfoTab">
                        Section 6
                    </div>
                </a>
                <a href="section_7.php">
                    <div class="tab" id="facilityInfoTab">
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
                <?php
                // gallery-display.php
                include 'php/connection.php';

                // Fetch existing images
                function getGalleryImages()
                {
                    global $conn;
                    $images = [];
                    $sql = "SELECT id, hostel_image FROM gallery ORDER BY id DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $images[] = $row;
                        }
                    }
                    return $images;
                }

                // Handle image deletion
                if (isset($_POST['delete_image'])) {
                    $imageId = $_POST['image_id'];
                    $imageName = $_POST['image_name'];

                    // Delete from database
                    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
                    $stmt->bind_param("i", $imageId);

                    if ($stmt->execute()) {
                        // Delete file from server
                        $filePath = "uploads/gallery/" . $imageName;
                        if (file_exists($filePath)) {
                            unlink($filePath);
                        }
                        echo json_encode(['status' => 'success']);
                    } else {
                        echo json_encode(['status' => 'error', 'message' => 'Failed to delete image']);
                    }
                    exit;
                }
                ?>
                <div class="main-content">
                    <div class="settings-form-container">
                        <form class="settings-form" enctype="multipart/form-data" method="POST" id="uploadForm">
                            <div class="form-group">
                                <input type="file" id="files" name="photo-gallery[]" multiple accept="image/*" hidden>
                                <div class="img-area" data-img="">
                                    <i class='bx bxs-cloud-upload icon'></i>
                                    <h3>Upload Images</h3>
                                    <p>Image size must be less than <span>2MB</span></p>
                                </div>
                                <div id="imagePreviewContainer" class="image-preview-container">
                                    <?php
                                    $images = getGalleryImages();
                                    foreach ($images as $image) {
                                        echo '<div class="photo-preview-item" data-id="' . $image['id'] . '">
                        <img src="uploads/gallery/' . $image['hostel_image'] . '" alt="Gallery Image">
                        <button type="button" class="remove-photo" data-id="' . $image['id'] . '" 
                                data-image="' . $image['hostel_image'] . '">×</button>
                    </div>';
                                    }
                                    ?>
                                </div>
                                <button type="button" class="select-image" id="selectImagesBtn">Select Images</button>
                            </div>
                            <div class="button-container">
                                <button type="submit" id="submitBtn">Update</button>
                            </div>
                        </form>
                        <?php
                        include 'php/connection.php';

                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            $uploadPath = "uploads/gallery/";
                            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                            $uploadedFiles = [];

                            // Create directory if it doesn't exist
                            if (!file_exists($uploadPath)) {
                                mkdir($uploadPath, 0777, true);
                            }

                            if (!empty(array_filter($_FILES['photo-gallery']['name']))) {
                                foreach ($_FILES['photo-gallery']['name'] as $key => $val) {
                                    $fileName = basename($_FILES['photo-gallery']['name'][$key]);
                                    $tmpName = $_FILES['photo-gallery']['tmp_name'][$key];
                                    $fileSize = $_FILES['photo-gallery']['size'][$key];
                                    $fileType = mime_content_type($tmpName);

                                    // Validate file type
                                    if (!in_array($fileType, $allowedTypes)) {
                                        echo '<script>
                    Swal.fire({
                        title: "Error",
                        text: "Invalid file type. Only JPG, PNG, and GIF are allowed.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                </script>';
                                        continue;
                                    }

                                    // Validate file size (2MB limit)
                                    if ($fileSize > 2 * 1024 * 1024) {
                                        echo '<script>
                    Swal.fire({
                        title: "Error",
                        text: "File size must be less than 2MB",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                </script>';
                                        continue;
                                    }

                                    // Generate unique filename
                                    $uniqueName = uniqid() . '_' . $fileName;
                                    $targetPath = $uploadPath . $uniqueName;

                                    // Move file to target directory
                                    if (move_uploaded_file($tmpName, $targetPath)) {
                                        $uploadedFiles[] = $uniqueName;

                                        // Insert file path into the database
                                        $stmt = $conn->prepare("INSERT INTO gallery (hostel_image) VALUES (?)");
                                        $stmt->bind_param("s", $uniqueName);
                                        if (!$stmt->execute()) {
                                            echo '<script>
                        Swal.fire({
                            title: "Error",
                            text: "Database Error: ' . $stmt->error . '",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    </script>';
                                        }
                                        $stmt->close();
                                    } else {
                                        echo '<script>
                    Swal.fire({
                        title: "Error",
                        text: "Failed to upload file: ' . $fileName . '",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                </script>';
                                    }
                                }

                                // Check if any files were uploaded successfully
                                if (!empty($uploadedFiles)) {
                                    echo '<script>
                                        document.addEventListener("DOMContentLoaded", function() {
                                            Swal.fire({
                                                title: "Success", 
                                                text: "Images uploaded successfully",
                                                icon: "success",
                                                confirmButtonText: "OK",
                                                allowOutsideClick: false
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    window.location.href = window.location.pathname;
                                                }
                                            });
                                        });
                                    </script>';
                                } else {
                                    echo '<script>
                                        document.addEventListener("DOMContentLoaded", function() {
                                            Swal.fire({
                                                title: "Error",
                                                text: "No valid images were uploaded",
                                                icon: "error",
                                                confirmButtonText: "OK",
                                                allowOutsideClick: false
                                            });
                                        });
                                    </script>';
                                }
                            } else {
                                echo '<script>
            Swal.fire({
                title: "Error",
                text: "Please select files to upload.",
                icon: "error",
                confirmButtonText: "OK"
            });
        </script>';
                            }
                        }
                        ?>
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('file');
            const selectImageBtn = document.getElementById('selectImageBtn');
            const imgArea = document.querySelector('.img-area');

            selectImageBtn.addEventListener('click', function () {
                fileInput.click();
            });

            fileInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function () {
                        const allImg = imgArea.querySelectorAll('img');
                        allImg.forEach(item => item.remove());
                        const imgUrl = reader.result;
                        const img = document.createElement('img');
                        img.src = imgUrl;
                        imgArea.appendChild(img);
                        imgArea.classList.add('active');
                        imgArea.dataset.img = file.name;
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>



    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('files');
            const selectImagesBtn = document.getElementById('selectImagesBtn');
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');

            // Handle select images button click
            selectImagesBtn.addEventListener('click', () => fileInput.click());

            // Handle file selection
            fileInput.addEventListener('change', function (e) {
                const files = Array.from(e.target.files);

                files.forEach(file => {
                    if (file.type.startsWith('image/')) {
                        if (file.size > 2 * 1024 * 1024) {
                            Swal.fire({
                                icon: 'error',
                                title: 'File too large',
                                text: 'Image size must be less than 2MB'
                            });
                            return;
                        }

                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const previewItem = document.createElement('div');
                            previewItem.className = 'photo-preview-item';
                            previewItem.innerHTML = `
                        <img src="${e.target.result}" alt="Preview">
                        <button type="button" class="remove-photo"><span style = "font-size: 20px;">x</span></button>
                    `;

                            previewItem.querySelector('.remove-photo').addEventListener('click', function () {
                                previewItem.remove();
                            });

                            imagePreviewContainer.appendChild(previewItem);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            });

            // Handle existing image deletion
            document.querySelectorAll('.remove-photo[data-id]').forEach(button => {
                button.addEventListener('click', function () {
                    const imageId = this.dataset.id;
                    const imageName = this.dataset.image;
                    const previewItem = this.closest('.photo-preview-item');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This image will be permanently deleted!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch('gallery-display.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                },
                                body: `delete_image=1&image_id=${imageId}&image_name=${imageName}`
                            })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.status === 'success') {
                                        previewItem.remove();
                                        Swal.fire(
                                            'Deleted!',
                                            'The image has been deleted.',
                                            'success'
                                        );
                                    } else {
                                        throw new Error(data.message);
                                    }
                                })
                                .catch(error => {
                                    Swal.fire(
                                        'Error!',
                                        'Failed to delete the image.',
                                        'error'
                                    );
                                });
                        }
                    });
                });
            });
        });
    </script>
</body>
<style>
    .photo-preview-item {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 10px;
        display: inline-block;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .photo-preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .remove-photo {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(255, 0, 0, 0.8);
        color: white;
        border: none;
        border-radius: 50%;
        width: 25px;
        height: 60px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .remove-photo:hover {
        background: red;
    }

    .image-preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
        padding: 10px;
        min-height: 100px;
        border: 2px dashed #ccc;
        border-radius: 8px;
    }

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

    .img-area {
        position: relative;
        width: 100%;
        height: 240px;
        background: #fff;
        border-radius: 15px;
        border: 2px dashed #c2cdda;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    .img-area .icon {
        font-size: 100px;
        color: #c2cdda;
    }

    .img-area h3 {
        font-size: 20px;
        font-weight: 500;
        color: #5c5c5c;
    }

    .img-area p {
        color: #999;
    }

    .img-area p span {
        font-weight: 600;
    }

    .img-area.active {
        border: 2px solid #0175FE;
    }

    .select-image {
        display: block;
        width: 100%;
        padding: 16px 0;
        border-radius: 5px;
        background-color: #01968f;
        color: #fff;
        font-weight: 500;
        font-size: 16px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .select-image:hover {
        background: #0162d3;
    }

    .image-preview-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .image-preview-item {
        position: relative;
        width: 100%;
        padding-bottom: 100%;
        overflow: hidden;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    .image-preview-item img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .remove-image {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(255, 0, 0, 0.7);
        color: white;
        border: none;
        border-radius: 50%;
        width: 25px;
        height: 60px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        z-index: 1;
    }

    .remove-image:hover {
        background: rgba(255, 0, 0, 0.9);
    }

    @media (max-width: 768px) {
        .guest-info-row {
            flex-direction: column;
        }
    }
</style>