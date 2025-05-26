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
$conn->close();
?>

<?php include 'includes/head.php'; ?>
<title> Facility Complete Details | Hostel Management </title>

<body>
    <?php include 'includes/sidebar.php'; ?>
    <div id="main-content">
        <?php include 'includes/header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Facility Complete Details</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                This section provides a complete overview of all facility information
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="" href="facility_management.php" style="color: #0175FE">Facility</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Facility Details</span>
                </div>
            </div>
            <div class="horizontal-box">
                <div class="box-container-title">
                    <span style="font-size: 20px; font-weight: bold;">List of Facilities</span>
                </div>
                <div class="room-detail-title">
                    <span style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">You
                        can check
                        all facility details</span>
                    <a href="facility_detail.php"><button class="add-room-btn">Add Facility</button></a>
                </div>
                <div class="guest-details">
                    <?php
                    include 'php/connection.php'; // Include your database connection
                    
                    $sql = "SELECT add_facility_id, photos, facilityname, facilitytype, facilitycapacity, inside_price_short,
                                        inside_price_long,
                                        outside_price_short,
                                        outside_price_long, areasize, amenities FROM add_facility_management";
                    $result = $conn->query($sql);

                    echo "<div style='display: flex; flex-direction: column; gap: 20px;'>"; // Vertical layout
                    
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $facilityname = $row['facilityname'];
                            $facilitytype = $row['facilitytype'];
                            $facilitycapacity = $row['facilitycapacity'];
                            $areasize = $row['areasize'];
                            $facilityId = $row['add_facility_id'];
                            $inside_price_short = $row["inside_price_short"];
                            $inside_price_long = $row["inside_price_long"];
                            $outside_price_short = $row["outside_price_short"];
                            $outside_price_long = $row["outside_price_long"];
                            $amenities = $row['amenities'];

                            // Handle photos - check if it's JSON first
                            $photoArray = [];
                            if (!empty($row['photos'])) {
                                $photoData = json_decode($row['photos'], true);
                                if (json_last_error() === JSON_ERROR_NONE) {
                                    // If it's valid JSON
                                    $photoArray = $photoData;
                                } else {
                                    // If it's not JSON, treat it as comma-separated string
                                    $photoArray = array_filter(explode(',', $row['photos']));
                                }
                            }

                            // Get first photo if available
                            $firstPhoto = !empty($photoArray) ? trim($photoArray[0]) : '';
                            $fullImagePath = 'addfacility/' . htmlspecialchars($firstPhoto);

                            // Prepare photos for data attribute
                            $photosJson = htmlspecialchars(json_encode($photoArray), ENT_QUOTES, 'UTF-8');

                            if (file_exists($fullImagePath) && $firstPhoto) {
                                echo "<div class='card'  
style='display: flex; align-items: center; position: relative; width:100%; margin-bottom: 20px; height:300px; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);'>";

                                // Display first photo
                                echo "<img src='{$fullImagePath}' onclick='openGalleryModal(" . json_encode($photoArray) . ", " . htmlspecialchars($row['add_facility_id']) . ")' alt='Facility Image' 
style='height: 100%; width: 35%; cursor: pointer; border-radius: 8px 0 0 8px; margin-right: 40px;' 
onerror=\"this.onerror=null; this.src='path/to/default-facility-image.jpg';\">";

                                // Show photo count if there are more photos
                                if (count($photoArray) > 1) {
                                    echo "<div class='photo-count'>+" . (count($photoArray) - 1) . " more</div>";
                                }
                                echo "
    <div style='width: 40%;'>
        <p style='margin: 5px 0;'><h2>$facilityname</h2></p>
        <p style='margin: 25px 0 25px; font-size: 15px; font-weight: bold;'><i class='fa-solid fa-school-flag' style='color: #63E6BE; margin-right: 17px; font-size: 20px;'></i>Type: $facilitytype</p>
        <p style='margin: 25px 0 25px; font-size: 15px; font-weight: bold;'><i class='fa-solid fa-user' style='color: #63E6BE; margin-right: 17px; font-size: 20px;'></i>Max Occupancy: $facilitycapacity</p>
        <p style='margin: 0 0 25px; font-size: 15px; font-weight: bold;'><i class='fa-solid fa-ruler' style='color: #63E6BE; margin-right: 15px; font-size: 20px;'></i>Area Size: $areasize</p>
        <p style='margin: 0 0 25px; font-size: 15px; font-weight: bold;'><i class='fa-solid fa-tag' style='color: #63E6BE; margin-right: 18px; font-size: 20px;'></i>Inside Guest Price: ₱$inside_price_short (3-4hrs) | ₱$inside_price_long (5-8hrs)</p>
        <p style='margin: 0 0 25px; font-size: 15px; font-weight: bold;'><i class='fa-solid fa-tag' style='color: #63E6BE; margin-right: 18px; font-size: 20px;'></i>Outside Guest Price: ₱$outside_price_short (3-4hrs) | ₱$outside_price_long (5-8hrs)</p>
    </div>";
                                echo "<div>
                    <p style='margin: 5px 0; font-size: 15px; font-weight: bold;'>Amenities</p>
                    <p style='margin: 5px 0; font-size: 13px;'>$amenities</p>
                </div>";

                                echo "<div style='position: absolute; top: 215px; right: 20px;'> 
                <button type='button' class='openModal' 
                    data-id='$facilityId' 
                    data-name='$facilityname' 
                    data-type='$facilitytype' 
                    data-capacity='$facilitycapacity' 
                    data-size='$areasize' 
                    data-inside-price-short='$inside_price_short' 
                    data-inside-price-long='$inside_price_long' 
                    data-outside-price-short='$outside_price_short' 
                    data-outside-price-long='$outside_price_long' 
                    data-amenities='$amenities'
                    data-photos='$photosJson'>Edit</button>
            </div>";
                                echo "</div>";
                            } else {
                                echo "<td><div style='height: 150px; width: 100%; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;'>
                    <span style='color: #666;'>No Image Available</span>
                </div></td>";
                            }
                        }
                    } else {
                        echo "No facilities found.";
                    }
                    echo "</div>";
                    $conn->close();
                    ?>
                </div>
            </div>
        </main>
    </div>

    <div id="myModal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index: 999; overflow-y: auto;">
        <div style="background:#fff; margin:4% auto; padding:20px; width:50%; border-radius:10px;">
            <h2>Edit Facility Details</h2>
            <form id="updateForm" enctype="multipart/form-data">
                <input type="hidden" name="add_facility_id" id="facilityId" required>
                <div class="guest-info-row">
                    <div class="form-group">
                        <label>Facility Name<span class="login-danger">*</span></label>
                        <input class="form-control" type="text" name="facilityname" required>
                    </div>
                    <div class="form-group">
                        <label>Facility Type<span class="login-danger">*</span></label>
                        <input class="form-control" type="text" name="facilitytype" required>
                    </div>
                </div>
                <div class="guest-info-row">
                    <div class="form-group">
                        <label>Capacity<span class="login-danger">*</span></label>
                        <input class="form-control" type="text" name="facilitycapacity" required>
                    </div>
                    <div class="form-group">
                        <label>Area Size<span class="login-danger">*</span></label>
                        <input class="form-control" type="text" name="areasize" required>
                    </div>
                </div>
                <div class="guest-info-row">
                    <div class="form-group">
                        <label>Amenities<span class="login-danger">*</span></label>
                        <input class="form-control" type="text" name="amenities" required>
                    </div>
                </div>
                <div class="pricing-section">
                    <div class="price-category">
                        <h4>Inside Guest Pricing</h4>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label style="font-size: 14px;">3-4 Hrs</label>
                                <input class="form-control" type="number" name="inside_price_short"
                                    placeholder="Enter price for 3-4 hours" required>
                            </div>
                            <div class="form-group">
                                <label style="font-size: 14px;">5-8 Hrs</label>
                                <input class="form-control" type="number" name="inside_price_long"
                                    placeholder="Enter price for 5-8 hours" required>
                            </div>
                        </div>
                    </div>
                    <div class="price-category">
                        <h4>Outside Guest Pricing</h4>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label style="font-size: 14px;">3-4 Hrs</label>
                                <input class="form-control" type="number" name="outside_price_short"
                                    placeholder="Enter price for 3-4 hours" required>
                            </div>
                            <div class="form-group">
                                <label style="font-size: 14px;">5-8 Hrs</label>
                                <input class="form-control" type="number" name="outside_price_long"
                                    placeholder="Enter price for 5-8 hours" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="guest-info-row">
                    <div class="form-group">
                        <label for="photoInput">Photos:</label>
                        <input type="file" id="photoInput" name="new_photos[]" multiple accept="image/*">
                        <div id="photoPreviewContainer" class="photo-preview-container"></div>
                    </div>
                </div>
                <div class="guest-info-row">
                    <div class="form-group">
                        <button id="updateButton" type="button">Update</button>
                    </div>
                    <div class="form-group">
                        <button type="button"
                            onclick="document.getElementById('myModal').style.display='none'">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="galleryModal" class="modal" style="z-index: 999;">
        <div class="modal-content gallery-modal">
            <span class="gallery-close" onclick="closeGalleryModal()">&times;</span>
            <div class="gallery-container">
                <div class="gallery-main">
                    <button class="nav-button prev" onclick="navigateImage(-1)">
                        <i class='bx bx-chevron-left'></i>
                    </button>
                    <img id="mainImage" src="" alt="Room Photo">
                    <button class="nav-button next" onclick="navigateImage(1)">
                        <i class='bx bx-chevron-right'></i>
                    </button>
                    <div class="image-counter">
                        <span id="currentImageIndex">1</span>/<span id="totalImages">1</span>
                    </div>
                </div>
                <div class="gallery-thumbnails" id="thumbnailContainer">
                    <!-- Thumbnails will be inserted here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentImageIndex = 0;
        let galleryImages = [];

        function openGalleryModal(photos, roomId) {
            const modal = document.getElementById('galleryModal');
            const mainImage = document.getElementById('mainImage');
            const thumbnailContainer = document.getElementById('thumbnailContainer');

            // Reset and store images array
            currentImageIndex = 0;
            galleryImages = photos.map(photo => 'addfacility/' + photo.trim());

            // Clear existing thumbnails
            thumbnailContainer.innerHTML = '';

            // Update image counter
            updateImageCounter();

            // Set up the main image and thumbnails
            galleryImages.forEach((fullPath, index) => {
                // Create thumbnail
                const thumb = document.createElement('img');
                thumb.src = fullPath;
                thumb.className = 'gallery-thumbnail' + (index === 0 ? ' active' : '');
                thumb.onclick = () => {
                    currentImageIndex = index;
                    updateMainImage();
                    updateThumbnailStates();
                    updateImageCounter();
                };
                thumbnailContainer.appendChild(thumb);

                // Set first image as main image
                if (index === 0) {
                    mainImage.src = fullPath;
                }
            });

            // Fetch and display room details
            fetch('view_facility_status.php?id=' + facilityId)
                .then(response => response.json())
                .then(data => {
                    const detailsContainer = document.getElementById('galleryRoomDetails');
                    if (detailsContainer) {
                        detailsContainer.innerHTML = `
                <h3>Facility: ${data.facilityname || 'N/A'}</h3>
                <p><i class='bx bx-building-house'></i> Type: ${data.facilitytype || 'N/A'}</p>
                <p><i class='bx bx-user'></i> Capacity: ${data.facilitycapacity || 'N/A'}</p>
                <p><i class='bx bx-money'></i> Price: ${data.facilityprice || 'N/A'}</p>
                <p><i class='bx bx-area'></i> Area Size: ${data.areasize || 'N/A'}</p>
                ${data.amenities ? `
                    <p><i class='bx bx-list-check'></i> Amenities: ${data.amenities}</p>
                ` : ''}
            `;
                    }
                })
                .catch(error => {
                    console.error('Error fetching facility details:', error);
                    if (detailsContainer) {
                        detailsContainer.innerHTML = `
                <p class="error-message">Error loading facility details</p>
            `;
                    }
                });

            modal.style.display = 'block';
        }

        function navigateImage(direction) {
            currentImageIndex = (currentImageIndex + direction + galleryImages.length) % galleryImages.length;
            updateMainImage();
            updateThumbnailStates();
            updateImageCounter();
            scrollThumbnailIntoView();
        }

        function updateMainImage() {
            const mainImage = document.getElementById('mainImage');
            mainImage.src = galleryImages[currentImageIndex];
        }

        function updateThumbnailStates() {
            const thumbnails = document.querySelectorAll('.gallery-thumbnail');
            thumbnails.forEach((thumb, index) => {
                thumb.classList.toggle('active', index === currentImageIndex);
            });
        }

        function updateImageCounter() {
            document.getElementById('currentImageIndex').textContent = currentImageIndex + 1;
            document.getElementById('totalImages').textContent = galleryImages.length;
        }

        function scrollThumbnailIntoView() {
            const activeThumbnail = document.querySelector('.gallery-thumbnail.active');
            if (activeThumbnail) {
                activeThumbnail.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest',
                    inline: 'center'
                });
            }
        }

        function closeGalleryModal() {
            document.getElementById('galleryModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function (event) {
            const modal = document.getElementById('galleryModal');
            if (event.target == modal) {
                closeGalleryModal();
            }
        }

        // Add keyboard navigation
        document.addEventListener('keydown', function (event) {
            if (document.getElementById('galleryModal').style.display === 'block') {
                if (event.key === 'ArrowLeft') {
                    navigateImage(-1);
                } else if (event.key === 'ArrowRight') {
                    navigateImage(1);
                } else if (event.key === 'Escape') {
                    closeGalleryModal();
                }
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const photoInput = document.getElementById('photoInput');
            const previewContainer = document.getElementById('photoPreviewContainer');
            let existingPhotos = [];

            // Remove the first updateButton event listener and keep only this one
            document.getElementById('updateButton').onclick = function (e) {
                e.preventDefault();
                const formData = new FormData(document.getElementById('updateForm'));

                // Add existing photos that weren't removed
                formData.append('existing_photos', JSON.stringify(existingPhotos));

                // Get all new photos from the file input
                const fileInput = document.getElementById('photoInput');
                if (fileInput && fileInput.files.length > 0) {
                    for (let i = 0; i < fileInput.files.length; i++) {
                        formData.append('new_photos[]', fileInput.files[i]);
                    }
                }

                // Show loading indicator with updated configuration
                Swal.fire({
                    title: 'Updating...',
                    text: 'Please wait while we update the facility details',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Log form data for debugging
                for (let pair of formData.entries()) {
                    console.log(pair[0] + ', ' + pair[1]);
                }

                fetch('update_facility.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({
                                title: 'Success!',
                                text: data.message,
                                icon: 'success',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false,
                                allowEscapeKey: false
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    document.getElementById('myModal').style.display = 'none';
                                    location.reload();
                                }
                            });
                        } else {
                            throw new Error(data.message || 'Update failed');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'There was an error updating the facility. Please try again.',
                            confirmButtonText: 'OK',
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        });
                    });
            };

            document.getElementById('photoInput').addEventListener('change', function (e) {
                const files = Array.from(e.target.files);
                files.forEach(file => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const wrapper = createPhotoPreview(e.target.result, file.name, false);
                            previewContainer.appendChild(wrapper);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            });

            // Function to create photo preview
            function createPhotoPreview(src, filename, isExisting = false) {
                const wrapper = document.createElement('div');
                wrapper.className = 'photo-preview-item';

                const img = document.createElement('img');
                img.src = isExisting ? 'addfacility/' + src : src;
                img.alt = 'Facility Photo';
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'cover';

                const removeBtn = document.createElement('button');
                removeBtn.className = 'remove-photo';
                removeBtn.innerHTML = '×';
                removeBtn.onclick = (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    wrapper.remove();
                    if (isExisting) {
                        existingPhotos = existingPhotos.filter(photo => photo !== filename);
                        console.log('Updated existingPhotos after removal:', existingPhotos);
                    }
                };

                wrapper.appendChild(img);
                wrapper.appendChild(removeBtn);
                return wrapper;
            }



            document.querySelectorAll('.openModal').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const modal = document.getElementById('myModal');
                    previewContainer.innerHTML = '';

                    // Set form values
                    document.getElementById('facilityId').value = this.getAttribute('data-id');
                    document.querySelector('input[name="facilityname"]').value = this.getAttribute('data-name');
                    document.querySelector('input[name="facilitytype"]').value = this.getAttribute('data-type');
                    document.querySelector('input[name="facilitycapacity"]').value = this.getAttribute('data-capacity');
                    document.querySelector('input[name="areasize"]').value = this.getAttribute('data-size');
                    document.querySelector('input[name="amenities"]').value = this.getAttribute('data-amenities');
                    document.querySelector('input[name="inside_price_short"]').value = this.getAttribute('data-inside-price-short');
                    document.querySelector('input[name="inside_price_long"]').value = this.getAttribute('data-inside-price-long');
                    document.querySelector('input[name="outside_price_short"]').value = this.getAttribute('data-outside-price-short');
                    document.querySelector('input[name="outside_price_long"]').value = this.getAttribute('data-outside-price-long');

                    try {
                        const photosData = this.getAttribute('data-photos');
                        if (photosData) {
                            let photos = [];
                            try {
                                photos = JSON.parse(photosData);
                            } catch (e) {
                                photos = photosData.split(',').map(p => p.trim()).filter(p => p);
                            }

                            existingPhotos = [...photos];

                            photos.forEach(photo => {
                                if (photo) {
                                    const wrapper = createPhotoPreview(photo, photo, true);
                                    previewContainer.appendChild(wrapper);
                                }
                            });
                        }
                    } catch (error) {
                        console.error('Error handling photos:', error);
                    }

                    modal.style.display = 'block';
                });
            });
            document.getElementById('updateButton').onclick = function () {
                const formData = new FormData(document.getElementById('updateForm'));

                // Ensure that the updated list of existing photos is included in the form data
                formData.append('existing_photos', JSON.stringify(existingPhotos));

                // Handle new photos from the file input
                const fileInput = document.getElementById('photoInput');
                if (fileInput.files.length > 0) {
                    for (let i = 0; i < fileInput.files.length; i++) {
                        formData.append('new_photos[]', fileInput.files[i]);
                    }
                }

                // Show loading indicator while submitting the form
                Swal.fire({
                    title: 'Updating...',
                    text: 'Please wait while we update the facility details',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Log the form data for debugging (this will log each entry in the FormData object)
                for (let pair of formData.entries()) {
                    console.log(pair[0] + ', ' + pair[1]); // Check if 'existing_photos' is being sent correctly
                }

                // Submit the form via AJAX
                fetch('update_facility.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({
                                title: 'Success!',
                                text: data.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                document.getElementById('myModal').style.display = 'none';
                                location.reload();
                            });
                        } else {
                            throw new Error(data.message || 'Update failed');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'There was an error updating the facility. Please try again.',
                        });
                    });
            };
        });
    </script>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>

</body>
<style>
    .photo-preview-item {
        position: relative;
        width: 150px;
        height: 150px;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
        height: 25px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: background-color 0.3s;
    }

    .remove-photo:hover {
        background: red;
    }

    #photoPreviewContainer {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        min-height: 100px;
        max-height: 300px;
        overflow-y: auto;
    }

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
        margin-left: 25.5%;
        margin-bottom: 15px;
    }

    .four-box-container {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin: 5px 0 0;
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

    .tab-container {
        display: flex;
        margin-left: 40px;
        margin-top: 5px;
        margin-bottom: 1px;
    }

    .tab-container .tab.active {
        background-color: #0175FE;
        color: white;
    }

    .tab-container .tab {
        padding: 12px 25px;
        text-align: center;
        cursor: pointer;
        border: 1px solid transparent;
        border-radius: 10px 10px 0 0;
        margin-right: 10px;
        transition: background-color 0.3s;
        background-color: white;
        font-size: 12px;
        background-color: #1c2531;
        color: white;
        border-bottom: 1px solid white;
        text-decoration: none;
    }

    .tab:hover {
        background-color: #0175FE;
        color: white;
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
        background-color: rgba(0, 0, 0, 0.4);
    }

    .gallery-modal {
        max-width: 600px;
        width: 90%;
        background: white;
        margin: 40px auto;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        position: relative;
    }

    .horizontal-box {
        border-radius: 5px;
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 20px 30px;
        margin-bottom: 20px;
        width: 100%;
    }

    .guest-details h2 {
        margin-top: 0;
        margin-bottom: 15px;
        color: #333;
    }

    .room-detail-title {
        display: flex;
        justify-content: space-between;
        margin: 0 0 10px;
    }

    .room-detail-title span {
        margin: 10px 0 10px;
    }

    .guest-info-form {
        width: 100%;
    }

    .guest-info-row {
        display: flex;
        gap: 20px;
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

    .add-room-btn {
        border-radius: 50px;
        padding: 13px 30px;
        background-color: #01968F;
        border: none;
        cursor: pointer;
        text-decoration: none;
        color: white;
    }

    .openModal {
        border-radius: 50px;
        padding: 10px 35px;
        background-color: #01968F;
        border: none;
        color: white;
        cursor: pointer;
    }

    .form-group button {
        background-color: #1c2531;
        border: none;
        color: white;
        cursor: pointer;
        border-radius: 5px;
        padding: 10px 0;
        font-weight: bold;
    }

    .guest-info-row {
        margin-top: 10px;
    }

    .form-group button {
        transition: 0.3s;
    }

    .form-group button:hover {
        background-color: #01968F;
    }

    .photo-container {
        position: relative;
        cursor: pointer;
    }

    .photo-count {
        position: absolute;
        bottom: 10px;
        left: 29%;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
    }



    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .gallery-modal {
        max-width: 600px;
        width: 90%;
        background: white;
        margin: 40px auto;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        position: relative;
    }

    .gallery-close {
        position: absolute;
        right: 20px;
        top: 20px;
        font-size: 28px;
        color: #1c2531;
        cursor: pointer;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255);
        border-radius: 50%;
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .gallery-close:hover {
        background: #1c2531;
        color: white;
        transform: rotate(90deg);
    }

    .gallery-container {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .gallery-main {
        width: 100%;
        height: 500px;
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        background: #f8f9fa;
    }

    .gallery-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .nav-button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.9);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        z-index: 2;
    }

    .nav-button:hover {
        background: #1c2531;
        color: white;
    }

    .nav-button.prev {
        left: 20px;
    }

    .nav-button.next {
        right: 20px;
    }

    .nav-button i {
        font-size: 24px;
    }

    .image-counter {
        position: absolute;
        bottom: 20px;
        right: 20px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .gallery-thumbnails {
        display: flex;
        gap: 12px;
        overflow-x: auto;
        padding: 10px 0;
        scrollbar-width: thin;
        scrollbar-color: #1c2531 #f0f0f0;
    }

    .gallery-thumbnails::-webkit-scrollbar {
        height: 6px;
    }

    .gallery-thumbnails::-webkit-scrollbar-track {
        background: #f0f0f0;
        border-radius: 10px;
    }

    .gallery-thumbnails::-webkit-scrollbar-thumb {
        background: #1c2531;
        border-radius: 10px;
    }

    .gallery-thumbnail {
        width: 120px;
        height: 80px;
        object-fit: cover;
        cursor: pointer;
        border-radius: 6px;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .gallery-thumbnail:hover {
        transform: translateY(-2px);
    }

    .gallery-thumbnail.active {
        border-color: #0175FE;
        box-shadow: 0 4px 12px rgba(1, 117, 254, 0.2);
    }

    .room-details {
        margin-top: 24px;
        padding: 24px;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid #0175FE;
    }

    .room-details h3 {
        color: #1c2531;
        margin: 0 0 16px 0;
        font-size: 24px;
    }

    .room-details p {
        color: #6c757d;
        margin: 8px 0;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /*------------------*/

    .no-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f5f5f5;
        color: #666;
        font-size: 1.2em;
    }

    .error-message {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fee;
        color: #c00;
        font-size: 1.2em;
    }

    .photo-container-view {
        position: relative;
        width: 100%;
        height: 500px;
        margin-bottom: 24px;
        overflow: hidden;
    }

    .photo-slider {
        width: 100%;
        height: 100%;
        position: relative;
    }

    .image-container-view {
        width: 100%;
        height: 100%;
        display: flex;
        transition: transform 0.4s ease-in-out;
    }

    .slide-image {
        min-width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0, 0, 0, 0.5);
        color: white;
        padding: 16px;
        border: none;
        cursor: pointer;
        font-size: 18px;
        z-index: 2;
        transition: background 0.3s;
    }

    .slider-btn:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    .prev {
        left: 10px;
    }

    .next {
        right: 10px;
    }

    .dots-container {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 8px;
    }

    .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: background 0.3s;
    }

    .dot.active {
        background: white;
    }

    @media (max-width: 768px) {
        .gallery-modal {
            margin: 20px;
            padding: 20px;
        }

        .gallery-main {
            height: 300px;
        }

        .nav-button {
            width: 40px;
            height: 40px;
        }

        .gallery-thumbnail {
            width: 80px;
            height: 60px;
        }
    }

    @media (max-width: 768px) {
        .guest-info-row {
            flex-direction: column;
        }
    }
</style>

</html>