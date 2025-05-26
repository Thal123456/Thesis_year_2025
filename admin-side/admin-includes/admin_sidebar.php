<!-- Add this style section at the top of the file -->
<style>
    .sidebar .nav li>a .arrow {
        margin-left: auto;
        transition: transform 0.3s ease;
        transform: rotate(0deg);
        /* Start position - pointing down */
    }

    .sidebar .nav li.active>a .arrow {
        transform: rotate(-180deg);
        /* Rotated position - pointing up */
    }

    .sidebar .sub-menu {
        display: none;
        padding-left: 20px;
        margin-top: 5px;
        transition: all 0.3s ease;
    }

    .sidebar .nav li.active>.sub-menu {
        display: block;
    }
</style>

<div class="sidebar">
    <div class="head">
        <div class="user-img">
            <img src="../assets/img/navlogo.png" alt="" />
        </div>
    </div>
    <div class="nav">
        <div class="menu">
            <p class="title">Main</p>
            <ul>
                <li>
                    <a href="admin_dashboard.php">
                        <i class="fa-solid fa-chart-pie fa-lg"></i>
                        <span class="text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="admin_roombooking.php">
                        <i class="fa-solid fa-house fa-lg"></i>
                        <span class="text">In-House</span>
                    </a>
                </li>
                <li>
                    <a href="admin_reservation_room.php">
                        <i class="fa-solid fa-clipboard fa-lg" style="margin-left: 3px;"></i>
                        <span class="text" style="margin-left: 2px;">Reservation</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link">
                        <i class="fa-solid fa-door-open fa-lg"></i>
                        <span class="text">Room</span>
                        <i class="arrow ph-bold ph-caret-down"></i>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="admin_room_management.php">
                                <span class="text">Room Management</span>
                            </a>
                        </li>
                        <li>
                            <a href="admin_room_complete_details.php">
                                <span class="text">Room Details</span>
                            </a>
                        </li>
                        <li>
                            <a href="admin_room_status.php">
                                <span class="text">Room Status</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="nav-link">
                        <i class="fa-solid fa-school-flag fa-lg"></i>
                        <span class="text">Facility</span>
                        <i class="arrow ph-bold ph-caret-down"></i>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="admin_facility_management.php">
                                <span class="text">Facility Management</span>
                            </a>
                        </li>
                        <li>
                            <a href="admin_Facility_complete_details.php">
                                <span class="text">Facility Details</span>
                            </a>
                        </li>
                        <li>
                            <a href="admin_facility_status.php">
                                <span class="text">Facility Status</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="nav-link">
                        <i class="fa-solid fa-paper-plane fa-lg"></i>
                        <span class="text">Verification</span>
                        <i class="arrow ph-bold ph-caret-down"></i>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="admin_confirmed_request.php">
                                <span class="text">Reservation request</span>
                            </a>
                        </li>
                        <li>
                            <a href="admin_guest_confirmation.php">
                                <span class="text">Guest Confirmation</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        <div class="menu">
            <p class="title">Document</p>
            <ul>
                <li>
                    <a href="#" class="nav-link">
                        <i class="fa-solid fa-file-invoice fa-lg"></i>
                        <span class="text">Reports</span>
                        <i class="arrow ph-bold ph-caret-down"></i>
                    </a>
                    <ul class="sub-menu">
                        <li>
                            <a href="admin_transaction_history.php">
                                <span class="text">Transaction History</span>
                            </a>
                        </li>
                        <li>
                            <a href="admin_nightaudit.php">
                                <span class="text">Night Audit</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        <div class="menu">
            <p class="title">Settings</p>
            <ul>
                <li>
                    <a href="admin_section_1.php">
                        <i class="fa-solid fa-gear fa-lg"></i>
                        <span class="text">Settings</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="menu">
            <p class="title">Account</p>
            <ul>
                <li>
                    <a href="../logout.php">
                        <i class="fa-solid fa-right-from-bracket fa-lg"></i>
                        <span class="text">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('.nav-link');
        const menuBtn = document.querySelector('.menu-btn');
        const sidebar = document.querySelector('.sidebar');
        const content = document.querySelector('.content');

        // Function to close all submenus
        function closeAllSubmenus(exceptThis) {
            document.querySelectorAll('.nav li').forEach(item => {
                if (item !== exceptThis) {
                    item.classList.remove('active');
                    const arrow = item.querySelector('.arrow');
                    if (arrow) {
                        arrow.style.transform = 'rotate(0deg)';
                    }
                }
            });
        }



        // Event listener for menu button to toggle sidebar
        menuBtn.addEventListener('click', function () {
            sidebar.classList.toggle('active');
            content.classList.toggle('active');
            document.querySelector('main').classList.toggle('active');
        });

        navLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();

                const listItem = this.parentElement;
                const subMenu = listItem.querySelector('.sub-menu');
                const arrow = this.querySelector('.arrow');

                if (subMenu) {
                    closeAllSubmenus(listItem);

                    const isActive = listItem.classList.toggle('active');
                    if (arrow) {
                        arrow.style.transform = isActive ? 'rotate(-180deg)' : 'rotate(0deg)';
                    }
                }
            });
        });

        // Set initial active state based on current URL
        const currentPage = window.location.pathname.split('/').pop();
        const settingsPages = [
            'admin_section_1.php', 'admin_section_2.php', 'admin_section_3.php',
            'admin_section_4.php', 'admin_section_5.php', 'admin_section_6.php',
            'admin_section_7.php', 'admin_section_8.php', 'admin_section_9.php',
            'admin_account.php', 'admin_settings_view_profile.php', 'adminverify.php',
            'admin_newpassword.php', 'admin_userregister.php', 'admin_manage_feedback.php',
            'admin_auditlog.php'
        ];

        if (settingsPages.includes(currentPage)) {
            const settingsLink = document.querySelector(`a[href="admin_section_1.php"]`);
            if (settingsLink) {
                const parentLi = settingsLink.closest('li');
                parentLi.classList.add('active');
            }
        } else {
            const currentLink = document.querySelector(`a[href*="${currentPage}"]`);
            if (currentLink) {
                const parentLi = currentLink.closest('li');
                const parentWithSubmenu = currentLink.closest('li:has(.nav-link)');

                if (parentWithSubmenu) {
                    parentWithSubmenu.classList.add('active');
                    const arrow = parentWithSubmenu.querySelector('.arrow');
                    if (arrow) {
                        arrow.style.transform = 'rotate(-180deg)';
                    }
                }
                parentLi.classList.add('active');
            }
        }
    });
</script>