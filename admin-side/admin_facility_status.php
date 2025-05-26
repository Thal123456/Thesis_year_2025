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

$today = date('Y-m-d');
$update_sql = "
    UPDATE add_facility_management
    SET status = 'occupied'
    WHERE status = 'checkin'
";
$stmt = $conn->prepare($update_sql);
$stmt->execute();
$stmt->close();
?>

<?php include 'admin-includes/admin_head.php'; ?>
<title> Facility Status | Hostel Management </title>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Facility Status Monitoring</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                This section allows you to change the availability status of specific facilities.
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="admin_facility_management.php" style="color: #0175FE">Facility</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Facility Status</span>
                </div>
            </div>

            <div class="box-info-container">
                <div class="horizontal-box" style="width: 100%;">
                    <table id="bookingTable">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Facility Name</th>
                                <th>Type</th>
                                <th>Max Occupancy</th>
                                <th>Price</th>
                                <th>Area Size</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "
                            SELECT 
                                fm.add_facility_id,
                                fm.photos,
                                fm.facilityname, 
                                fm.facilitytype,
                                fm.facilitycapacity, 
                                fm.facilityprice,
                                fm.areasize,
                                fm.status AS facility_management_status,
                                MAX(fr.status) AS reservation_status,
                                CASE
                                    WHEN EXISTS (
                                        SELECT 1
                                        FROM facility_reservation fr2
                                        WHERE fr2.facilityname = fm.facilityname
                                        AND fr2.status = 'checkout'
                                    ) THEN 'dirty'
                                            ELSE NULL
                                END as facility_status
                            FROM
                                add_facility_management fm
                            LEFT JOIN
                                facility_reservation fr ON fm.facilityname = fr.facilityname
                                AND fr.status IN ('checkin', 'occupied')
                            GROUP BY
                                fm.facilityname, fm.photos, fm.facilitytype, fm.facilitycapacity, fm.facilityprice, fm.areasize, fm.status 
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
                                    $fullImagePath = '../addfacility/' . htmlspecialchars($firstPhoto);

                                    // Prepare photos for data attribute
                                    $photosJson = htmlspecialchars(json_encode($photoArray), ENT_QUOTES, 'UTF-8');

                                    if (file_exists($fullImagePath) && $firstPhoto) {
                                        echo "<td>
                                            <div class='photo-container' onclick='openGalleryModal(" . $photosJson . ", " . htmlspecialchars($row['add_facility_id']) . ")'>
                                                <img src='{$fullImagePath}' alt='Facility Image' style='height: 150px; width: 100%; cursor: pointer;' 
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
                                    echo "<td>" . htmlspecialchars($row['facilityprice']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['areasize']) . "</td>";

                                    if ($row['facility_management_status'] == 'Maintenance') {
                                        $statusColor = '#FF0000';
                                        $statusText = 'Maintenance';
                                        $isOccupied = true;
                                    } elseif (isset($row['reservation_status']) && $row['reservation_status'] == 'checkin') {
                                        $statusColor = '#F66E09';
                                        $statusText = 'Occupied';
                                        $isOccupied = true;
                                    } elseif ($row['facility_status'] == 'dirty') {
                                        $statusColor = '#808080';
                                        $statusText = 'Not Available';
                                        $isOccupied = true;
                                    } else {
                                        $statusColor = '#00A21A';
                                        $statusText = 'Available';
                                        $isOccupied = false;
                                    }

                                    echo "<td style='color: $statusColor;'><strong>$statusText</strong></td>";
                                    echo "<td>";
                                    if ($row['facility_management_status'] == 'Maintenance') {
                                        echo "<span class = 'tooltip-action' data-tooltip='Not Available' style=' white-space: nowrap; background: #FF0000; color: white; font-size: 14px; padding: 10px 20px; border-radius: 20px; text-decoration: none;'>Out of Order</span>";
                                    } else {
                                        echo "<a href='facility_fetch.php?facilityname=" . htmlspecialchars($row['facilityname']) . "&facilitytype=" . urlencode(htmlspecialchars($row['facilitytype'])) . "' class = '"
                                            . (!$isOccupied ? 'tooltip-action' : '') . "'" . (!$isOccupied ? 'data-tooltip="Available for Booking"' : '') . "style='background: " . ($isOccupied ? '#ccc' : '#01968F') . "; color: "
                                            . ($isOccupied ? '#666' : 'white') . "; font-size: 14px; white-space: nowrap; padding: 10px 20px; border-radius: 20px; text-decoration: none; pointer-events: " . ($isOccupied ? 'none' : 'auto') . ";'>" .
                                            ($statusText == 'Not Available' ? 'On Cleaning' : ($isOccupied ? 'Fully Booked' : 'Book Now')) . "</a>";
                                    }
                                    echo "</td>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>No bookings found</td></tr>";
                            }

                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                    <div id="noResults">No results found</div>
                </div>
            </div>
            <div class="pagination-controls">
                <button id="prevPage" onclick="changePage(-1)">Previous</button>
                <span id="pageInfo">Page <span id="currentPage">1</span> of <span id="totalPages">1</span></span>
                <button id="nextPage" onclick="changePage(1)">Next</button>
            </div>
        </main>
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

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>
    <script src="assets/js/roombooking.js"></script>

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
        let currentImageIndex = 0;
        let galleryImages = [];

        function openGalleryModal(photos, facilityId) {
            const modal = document.getElementById('galleryModal');
            const mainImage = document.getElementById('mainImage');
            const thumbnailContainer = document.getElementById('thumbnailContainer');

            // Reset and store images array
            currentImageIndex = 0;
            galleryImages = photos.map(photo => '../addfacility/' + photo.trim());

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

            // Fetch and display facility details
            fetch('view_facility_status.php?id=' + facilityId)
                .then(response => response.json())
                .then(data => {
                    const detailsContainer = document.getElementById('galleryFacilityDetails');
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
                    console.error('Error:', error);
                    const detailsContainer = document.getElementById('galleryFacilityDetails');
                    if (detailsContainer) {
                        detailsContainer.innerHTML = '<p class="error-message">Error loading facility details</p>';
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
</body>
<style>
    .tooltip-action {
        position: relative;
        text-decoration: none;
    }

    .tooltip-action:before {
        content: attr(data-tooltip);
        position: absolute;
        top: -100%;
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

    .tooltip-action:after {
        content: '';
        position: absolute;
        top: -100%;
        left: 50%;
        transform: translateX(-50%);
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

    #bookingTable td {
        font-size: 15px;
        white-space: nowrap;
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
</style>

</html>