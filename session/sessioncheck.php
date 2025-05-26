<?php

if (isset($_SESSION['email']) && isset($_SESSION['permission'])) {
    // Check current URL path
    $current_path = $_SERVER['PHP_SELF'];

    // Define allowed paths for each permission level
    $allowed_paths = [
        'User' => ['/website/', '/user_side/'],
        'admin' => ['/admin-side/'],
        'Super Admin' => [
            '/dashboard.php',
            '/roombooking.php',
            '/facilitybooking.php',
            '/room_retrieve.php',
            '/facility_retrieve.php',
            '/reservation_room.php',
            '/reservation_facility.php',
            '/room_management.php',
            '/room_complete_details.php',
            '/room_details.php',
            '/room_status.php',
            '/facility_management.php',
            '/Facility_complete_details.php',
            '/facility_detail.php',
            '/facility_status.php',
            '/room_fetch.php',
            '/confirmed_request.php',
            '/room_request.php',
            '/update_room_user.php',
            '/facility_request.php',
            '/update_facility_user.php',
            '/guest_confirmation.php',
            '/transaction_history.php',
            '/transaction_facility.php',
            '/nightaudit.php',
            '/section_1.php',
            '/section_2.php',
            '/section_3.php',
            '/section_4.php',
            '/section_5.php',
            '/section_6.php',
            '/section_7.php',
            '/section_8.php',
            '/section_9.php',
            '/manage_feedback.php',
            '/manage_verification.php',
            '/settings_view_profile.php',
            '/superadmin_account.php',
            '/superadmin_verify.php',
            '/superadmin_newpassword.php',
            '/userregister.php',
            '/auditlog.php',
            '/room_in_house.php',
            '/room_decline.php',
            '/room_cancel.php',
            '/facility_cancel.php',
            '/facility_decline.php',
            '/cancel.php',
            '/facility_cancel_list.php',
            '/facility_in_house.php'
        ],
        'House_Keeping' => ['/housekeep-side/']
    ];

    $current_permission = $_SESSION['permission'];
    $is_allowed = false;

    // Check if current path is allowed for user's permission
    if (isset($allowed_paths[$current_permission])) {
        foreach ($allowed_paths[$current_permission] as $allowed_path) {
            if (strpos($current_path, $allowed_path) !== false) {
                $is_allowed = true;
                break;
            }
        }
    }

    // If not allowed, show access denied and redirect
    if (!$is_allowed) {
        // Define redirect paths based on user type
        $redirect_paths = [
            'User' => '../website/homepage.php',
            'admin' => '../admin-side/admin_dashboard.php',
            'Super Admin' => '../dashboard.php',
            'House_Keeping' => '../housekeep-side/hroom_management.php'
        ];

        $redirect_url = isset($redirect_paths[$current_permission]) ?
            $redirect_paths[$current_permission] :
            '../assets/user_login.php';

        echo '
        <style>
            .session-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: white;
                z-index: 9999;
            }
        </style>
        <div class="session-overlay"></div>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "Access Denied",
                text: "You do not have permission to access this area.",
                icon: "warning",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                backdrop: false,
                allowOutsideClick: false,
                allowEscapeKey: false,
                allowEnterKey: false
            }).then(() => {
                window.location = "' . $redirect_url . '";
            });
        });
        </script>';
        exit();
    }
} else {
    // Get the current path to determine appropriate login page
    $current_path = $_SERVER['PHP_SELF'];

    // Determine which login page to redirect to
    $login_page = '../assets/user_login.php'; // default
    if (
        strpos($current_path, '/admin-side/') !== false ||
        strpos($current_path, '/dashboard.php') !== false ||
        strpos($current_path, '/housekeep-side/') !== false
    ) {
        $login_page = '../assets/index.php';
    }

    echo '
    <style>
        .session-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: white;
            z-index: 9999;
        }
    </style>
    <div class="session-overlay"></div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            title: "Session Expired",
            text: "You must be logged in to view this page.",
            icon: "info",
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            backdrop: false,
            allowOutsideClick: false,
            allowEscapeKey: false,
            allowEnterKey: false
        }).then(() => {
            window.location = "' . $login_page . '";
        });
    });
    </script>';
    exit();
}
?>