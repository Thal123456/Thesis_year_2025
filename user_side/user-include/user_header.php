<?php
include '../php/connection.php';

// Get user information
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT email, fullname, permission, profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($email, $full_name, $permission, $profile);
$stmt->fetch();

// Set the path for the profile picture
$profile_picture_path = '../profile/' . $profile;

?>

<section class="content active">
    <nav>
        <div class="menu-btn">
            <i class="fa-solid fa-bars toggle-sidebar"></i>
        </div>
        <form method="GET">
            <div class="form-group">
                <input type="text" name="query" placeholder="Search" required>
                <button type="submit" class="search-btn" style="border: none; background-color: transparent;">
                    <i class="fa-solid fa-magnifying-glass icon"></i>
                </button>
            </div>
        </form>
        <!--<i class="fa-solid fa-sun fa-lg" id="sun-icon"></i>-->

        <!-- Notification bell dropdown -->
        <div class="notification-bell" onclick="toggleDropdown(event)">
            🔔 <!-- Bell icon -->
            <?php
            include '../php/connection.php';
            $sql = "SELECT email, caption, created_at, date FROM user_notification_tbl WHERE email='$email' ORDER BY user_notif_id DESC";
            $result = $conn->query($sql);
            $notificationCount = $result->num_rows; // Count of notifications
            
            // Determine icon color based on notification count
            $iconColor = ($notificationCount > 0) ? '#FFD700' : '#ffffff'; // Yellow if notifications exist, white otherwise
            ?>
            <div class="notification-count" id="notificationCount">
                <?= $notificationCount; ?>
            </div>
            <div class="dropdown" id="dropdownMenu">
                <div class="media-header">
                    <h5>Notification</h5>
                </div>
                <?php
                if ($notificationCount > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="notification-message">';
                        echo '<a href="#">';
                        echo '<div class="media">';
                        echo '<div class="media-body">';
                        echo '<p class="name-account">Administration</p>';
                        echo '<span class="info-account">' . htmlspecialchars($row['caption']) . '</span><br>';
                        echo '<span class="info-account">' . htmlspecialchars($row['created_at']) . '</span><br>';
                        echo '<span class="info-account">' . htmlspecialchars($row['date']) . '</span><br>';
                        echo '</div>';
                        echo '</div>';
                        echo '</a>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="notification-message">No notifications found.</div>';
                }
                ?>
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
                    <li><a href="user_profile.php" id="profileLink"><i class="fa-solid fa-user"></i>My Profile</a></li>
                    <li><a href="user_account.php" id="profileLink_2"><i class="fa-solid fa-gear"></i>Account
                            Settings</a>
                    </li>
                    <li><a href="../logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
</section>

<?php
if (isset($_GET['query'])) {
    // Sanitize the input to prevent XSS
    $query = htmlspecialchars(trim($_GET['query']));

    // Define keywords for redirection
    $dashboardKeywords = ['dashboard', 'stats', 'overview'];
    $manageKeywords = ['manage', 'manage booking', 'Manage Booking', 'manage-booking', 'managebooking'];
    $settingsKeywords = ['settings', 'setting', 'Settings', 'Setting'];
    $faqsKeywords = ['faqs', 'FAQS', 'FAQs', 'frequently'];
    $viewprofileKeywords = ['view', 'profile', 'view profile', 'View Profile'];
    $accountsettingsKeywords = ['account', 'Account', 'account settings', 'Account Settings'];
    $transactionhistoryKeywords = ['transaction history', 'Transaction', 'transaction', 'History', 'history', 'Transaction History'];

    $found = false;

    // Check dashboard keywords
    foreach ($dashboardKeywords as $keyword) {
        if (stripos($query, $keyword) !== false) {
            $found = true;
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Found!',
                    text: 'Redirecting to Dashboard...',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = 'user_dashboard.php?search=" . urlencode($query) . "';
                });
            </script>";
            break;
        }
    }

    // Check manage keywords
    if (!$found) {
        foreach ($manageKeywords as $keyword) {
            if (stripos($query, $keyword) !== false) {
                $found = true;
                echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Found!',
                        text: 'Redirecting to Manage Booking...',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'managebooking.php?search=" . urlencode($query) . "';
                    });
                </script>";
                break;
            }
        }
    }

    foreach ($settingsKeywords as $keyword) {
        if (stripos($query, $keyword) !== false) {
            $found = true;
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Found!',
                    text: 'Redirecting to Settings...',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = 'user_profile.php?search=" . urlencode($query) . "';
                });
            </script>";
            break;
        }
    }

    foreach ($faqsKeywords as $keyword) {
        if (stripos($query, $keyword) !== false) {
            $found = true;
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Found!',
                    text: 'Redirecting to Frequently Asked Questions...',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = 'userhelp.php?search=" . urlencode($query) . "';
                });
            </script>";
            break;
        }
    }

    foreach ($viewprofileKeywords as $keyword) {
        if (stripos($query, $keyword) !== false) {
            $found = true;
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Found!',
                    text: 'Redirecting to View Profile...',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = 'user_profile.php?search=" . urlencode($query) . "';
                });
            </script>";
            break;
        }
    }

    foreach ($accountsettingsKeywords as $keyword) {
        if (stripos($query, $keyword) !== false) {
            $found = true;
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Found!',
                    text: 'Redirecting to Account Settings...',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = 'user_account.php?search=" . urlencode($query) . "';
                });
            </script>";
            break;
        }
    }

    foreach ($transactionhistoryKeywords as $keyword) {
        if (stripos($query, $keyword) !== false) {
            $found = true;
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Found!',
                    text: 'Redirecting to Transaction History...',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = 'user_history.php?search=" . urlencode($query) . "';
                });
            </script>";
            break;
        }
    }

    // If no matches found, show SweetAlert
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
    document.getElementById('profileLink').addEventListener('click', function (event) {
        // Prevent any default behavior that might affect the dropdown
        event.stopPropagation();
    });

    document.getElementById('profileLink_2').addEventListener('click', function (event) {
        // Prevent any default behavior that might affect the dropdown
        event.stopPropagation();
    });
</script>
<script>
    function toggleDropdown(event) {
        event.stopPropagation(); // Prevent click from bubbling up
        const dropdown = document.getElementById('dropdownMenu');
        dropdown.classList.toggle('active');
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
        display: flex;
        align-items: center;
    }

    nav .form-group input {
        width: 80%;
        background-color: white;
        border-radius: 5px;
        border: 1px solid var(--secondary-color);
        outline: none;
        padding: 10px 36px 10px 16px;
        transition: all 0.3s ease;
        margin-bottom: 13px;
        display: flex;
        position: relative;
        left: 20%;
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
        margin-left: 15px;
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
        display: flex;
        align-items: center;
        gap: 15px;
    }


    .notification-count {
        position: absolute;
        background-color: red;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 12px;
        left: 15px;
        bottom: 20px;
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
        margin-top: 10px;
    }

    .media:hover {
        background-color: #eaeaea;
    }

    .media-body .name-account {
        text-decoration: none;
        color: #454545;
        font-weight: bold;
        margin-right: 3px;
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
        font-size: 15px;
        color: #454545;
    }



    @media (max-width: 425px) {
        .user-info {
            display: none;
        }

        nav .form-group input {
            display: none;
        }

        nav .form-group i {
            display: none;
        }

        nav {
            background-color: var(--primary-color);
            height: 64px;
            padding: 0 30px 0 50px;
            display: flex;
            align-items: center;
            grid-gap: 28px;
            z-index: 888;
            transition: 0.5s ease;
            position: relative;
            right: 36%;
            width: 422px;
        }
    }
</style>