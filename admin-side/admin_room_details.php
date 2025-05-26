<?php
session_start();
include('../session/sessioncheck.php');
include 'php/connection.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_picture);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<?php include 'admin-includes/admin_head.php'; ?>
<title> Add New Room | Hostel Management </title>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Add New Room Type</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                Here is the creating a new room type
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="#" style="color: #0175FE">Room</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Room Details</span>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Add New Room Type</span>
                </div>
            </div>

            <div class="four-box-container">
                <div class="guest-details">
                    <form method="post" enctype="multipart/form-data">
                        <div class="guest-info-row">
                            <div class="form-group">
                                <input class="form-control" type="hidden">
                            </div>

                            <div class="form-group">
                                <input type="file" id="files" name="photos[]" multiple accept="image/*" hidden>
                                <div class="img-area" data-img="">
                                    <i class='bx bxs-cloud-upload icon'></i>
                                    <h3>Upload Images</h3>
                                    <p>Image size must be less than <span>2MB</span></p>
                                </div>
                                <div id="imagePreviewContainer" class="image-preview-container"></div>
                                <button type="button" class="select-image" id="selectImagesBtn">Select Images</button>
                            </div>

                            <div class="form-group">
                                <input class="form-control" type="hidden">
                            </div>
                        </div>
                        <div class="title" style="margin-bottom: 30px;">
                            <h2>Room Information</h2>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>Room Number<span class="login-danger" style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="roomnumber"
                                    placeholder="Enter room number" required>
                            </div>
                            <div class="form-group">
                                <label>Room type<span class="login-danger" style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="roomtype" placeholder="Enter room type"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Room Capacity<span class="login-danger" style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="roomcapacity"
                                    placeholder="Enter room capacity" required>
                            </div>
                            <div class="form-group">
                                <label>Bed type<span class="login-danger" style="color: red;">*</span></label>
                                <select class="form-control" name="bedtype" required>
                                    <option value="">Select Bed Type</option>
                                    <option value="King Bed">King Bed</option>
                                    <option value="Queen Bed">Queen Bed</option>
                                    <option value="Single Bed">Single Bed</option>
                                </select>
                            </div>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>Room Size<span class="login-danger" style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="roomsize" placeholder="Enter room size"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Number of Bed<span class="login-danger" style="color: red;">*</span></label>
                                <input class="form-control" type="number" name="numbed"
                                    placeholder="Enter number of bed" required>
                            </div>

                            <div class="form-group">
                                <label>Room price<span class="login-danger" style="color: red;">*</span></label>
                                <input class="form-control" type="number" name="roomprice"
                                    placeholder="Enter room price" required>
                            </div>
                            <div class="form-group">
                                <input class="form-control" type="hidden" required>
                            </div>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>Amenities<span class="login-danger" style="color: red;">*</span></label>
                                <input class="form-control" type="text" name="amenities" placeholder="Enter amenities"
                                    required>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="submit">Submit</button>
                        </div>
                    </form>
                    <?php
                    include 'php/connection.php';

                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        // Get room details from POST
                        $roomnumber = $_POST["roomnumber"];
                        $roomtype = $_POST["roomtype"];
                        $roomcapacity = $_POST["roomcapacity"];
                        $roomprice = $_POST["roomprice"];
                        $bedtype = $_POST["bedtype"];
                        $roomsize = $_POST['roomsize'];
                        $numbed = $_POST['numbed'];
                        $amenities = $_POST['amenities'];

                        // Check if room number already exists
                        $roomnumber_sql = "SELECT * FROM add_room_management WHERE roomnumber = ?";
                        $check_stmt = $conn->prepare($roomnumber_sql);
                        $check_stmt->bind_param("s", $roomnumber);
                        $check_stmt->execute();
                        $roomnumber_result = $check_stmt->get_result();
                        $check_stmt->close();

                        if ($roomnumber_result->num_rows > 0) {
                            echo '<script>
            Swal.fire({
                title: "Error",
                text: "The Room number already exists",
                icon: "error",
                confirmButtonText: "OK"
            }).then(() => {
                window.location.href = "admin_room_details.php";
            });
        </script>';
                        } else {
                            $uploadedFiles = [];
                            $uploadPath = "../addrooms/";

                            // Create directory if it doesn't exist
                            if (!file_exists($uploadPath)) {
                                mkdir($uploadPath, 0777, true);
                            }

                            // Handle multiple file uploads
                            if (isset($_FILES['photos'])) {
                                $files = $_FILES['photos'];
                                $fileCount = count($files['name']);

                                for ($i = 0; $i < $fileCount; $i++) {
                                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                                        $fileName = $files['name'][$i];
                                        $tmpName = $files['tmp_name'][$i];
                                        $fileSize = $files['size'][$i];
                                        $fileType = $files['type'][$i];

                                        // Validate file type
                                        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                                        if (!in_array($fileType, $allowedTypes)) {
                                            echo '<script>
                            Swal.fire({
                                title: "Error",
                                text: "Invalid file type. Only JPG, PNG and GIF are allowed.",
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
                                }

                                // Only proceed if at least one file was uploaded successfully
                                if (!empty($uploadedFiles)) {
                                    $photoNames = implode(',', $uploadedFiles);

                                    // Insert room with multiple photos
                                    $stmt = $conn->prepare("INSERT INTO add_room_management (roomnumber, roomtype, roomcapacity, roomprice, bedtype, photos, roomsize, numbed, amenities) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                                    $stmt->bind_param("ssddsssis", $roomnumber, $roomtype, $roomcapacity, $roomprice, $bedtype, $photoNames, $roomsize, $numbed, $amenities);

                                    if ($stmt->execute()) {
                                        echo "
                        <script>
                            Swal.fire({
                                title: 'Success',
                                text: 'Room Added Successfully',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                window.location.href = 'admin_room_details.php';
                            });
                        </script>";
                                    } else {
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
                        text: "No valid images were uploaded",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                </script>';
                                }
                            }
                        }
                        $conn->close();
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>
    <script src="assets/js/img.js"></script>

    <script>
        function calculateDays() {
            const checkin = new Date(document.getElementById('checkin').value);
            const checkout = new Date(document.getElementById('checkout').value);
            const daysDisplay = document.getElementById('daysDisplay');

            if (checkin && checkout && checkout > checkin) {
                const diffTime = Math.abs(checkout - checkin);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                daysDisplay.textContent = `You're booking for ${diffDays} day${diffDays > 1 ? 's' : ''}.`;
            } else {
                daysDisplay.textContent = '';
            }
        }
    </script>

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
            const imgArea = document.querySelector('.img-area');
            const previewContainer = document.getElementById('imagePreviewContainer');
            let filesArray = new DataTransfer();

            selectImagesBtn.addEventListener('click', function () {
                fileInput.click();
            });

            // Handle drag and drop
            imgArea.addEventListener('dragover', function (e) {
                e.preventDefault();
                this.classList.add('active');
            });

            imgArea.addEventListener('dragleave', function (e) {
                e.preventDefault();
                this.classList.remove('active');
            });

            imgArea.addEventListener('drop', function (e) {
                e.preventDefault();
                this.classList.remove('active');
                const files = e.dataTransfer.files;
                handleFiles(files);
            });

            fileInput.addEventListener('change', function () {
                handleFiles(this.files);
            });

            function handleFiles(files) {
                Array.from(files).forEach(file => {
                    if (!file.type.startsWith('image/')) {
                        alert('Please upload only image files.');
                        return;
                    }

                    if (file.size > 2 * 1024 * 1024) {
                        alert('File size should be less than 2MB.');
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function (e) {
                        createPreviewElement(e.target.result, file);
                    }
                    reader.readAsDataURL(file);

                    // Add to filesArray for form submission
                    filesArray.items.add(file);
                });

                // Update the file input with new files
                fileInput.files = filesArray.files;
            }

            function createPreviewElement(imgUrl, file) {
                const previewItem = document.createElement('div');
                previewItem.className = 'image-preview-item';

                previewItem.innerHTML = `
            <img src="${imgUrl}" alt="Preview">
            <button type="button" class="remove-image">&times;</button>
        `;

                const removeBtn = previewItem.querySelector('.remove-image');
                removeBtn.addEventListener('click', function () {
                    // Remove from filesArray
                    const newFilesArray = new DataTransfer();
                    Array.from(filesArray.files)
                        .filter(f => f !== file)
                        .forEach(f => newFilesArray.items.add(f));

                    filesArray = newFilesArray;
                    fileInput.files = filesArray.files;

                    // Remove preview
                    previewItem.remove();
                });

                previewContainer.appendChild(previewItem);
            }
        });
    </script>

</body>
<style>
    main {
        position: relative;
        left: 265px;
        width: 82%;
        transition: all 0.3s ease;
        padding: 30px 30px;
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
        padding: 20px;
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
        gap: 30px;
        margin-bottom: 20px;
    }

    .guest-info-row input {
        flex: 1;
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .guest-info-row input:focus {
        outline: none;
        border-color: #4caf50;
        box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
    }


    .card-footer {
        display: flex;
        justify-content: end;
        align-items: center;
    }

    .card-footer button {
        border-radius: 50px;
        padding: 13px 30px;
        background-color: #01968F;
        border: none;
        cursor: pointer;
        color: white;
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
        height: 25px;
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

</html>