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

$today = date('Y-m-d');
$update_sql = "
    UPDATE add_facility_management
    SET status = 'occupied'
    WHERE status = 'checkout' = ?
";
$stmt = $conn->prepare($update_sql);
$stmt->bind_param('s', $today);
$stmt->execute();
$stmt->close();
?>

<?php include 'includes/head.php'; ?>
<title> Facility Management | Hostel Management </title>

<body>
    <?php include 'includes/sidebar.php'; ?>
    <div id="main-content">
        <?php include 'includes/header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Manage Facilities</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                <span>This enables you to both oversee the details of the facility and to change the facility
                    status</span>
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="facility_management.php" style="color: #0175FE">Facility</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Facility Management</span>
                </div>
            </div>

            <div class="box-info-container">
                <div class="horizontal-box" style="width: 100%; margin-top: -15px;">
                    <table id="bookingTable">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Facility Name</th>
                                <th>Type</th>
                                <th>Max Occupancy</th>
                                <th>Area Size</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "
                                SELECT 
                                    afm.add_facility_id,
                                    afm.photos,
                                    afm.facilityname, 
                                    afm.facilitytype,
                                    afm.facilitycapacity,
                                    afm.areasize, 
                                    CASE
                                        WHEN EXISTS (
                                            SELECT 1 
                                            FROM facility_reservation fr 
                                            WHERE fr.facilityname = afm.facilityname
                                            AND fr.status = 'checkin'
                                            AND fr.reservation_status = '1'
                                        ) THEN 'Occupied Dirty'
                                        WHEN afm.status = 'maintenance' THEN 'Maintenance'
                                        WHEN EXISTS (
                                            SELECT 1 
                                            FROM facility_reservation fr
                                            WHERE fr.facilityname = afm.facilityname 
                                            AND fr.status = 'checkout'
                                            AND fr.reservation_status = '1'
                                            AND NOT EXISTS (
                                                SELECT 1 
                                                FROM facility_reservation fr2 
                                                WHERE fr2.facilityname = afm.facilityname 
                                                AND fr2.status = 'clean'
                                                AND fr2.reservation_status = '1'
                                                AND fr2.checkout >= fr.checkout
                                            )
                                        ) THEN 'Dirty'
                                        ELSE 'Clean'
                                    END as status
                                FROM 
                                    add_facility_management afm
                                GROUP BY 
                                    afm.facilityname
                            ";

                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";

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
                                        echo "<td>
                                            <div class='photo-container' onclick='openGalleryModal(" . $photosJson . ", " . htmlspecialchars($row['add_facility_id']) . ")'>
                                                <img src='{$fullImagePath}' alt='Room Image' style='height: 150px; width: 100%; cursor: pointer;' 
                                                    onerror=\"this.onerror=null; this.src='path/to/default-facility-image.jpg';\">
                                                " . (count($photoArray) > 1 ? "<div class='photo-count'>+" . (count($photoArray) - 1) . " more</div>" : "") . "
                                            </div>
                                        </td>";
                                    } else {
                                        echo "<td>
                                            <div style='height: 150px; width: 100%; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;'>
                                                <span style='color: #666;'>No Image Available</span>
                                            </div>
                                        </td>";
                                    }
                                    echo "<td>" . htmlspecialchars($row['facilityname']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['facilitytype']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['facilitycapacity']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['areasize']) . "</td>";

                                    // Set color based on room status
                                    $statusColor = '';
                                    $bgColor = '';
                                    switch ($row['status']) {
                                        case 'Occupied Dirty':
                                            $statusColor = '#F66E09';
                                            $bgColor = '#FFF1E6';
                                            break;
                                        case 'Dirty':
                                            $statusColor = '#FF0000';
                                            $bgColor = '#FFE6E6';
                                            break;
                                        case 'Clean':
                                            $statusColor = '#0175FE';
                                            $bgColor = '#E6F2FF';
                                            break;
                                        case 'Maintenance':
                                            $statusColor = '#808080';  // Gray color
                                            $bgColor = '#F0F0F0';      // Light gray background
                                            break;
                                    }
                                    echo "<td><span style='color: $statusColor; background-color: $bgColor; border-radius: 20px; padding: 6px 12px;'><strong>" . htmlspecialchars($row['status']) . "</strong></span></td>";

                                    $isOccupied = $row['status'] === 'Occupied Dirty'; // Check if the facility is clean
                                    echo "<td>
                                                <a class = 'tooltip-action' data-tooltip='View Facility Details' href='#' onclick='openViewModal(" . htmlspecialchars($row['add_facility_id']) . ", " . $photosJson . ")'><i class='bx bx-show'></i></a> |
                                                <a class = 'tooltip' data-tooltip='Update Facility Status' href='#' onclick='openModal(" . htmlspecialchars($row['add_facility_id']) . ", " . $photosJson . ")' " .
                                        ($isOccupied ? "style='pointer-events: none; opacity: 0.5;'" : "") . "><i class='bx bx-edit'></i></a>  
                                            </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>No Facilities found</td></tr>";
                            }
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                    <div id="noResults" style="display: none;">No results found</div>
                </div>
            </div>
            <div class="pagination-controls">
                <button id="prevPage" onclick="changePage(-1)">Previous</button>
                <span id="pageInfo">Page <span id="currentPage">1</span> of <span id="totalPages">1</span></span>
                <button id="nextPage" onclick="changePage(1)">Next</button>
            </div>
        </main>
    </div>

    <div id='viewModal' class='modal'>
        <div class='modal-content view-booking'>
            <span class='close' onclick='closeViewModal()'>&times;</span>
            <div class="booking-header">
                <h2>Facility Details</h2>
                <span style="color: #8B8B8B; font-size: 14px; margin-top: 8px;">Detailed information about room types,
                    size, bed
                    configurations and more.</span>
            </div>
            <div class="photo-container-view">
                <button class="slider-btn prev" onclick="changeSlide(-1)">❮</button>
                <div class="photo-slider">
                    <div id="imageContainer" class="image-container-view"></div>
                </div>
                <button class="slider-btn next" onclick="changeSlide(1)">❯</button>

                <!-- Dots/Indicators -->
                <div id="dotsContainer" class="dots-container"></div>
            </div>
            <div class="booking-grid">
                <div class="booking-column">
                    <div class="booking-detail">
                        <label>Facility Name</label>
                        <span id='viewfacilityname'></span>
                    </div>
                    <div class="booking-detail">
                        <label>Facility Type</label>
                        <span id='viewfacilitytype'></span>
                    </div>
                    <div class="booking-detail">
                        <label>Inside Guest Prices</label>
                        <div class="price-details">
                            <span>3-4 Hours: ₱<span id='view_inside_price_short'>0.00</span></span>
                            <span>5-8 Hours: ₱<span id='view_inside_price_long'>0.00</span></span>
                        </div>
                    </div>
                    <div class="booking-detail">
                        <label>Outside Guest Prices</label>
                        <div class="price-details">
                            <span>3-4 Hours: ₱<span id='view_outside_price_short'>0.00</span></span>
                            <span>5-8 Hours: ₱<span id='view_outside_price_long'>0.00</span></span>
                        </div>
                    </div>
                </div>
                <div class="booking-column">
                    <div class="booking-detail">
                        <label>Area Size</label>
                        <span id='viewareasize'></span>
                    </div>
                    <div class="booking-detail">
                        <label>Max Occupancy</label>
                        <span id='viewcapacity'></span>
                    </div>
                    <div class="booking-detail expandable full-width" onclick="toggleExpandDetails(this)">
                        <label>Amenities</label>
                        <span id='viewamenities'></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add this modal for updating room status -->
    <div id='updateModal' class='modal'>
        <div class='modal-content'>
            <span class='close' onclick='closeUpdateModal()'>&times;</span>
            <h2>Update Facility Status</h2>
            <p style="margin-top: 10px; font-size: 14px;">Please select the new status for this facility:</p>
            <div class="status-select-container">
                <select id="facilityStatus" class="status-select">
                    <option value="">Select Status</option>
                    <option value="clean">Clean</option>
                    <option value="maintenance">Maintenance</option>
                </select>
                <button onclick="updateFacilityStatus()" class="update-btn">Update Status</button>
            </div>
        </div>
    </div>

    <div id="galleryModal" class="modal">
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>
    <script src="assets/js/roombooking.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


    <script>
        let currentPage = 1;
        const rowsPerPage = 10;

        function updatePagination() {
            const table = document.getElementById('bookingTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));

            // Filter only visible rows (not filtered out by search)
            const visibleRows = rows.filter(row => !row.classList.contains('filtered-out'));

            // Calculate total pages
            const totalPages = Math.ceil(visibleRows.length / rowsPerPage);

            // Ensure current page is within bounds
            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            // Update page info
            document.getElementById('currentPage').textContent = currentPage;
            document.getElementById('totalPages').textContent = totalPages;

            // Calculate start and end indices for current page
            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = Math.min(startIndex + rowsPerPage, visibleRows.length);

            // Hide all rows first
            rows.forEach(row => {
                row.style.display = 'none';
            });

            // Show only rows for current page
            visibleRows.slice(startIndex, endIndex).forEach(row => {
                row.style.display = '';
            });

            // Update button states
            document.getElementById('prevPage').disabled = currentPage <= 1;
            document.getElementById('nextPage').disabled = currentPage >= totalPages;

            // Show/hide no results message
            const noResults = document.getElementById('noResults');
            noResults.style.display = visibleRows.length === 0 ? 'block' : 'none';
        }

        function changePage(delta) {
            const table = document.getElementById('bookingTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const visibleRows = Array.from(tbody.getElementsByTagName('tr'))
                .filter(row => !row.classList.contains('filtered-out'));

            const totalPages = Math.ceil(visibleRows.length / rowsPerPage);
            const newPage = currentPage + delta;

            if (newPage >= 1 && newPage <= totalPages) {
                currentPage = newPage;
                updatePagination();
            }
        }

        function searchTable() {
            const input = document.getElementById("searchInput");
            const filter = input.value.toLowerCase();
            const table = document.getElementById("bookingTable");
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = tbody.getElementsByTagName("tr");
            let found = false;

            for (let row of rows) {
                const cells = row.getElementsByTagName("td");
                let rowMatch = false;

                for (let cell of cells) {
                    if (cell) {
                        const text = cell.textContent || cell.innerText;
                        if (text.toLowerCase().indexOf(filter) > -1) {
                            rowMatch = true;
                            found = true;
                            break;
                        }
                    }
                }

                if (rowMatch) {
                    row.classList.remove('filtered-out');
                } else {
                    row.classList.add('filtered-out');
                }
            }

            // Reset to first page after search
            currentPage = 1;
            updatePagination();
        }

        // Initialize pagination when document loads
        document.addEventListener('DOMContentLoaded', () => {
            updatePagination();

            // Add event listeners for pagination buttons
            document.getElementById('prevPage').addEventListener('click', () => {
                changePage(-1);
            });

            document.getElementById('nextPage').addEventListener('click', () => {
                changePage(1);
            });

            // Add event listener for search
            document.getElementById('searchInput').addEventListener('keyup', searchTable);
        });

        // Add CSS for filtered-out class
        const style = document.createElement('style');
        style.textContent = `
    .filtered-out {
        display: none !important;
    }
    
    #bookingTable tr {
        transition: display 0.3s ease;
    }
`;
        document.head.appendChild(style);
    </script>




    <script>
        function openViewModal(facilityId, photosJson) {
            const modal = document.getElementById('viewModal');
            modal.style.display = 'block';

            // Prevent event bubbling
            modal.querySelector('.modal-content').onclick = function (event) {
                event.stopPropagation();
            };

            // Fetch facility details
            fetch('view_facility_status.php?id=' + facilityId)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Update facility details
                    document.getElementById('viewfacilityname').textContent = data.facilityname || 'N/A';
                    document.getElementById('viewfacilitytype').textContent = data.facilitytype || 'N/A';
                    document.getElementById('viewcapacity').textContent = data.facilitycapacity || 'N/A';
                    document.getElementById('view_inside_price_short').textContent = data.inside_price_short || 'N/A';
                    document.getElementById('view_inside_price_long').textContent = data.inside_price_long || 'N/A';
                    document.getElementById('view_outside_price_short').textContent = data.outside_price_short || 'N/A';
                    document.getElementById('view_outside_price_long').textContent = data.outside_price_long || 'N/A';
                    document.getElementById('viewareasize').textContent = data.areasize || 'N/A';

                    // Handle amenities display
                    const amenitiesArray = data.amenities ? data.amenities.split(',') : [];
                    document.getElementById('viewamenities').textContent =
                        amenitiesArray.length > 0 ? amenitiesArray.join(', ') : 'No amenities listed';

                    // Handle multiple images
                    const imageContainer = document.getElementById('imageContainer');
                    const dotsContainer = document.getElementById('dotsContainer');
                    imageContainer.innerHTML = '';
                    dotsContainer.innerHTML = '';

                    // Parse photos
                    let photoArray = [];
                    try {
                        photoArray = typeof photosJson === 'string' ? JSON.parse(photosJson) : photosJson;
                    } catch (e) {
                        console.error('Error parsing photos:', e);
                        photoArray = [];
                    }

                    window.totalSlides = photoArray.length;
                    window.currentSlide = 0;

                    if (photoArray.length > 0) {
                        // Create wrapper for slides
                        const slideWrapper = document.createElement('div');
                        slideWrapper.className = 'slides-wrapper';
                        imageContainer.appendChild(slideWrapper);

                        photoArray.forEach((photo, index) => {
                            // Create image element
                            const img = document.createElement('img');
                            img.src = 'addfacility/' + photo.trim();
                            img.className = 'slide-image';
                            img.onerror = function () {
                                this.src = 'assets/images/no-image.jpg';
                            };
                            slideWrapper.appendChild(img);

                            // Create dot indicator
                            const dot = document.createElement('div');
                            dot.className = 'dot' + (index === 0 ? ' active' : '');
                            dot.onclick = () => goToSlide(index);
                            dotsContainer.appendChild(dot);
                        });

                        // Show/hide navigation buttons
                        const prevButton = document.querySelector('.slider-btn.prev');
                        const nextButton = document.querySelector('.slider-btn.next');
                        if (prevButton) prevButton.style.display = photoArray.length > 1 ? 'block' : 'none';
                        if (nextButton) nextButton.style.display = photoArray.length > 1 ? 'block' : 'none';

                        // Add image counter
                        updateImageCounter();
                    } else {
                        // Handle no images case
                        imageContainer.innerHTML = `
                    <div class="no-image-placeholder">
                        No images available
                    </div>`;

                        // Hide navigation buttons
                        const prevButton = document.querySelector('.slider-btn.prev');
                        const nextButton = document.querySelector('.slider-btn.next');
                        if (prevButton) prevButton.style.display = 'none';
                        if (nextButton) nextButton.style.display = 'none';
                    }

                    // Set initial position
                    updateSliderPosition();
                })
                .catch(error => {
                    console.error('Error:', error);
                    const imageContainer = document.getElementById('imageContainer');
                    imageContainer.innerHTML = '<div class="error-message">Error loading facility details</div>';
                });
        }

        function closeViewModal() {
            const modal = document.getElementById('viewModal');
            modal.style.display = 'none';

            // Reset slider state
            currentSlide = 0;
            totalSlides = 0;

            // Clear the containers
            const imageContainer = document.getElementById('imageContainer');
            const dotsContainer = document.getElementById('dotsContainer');
            if (imageContainer) imageContainer.innerHTML = '';
            if (dotsContainer) dotsContainer.innerHTML = '';

            // Hide navigation buttons
            const prevButton = document.querySelector('.slider-btn.prev');
            const nextButton = document.querySelector('.slider-btn.next');
            if (prevButton) prevButton.style.display = 'none';
            if (nextButton) nextButton.style.display = 'none';
        }

        // Add click outside modal to close
        window.onclick = function (event) {
            const modal = document.getElementById('viewModal');
            if (event.target == modal) {
                closeViewModal();
            }
        }

        // Optional: Add escape key to close modal
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeViewModal();
            }
        });

        function changeSlide(direction) {
            if (totalSlides <= 1) return; // Don't slide if only one or no images
            currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
            updateSliderPosition();
        }

        function goToSlide(index) {
            if (index >= 0 && index < totalSlides) {
                currentSlide = index;
                updateSliderPosition();
            }
        }

        function updateSliderPosition() {
            const wrapper = document.querySelector('.slides-wrapper');
            if (wrapper) {
                wrapper.style.transform = `translateX(-${currentSlide * 100}%)`;

                // Update dots
                const dots = document.getElementsByClassName('dot');
                Array.from(dots).forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentSlide);
                });

                // Update counter
                const counter = document.querySelector('.image-counter');
                if (counter) {
                    counter.textContent = `${currentSlide + 1}/${totalSlides}`;
                }
            }
        }

        let currentFacilityId;

        function openModal(facilityId) {
            currentFacilityId = facilityId; // Store the room ID to be updated
            var modal = document.getElementById('updateModal');
            modal.style.display = 'block';

            // Get the current row's status
            const row = event.target.closest('tr');
            const statusCell = row.querySelector('td:nth-child(6)');
            const currentStatus = statusCell.textContent.trim();

            // Update the select options based on current status
            const statusSelect = document.getElementById('facilityStatus');
            statusSelect.innerHTML = ''; // Clear existing options

            if (currentStatus === 'Maintenance') {
                statusSelect.innerHTML = `
            <option value="" disabled selected>Select Status</option>
            <option value="clean">Clean</option>
        `;
            } else if (currentStatus === 'Clean') {
                statusSelect.innerHTML = `
            <option value="" disabled selected>Select Status</option>
            <option value="maintenance">Maintenance</option>
        `;
            } else if (currentStatus === 'Dirty') {  // Add this condition
                statusSelect.innerHTML = `
            <option value="" disabled selected>Select Status</option>
            <option value="clean">Clean</option>
            <option value="maintenance">Maintenance</option>
        `;
            } else {
                statusSelect.innerHTML = `
            <option value="" disabled selected>Select Status</option>
            <option value="clean">Clean</option>
            <option value="maintenance">Maintenance</option>
        `;
            }
        }

        function closeUpdateModal() {
            var modal = document.getElementById('updateModal');
            modal.style.display = 'none';
        }

        function updateFacilityStatus() {
            const status = document.getElementById('facilityStatus').value;
            if (!status) {
                alert('Please select a status');
                return;
            }

            closeUpdateModal();

            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to update the facility status.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, update it!',
                cancelButtonText: 'No, cancel!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Fetch request to update the room status
                    fetch('update_facility_status.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'facilityId=' + currentFacilityId + '&status=' + status
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // ... existing code ...
                                Swal.fire({
                                    title: 'Success!',
                                    text: 'Facility status updated successfully.',
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                // Replace alert with SweetAlert
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Error updating facility status: ' + data.error,
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Error updating facility status');
                        });
                } else {
                    // Reopen the modal if the user cancels
                    openModal(currentFacilityId);
                }
            });
        }

        // Update the button click handlers
        document.getElementById('markClean').onclick = () => updateFacilityStatus('clean');
        document.getElementById('markMaintenance').onclick = () => updateFacilityStatus('maintenance');

    </script>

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
            fetch('view_room_status.php?id=' + roomId)
                .then(response => response.json())
                .then(data => {
                    const detailsContainer = document.getElementById('galleryRoomDetails');
                    detailsContainer.innerHTML = `
                <h3>Room ${data.roomnumber}</h3>
                <p><i class='bx bx-building-house'></i> Type: ${data.roomtype}</p>
                <p><i class='bx bx-user'></i> Capacity: ${data.roomcapacity}</p>
                <p><i class='bx bx-money'></i> Price: ${data.roomprice}</p>
                <p><i class='bx bx-bed'></i> Bed Type: ${data.bedtype}</p>
            `;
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
        function updateSliderPosition() {
            const wrapper = document.querySelector('.slides-wrapper');
            if (!wrapper) return;

            wrapper.style.transform = `translateX(-${window.currentSlide * 100}%)`;

            // Update dots
            const dots = document.getElementsByClassName('dot');
            Array.from(dots).forEach((dot, index) => {
                dot.classList.toggle('active', index === window.currentSlide);
            });

            // Update counter
            updateImageCounter();
        }
        function changeSlide(direction) {
            if (window.totalSlides <= 1) return;
            window.currentSlide = (window.currentSlide + direction + window.totalSlides) % window.totalSlides;
            updateSliderPosition();
        }
    </script>

</body>
<style>
    .tooltip-action {
        position: relative;
        text-decoration: none;
    }

    .tooltip-action:before {
        content: attr(data-tooltip);
        position: absolute;
        top: -180%;
        left: 50%;
        transform: translateX(-60%);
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

    .tooltip-action:after {
        content: '';
        position: absolute;
        top: -180%;
        left: 50%;
        transform: translateX(-60%);
        border: 5px solid transparent;
        border-top-color: #333;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }

    .tooltip-action:hover:before,
    .tooltip-action:hover:after {
        visibility: visible;
        opacity: 1;
    }

    /* For disabled links */
    .tooltip-action[style*="pointer-events: none"]:before,
    .tooltip-action[style*="pointer-events: none"]:after {
        display: none;
    }

    .tooltip {
        position: relative;
        text-decoration: none;
    }

    .tooltip:before {
        content: attr(data-tooltip);
        position: absolute;
        top: -180%;
        transform: translateX(-80%);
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

    .tooltip:after {
        content: '';
        position: absolute;
        top: -180%;
        transform: translateX(-80%);
        border: 5px solid transparent;
        border-top-color: #333;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }

    .tooltip:hover:before,
    .tooltip:hover:after {
        visibility: visible;
        opacity: 1;
    }

    /* For disabled links */
    .tooltip[style*="pointer-events: none"]:before,
    .tooltip[style*="pointer-events: none"]:after {
        display: none;
    }

    .image-container-view {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .slides-wrapper {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        transition: transform 0.3s ease-in-out;
    }

    .slide-image {
        min-width: 100%;
        height: 100%;
        object-fit: cover;
        /*flex-shrink: 0;*/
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
        z-index: 2;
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
        margin-left: 16%;
        margin-bottom: 15px;
    }

    th {
        text-align: center;
        background-color: #dddddd;
        padding: 17px;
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
        overflow-x: auto;
        white-space: nowrap;
        padding-top: 15px;
    }

    .box-container-title {
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }

    #bookingTable td {
        font-size: 15px;
        padding: 17px;
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4);
    }

    .view-booking {
        max-width: 800px !important;
        border-radius: 12px;
        padding: 24px !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        position: relative;
        top: -200px;
    }

    .booking-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eee;
        flex-direction: column;
    }

    .booking-header h2 {
        color: #1c2531;
        font-size: 24px;
        margin: 0;
    }

    .booking-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    .booking-column {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .booking-detail {
        background: #f8f9fa;
        padding: 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .booking-detail:hover {
        background: #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transform: translateY(-2px);
    }

    .booking-detail label {
        display: block;
        color: #6c757d;
        font-size: 13px;
        margin-bottom: 4px;
        font-weight: 500;
    }

    .booking-detail span {
        display: block;
        color: #1c2531;
        font-size: 15px;
        font-weight: 500;
    }

    .booking-detail.expandable {
        cursor: pointer;
        transition: all 0.3s ease;
        grid-column: 1 / -1;
    }

    .booking-detail.expandable:hover {
        background: #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transform: translateY(-2px);
    }

    .status-select-container {
        margin-top: 20px;
    }

    .status-select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .update-btn {
        width: 100%;
        padding: 10px;
        background-color: #1c2531;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .update-btn:hover {
        background-color: #0175FE;
    }

    .pagination-controls {
        display: flex;
        justify-content: end;
        align-items: center;
        gap: 15px;
        margin: 20px 0;
        padding: 10px;
    }

    .pagination-controls button {
        padding: 8px 15px;
        border: none;
        border-radius: 4px;
        background-color: #1c2531;
        color: white;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .pagination-controls button:hover:not(:disabled) {
        background-color: #0175FE;
    }

    .pagination-controls button:disabled {
        background-color: #ccc;
        cursor: not-allowed;
    }

    .pagination-controls #pageInfo {
        font-size: 14px;
        color: #666;
    }

    .room-description {
        margin-top: 24px;
        padding: 16px;
        background-color: #f8f9fa;
        border-radius: 8px;
    }

    .room-description p {
        margin: 0;
        color: #6c757d;
        font-size: 14px;
    }

    .photo-container {
        position: relative;
        cursor: pointer;
    }

    .photo-count {
        position: absolute;
        bottom: 10px;
        right: 10px;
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
        .booking-grid {
            grid-template-columns: 1fr;
        }

        .view-booking {
            margin: 16px;
            padding: 16px !important;
        }
    }
</style>

</html>