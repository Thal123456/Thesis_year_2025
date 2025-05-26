<?php
include '../php/connection.php';

// Get user information
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT fullname, permission, profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($full_name, $permission, $profile);
$stmt->fetch();

// Set the path for the profile picture
$profile_picture_path = '../profile/' . $profile;


?>

<section class="content">
    <nav>
        <div class="menu-btn">
            <i class="fa-solid fa-bars toggle-sidebar"></i>
        </div>
        <form method="GET">
            <div class="form-group" style="margin-top: 8px;">
                <input type="text" name="query" placeholder="Search" required>
                <button type="submit" class="search-btn" style="border: none; background-color: transparent;">
                    <i style="cursor:pointer;" class="fa-solid fa-magnifying-glass icon"></i>
                </button>
            </div>
        </form>
        <!--<i class="fa-solid fa-sun fa-lg" id="sun-icon"></i>-->

        <!-- Notification bell dropdown -->
        <div class="notification-bell" onclick="toggleDropdown(event)">
            <?php
            include 'php/connection.php';
            // SQL query to fetch student data
            $sql = "SELECT name, caption, created_at, date FROM notification_tbl ORDER BY notification_id DESC";
            $result = $conn->query($sql);
            $notificationCount = $result->num_rows; // Count of notifications
            
            // Determine icon color based on notification count
            $iconColor = ($notificationCount > 0) ? '#FFD700' : '#ffffff'; // Yellow if notifications exist, white otherwise
            ?>
            <i class="fa-solid fa-bell" id="bellIcon"
                style="color: <?= ($notificationCount > 0) ? '#FFD700' : '#ffffff'; ?>;"></i>
            <div class="notification-count" id="notificationCount">
                <?= $notificationCount; ?>
            </div>
            <div class="dropdown" id="dropdownMenu">
                <div class="media-header">
                    <h5>Notification</h5>
                    <span class="see"><a href="messages.php">See all</a></span>
                </div>
                <?php
                if ($notificationCount > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="notification-message">';
                        echo '<a href="#">';
                        echo '<div class="media">';
                        echo '<div class="media-body">';
                        echo '<p class="name-account">' . htmlspecialchars($row['name']) . '</p>';
                        echo '<span class="info-account">' . htmlspecialchars($row['caption']) . '</span><br>';
                        echo '<span class="info-account">' . htmlspecialchars($row['created_at']) . '</span><br>';
                        echo '<span class="info-account">' . htmlspecialchars($row['date']) . '</span><br>';

                        echo '</div>';
                        echo '<i class="fa-solid fa-ellipsis-vertical"></i>';
                        echo '</div>';
                        echo '</a>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="notification-message">No notifications found.</div>';
                }

                ?>
            </div>
        </div>

        <span class="divider"></span>
        <div class="profile">
            <div class="profile-container">
                <img src="<?php echo htmlspecialchars($profile_picture_path); ?>" alt="Profile Picture"
                    style="width: 40px; height: 40.29px; border-radius: 50%;">
                <div class="user-info">
                    <span id="acc-icon"><?php echo htmlspecialchars($full_name); ?></span><br>
                    <span id="acc-icon"><?php echo htmlspecialchars($permission); ?></span>
                </div>
                <i class="fa-solid fa-sort-down" id="down-icon"></i>
            </div>
            <ul class="profile-link">
                <li><a href="../website/homepage.php"><i class="fa-solid fa-globe"></i>Go to Website</a></li>
                <li><a href="settings_view_profile.php"><i class="fa-solid fa-user"></i>My Profile</a></li>
                <li><a href="admin_account.php"><i class="fa-solid fa-gear"></i>Account Details</a></li>
                <li><a href="../logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</a></li>
            </ul>
        </div>
    </nav>
</section>

<?php
if (isset($_GET['query'])) {
    // Sanitize the input to prevent XSS
    $query = htmlspecialchars(trim($_GET['query']));

    // Define all keyword arrays
    $dashboardKeywords = ['dashboard', 'stats', 'overview'];
    $roomBookingKeywords = ['room booking', 'in house', 'in-house'];
    $facilityBookingKeywords = ['facility booking', 'facility-booking'];
    $roomRetrieveKeywords = ['room retrieve', 'room-retrieve'];
    $facilityRetrieveKeywords = ['facility retrieve', 'facility-retrieve'];
    $ReservationRoomKeywords = ['reservation', 'reservation-room', 'room-reservation', 'room reservation', 'reservation room'];
    $ReservationFacilityKeywords = ['facility reservation', 'reservation-facility', 'facility-reservation', 'reserve facility'];
    $RoomManagementKeywords = ['room management', 'manage rooms', 'room-management'];
    $RoomDetailsKeywords = ['room details', 'room-details', 'room info', 'room information'];
    $RoomStatusKeywords = ['room status', 'status', 'room-status', 'availability'];
    $FacilityManagementKeywords = ['facility management', 'manage facility', 'facility-management', 'manage facilities'];
    $FacilityDetailsKeywords = ['facility details', 'facility-details', 'facility info', 'facility information'];
    $FacilityStatusKeywords = ['facility status', 'facility-status', 'facility availability'];
    $ReservationRequestKeywords = ['reservation request', 'request reservation', 'book request', 'booking request', 'confirmed', 'Confirmed'];
    $PendingRoomKeywords = ['pending', 'pending room', 'Pending', 'Pending Room', 'pending room booking', 'Pending Room Booking'];

    // Define redirect configurations
    $redirectConfigs = [
        [
            'keywords' => $dashboardKeywords,
            'page' => 'admin_dashboard.php',
            'message' => 'Redirecting to Dashboard...'
        ],
        [
            'keywords' => $roomBookingKeywords,
            'page' => 'admin_roombooking.php',
            'message' => 'Redirecting to Room Booking Management...'
        ],
        [
            'keywords' => $facilityBookingKeywords,
            'page' => 'admin_facilitybooking.php',
            'message' => 'Redirecting to Facility Booking Management...'
        ],
        [
            'keywords' => $roomRetrieveKeywords,
            'page' => 'admin_room_retrieve.php',
            'message' => 'Redirecting to Room Retrieve Management...'
        ],
        [
            'keywords' => $facilityRetrieveKeywords,
            'page' => 'admin_facility_retrieve.php',
            'message' => 'Redirecting to Facility Retrieve Management...'
        ],
        [
            'keywords' => $ReservationRoomKeywords,
            'page' => 'admin_reservation_room.php',
            'message' => 'Redirecting to Reservation Room...'
        ],
        [
            'keywords' => $ReservationFacilityKeywords,
            'page' => 'admin_reservation_facility.php',
            'message' => 'Redirecting to Facility Reservation...'
        ],
        [
            'keywords' => $RoomManagementKeywords,
            'page' => 'admin_room_management.php',
            'message' => 'Redirecting to Room Management...'
        ],
        [
            'keywords' => $RoomDetailsKeywords,
            'page' => 'admin_room_details.php',
            'message' => 'Redirecting to Room Details...'
        ],
        [
            'keywords' => $RoomStatusKeywords,
            'page' => 'admin_room_status.php',
            'message' => 'Redirecting to Room Status...'
        ],
        // New configurations
        [
            'keywords' => $FacilityManagementKeywords,
            'page' => 'admin_facility_management.php',
            'message' => 'Redirecting to Facility Management...'
        ],
        [
            'keywords' => $FacilityDetailsKeywords,
            'page' => 'admin_facility_detail.php',
            'message' => 'Redirecting to Facility Details...'
        ],
        [
            'keywords' => $FacilityStatusKeywords,
            'page' => 'admin_facility_status.php',
            'message' => 'Redirecting to Facility Status...'
        ],
        [
            'keywords' => $ReservationRequestKeywords,
            'page' => 'admin_confirmed_request.php',
            'message' => 'Redirecting to Reservation Requests...'
        ],
        [
            'keywords' => $PendingRoomKeywords,
            'page' => 'admin_room_request.php',
            'message' => 'Redirecting to Pending Room Booking...'
        ]
    ];

    $found = false;

    // Process each configuration
    foreach ($redirectConfigs as $config) {
        foreach ($config['keywords'] as $keyword) {
            if (stripos($query, $keyword) !== false) {
                $found = true;
                echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Found!',
                        text: '{$config['message']}',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '{$config['page']}?search=" . urlencode($query) . "';
                    });
                </script>";
                break 2;
            }
        }
    }

    // Handle no results found
    if (!$found) {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'info',
                title: 'No Results Found',
                text: 'No matching results found for: " . $query . "',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.history.back();
                }
            });
        </script>";
    }
}
?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Retrieve state from local storage
        const savedNotificationCount = localStorage.getItem('notificationCount');
        const savedBellColor = localStorage.getItem('bellColor');

        const notificationCountElement = document.getElementById('notificationCount');
        const bellIcon = document.getElementById('bellIcon');

        // Update notification count and icon color if saved in local storage
        if (savedNotificationCount !== null) {
            notificationCountElement.textContent = savedNotificationCount;
        }

        if (savedBellColor === 'white') {
            bellIcon.style.color = '#ffffff'; // Set icon color to white
        }

        // Reset notification count on page load if previously set to 0
        if (savedNotificationCount === '0') {
            notificationCountElement.textContent = '0';
        }
    });

    function toggleDropdown(event) {
        event.stopPropagation(); // Prevent click from bubbling up
        const dropdown = document.getElementById('dropdownMenu');
        const notificationCountElement = document.getElementById('notificationCount');
        const bellIcon = document.getElementById('bellIcon');

        dropdown.classList.toggle('active');

        // Change icon color and reset notification count
        if (dropdown.classList.contains('active')) {
            bellIcon.style.color = '#ffffff'; // Set icon color to white
            notificationCountElement.textContent = '0'; // Reset notification count to 0

            // Save changes to local storage
            localStorage.setItem('notificationCount', '0');
            localStorage.setItem('bellColor', 'white');
        } else {
            bellIcon.style.color = '#ffffff'; // Reset icon color if needed
        }
    }

    // Close dropdown when clicking outside
    window.onclick = function (event) {
        const dropdown = document.getElementById('dropdownMenu');
        if (!event.target.closest('.notification-bell') && dropdown.classList.contains('active')) {
            dropdown.classList.remove('active');
        }
    };
</script>

<script>
    const sortDownIcon = document.querySelector('nav .profile-container');
    const dropdownProfile = document.querySelector('nav .profile-link');

    sortDownIcon.addEventListener('click', function (e) {
        e.stopPropagation(); // Prevent the click from bubbling up to the window
        dropdownProfile.classList.toggle('show');
    });

    window.addEventListener('click', function (e) {
        if (!dropdownProfile.contains(e.target) && !sortDownIcon.contains(e.target)) {
            if (dropdownProfile.classList.contains('show')) {
                dropdownProfile.classList.remove('show');
            }
        }
    });

    var icon = document.getElementById("sun-icon");

    icon.onclick = function () {
        document.body.classList.toggle("light-theme");
        if (document.body.classList.contains("light-theme")) {
            icon.className = "fa-solid fa-moon fa-lg";
            icon.style.color = "black";
        } else {
            icon.className = "fa-solid fa-sun fa-lg";
            icon.style.color = "#ffffff";
        }
    };
</script>
<style>
    :root {
        --primary-color: #1c2531;
        --secondary-color: white;
    }

    .light-theme {
        --primary-color: white;
        --secondary-color: black;
    }

    a {
        text-decoration: none;
    }

    li {
        list-style: none;
    }

    .content {
        position: relative;
        width: calc(100% - 250px);
        left: 250px;
        transition: all .3s ease;
    }

    .sidebar.active+.content {
        width: calc(100% - 60px);
        left: 60px;
    }

    .content .menu-btn i:hover {
        color: #f0b402;
    }

    nav {
        position: sticky;
        background-color: var(--primary-color);
        height: 64px;
        padding: 0 30px 0 50px;
        display: flex;
        align-items: center;
        grid-gap: 28px;
        z-index: 888;
        transition: 0.5s ease;
    }

    nav .fa-bars {
        font-size: 18px;
        cursor: pointer;
        color: white;
        margin-left: 12px;
        color: var(--secondary-color);
    }

    .notification-list {
        max-height: 200px;
        overflow-y: auto;
    }

    nav form {
        max-width: 400px;
        width: 100%;
        margin-top: 10px;
        margin-right: auto;
        margin-left: 30px;
    }

    nav .form-group {
        position: relative;
    }

    nav .form-group input {
        width: 100%;
        background-color: white;
        border-radius: 5px;
        border: 1px solid var(--secondary-color);
        /* Corrected border property */
        outline: none;
        padding: 10px 36px 10px 16px;
        transition: all 0.3s ease;
    }

    nav .form-group input:focus {
        box-shadow: 0 0 0 1px black, 0 0 0 4px white;
    }

    nav .form-group .icon {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        right: 16px;
    }

    nav .nav-link {
        position: relative;
    }

    nav .nav-link .icon {
        font-size: 18px;
        color: white;
    }

    nav .nav-link .badge {
        position: absolute;
        top: -12px;
        right: -12px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid white;
        background-color: red;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 10px;
        font-weight: 700;
    }

    nav .divider {
        width: 1px;
        background-color: grey;
        height: 12px;
        display: block;
    }

    nav .profile {
        position: relative;
    }

    nav .profile img {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        cursor: pointer;
    }

    nav .profile .profile-link {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        background-color: white;

        box-shadow: 4px 4px 16px rgba(0, 0, 0, .1);
        border-radius: 10px;
        width: 200px;
        opacity: 0;
        pointer-events: none;
        transition: all .3s ease;

    }

    nav .profile .profile-link.show {
        opacity: 1;
        pointer-events: visible;
        top: 100%;

    }

    nav .profile .profile-link a {
        padding: 15px 16px;
        display: flex;
        grid-gap: 10px;
        font-size: 14px;
        color: black;
        align-items: center;
        transition: all .3s ease;
    }

    nav .profile .profile-link a:hover {
        background-color: lightgray;

    }

    .profile-link li {
        border-bottom: 2px solid #73737352;
        /* Add a bottom border to each li */
    }

    .profile-link li:last-child {
        border-bottom: none;
        /* Remove the border from the last li */
    }

    #sun-icon {
        cursor: pointer;
        color: var(--secondary-color);
    }

    #mes-icon {
        cursor: pointer;
        color: var(--secondary-color);
    }

    #acc-icon {
        cursor: pointer;
        color: var(--secondary-color);
    }

    #down-icon {
        cursor: pointer;
        color: var(--secondary-color);
    }

    .profile {
        display: flex;
        align-items: center;
    }

    .profile .profile-container {
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .user-info {
        font-size: 12px;
        margin-left: 10px;
        color: white;
        letter-spacing: 0.5px;
    }

    .fa-sort-down {
        margin-left: 15px;
        color: white;
        font-size: 13px;
    }

    /*** Notification Bell */
    .notification-bell {
        position: relative;
        cursor: pointer;
        font-size: 20px;
        /* Size of the bell icon */
    }


    .notification-count {
        position: absolute;
        top: -10px;
        right: -10px;
        background-color: red;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 12px;
    }

    .dropdown {
        display: none;
        position: absolute;
        top: 35px;
        /* Adjust based on your needs */
        right: 1px;
        background-color: white;
        border: 1px solid #ccc;
        border-radius: 5px;
        width: 350px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        z-index: 10;
        font-size: 12px;
        padding: 15px 10px;
        cursor: default;
        max-height: 363.8px;
        overflow-y: auto;
    }

    .dropdown.active {
        display: block;
    }

    .dropdown-item {
        padding: 10px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
    }

    .dropdown-item:hover {
        background-color: #f0f0f0;
    }

    .media {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 10px;
        transition: 0.3s;
        border-radius: 5px;
        border-bottom: 1px solid grey;
        margin-top: 15px;
        height: 84.44px;
        max-height: 84.44px;
    }

    .media:hover {
        background-color: #eaeaea;
    }

    .media-body .name-account {
        text-decoration: none;
        color: #454545;
        font-weight: bold;
        margin-right: 3px;
        font-size: 14px;
        margin-bottom: 3px;
    }

    .media-body .info-account {
        text-decoration: none;
        color: #454545;
        white-space: nowrap;
    }

    .media-header {
        display: flex;
        align-items: center;
        padding: 0 10px 7px 10px;
        border-bottom: 1px solid grey;
        margin-bottom: 5px;
        justify-content: space-between;
        cursor: default;
    }

    .media-header h5 {
        font-size: 15px;

    }

    .see {
        color: blue;
        cursor: pointer;
    }

    .fa-ellipsis-vertical {
        font-size: 20px;
        color: #454545;
    }

    #dropdownMenu::-webkit-scrollbar {
        width: 10px;
    }

    #dropdownMenu::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    #dropdownMenu::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    #dropdownMenu {
        scrollbar-width: thin;
        scroll-padding-top: 9rem;
        scroll-behavior: smooth;
    }
</style>