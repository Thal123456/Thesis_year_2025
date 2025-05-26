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

    @media (max-width: 425px) {
        .sidebar {
            display: none;
            /* Hide the sidebar by default on mobile */
            position: fixed;
            width: 256px;
            height: 100vh;
            top: 0;
            left: -256px;
            /* Start off-screen */
            background-color: #1c2531;
            padding: 24px 0 24px 24px;
            overflow: auto;
            scrollbar-width: none;
            transition: all 0.3s ease;
            z-index: 999;
        }

        /* Show sidebar when it has the 'show' class */
        .sidebar.show {
            display: flex;
            flex-direction: column;
            gap: 20px;
            left: 0;
            /* Slide in from left */
        }

        /* Add overlay when sidebar is shown */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 998;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* Prevent body scroll when sidebar is open */
        body.sidebar-open {
            overflow: hidden;
        }
    }

    /* Ensure sidebar is visible on larger screens */
    @media (min-width: 426px) {
        .sidebar {
            display: flex !important;
            left: 0 !important;
        }

        .sidebar-overlay {
            display: none !important;
        }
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
                    <a href="user_dashboard.php">
                        <i class="fa-solid fa-chart-pie fa-lg"></i>
                        <span class="text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="managebooking.php">
                        <i class="fa-solid fa-user-group fa-lg"></i>
                        <span class="text">Manage Booking</span>
                    </a>
                </li>
                <li>
                    <!--<a href="#">
                        <i class="fa-solid fa-star fa-lg"></i>
                        <span class="text">Feedback & Reviews</span>
                    </a>-->
                </li>
                <li>
                    <!--<a href="dashboard.php">
                        <i class="fa-solid fa-comments fa-lg"></i>
                        <span class="text">Policy</span>
                    </a>-->
                </li>
            </ul>
        </div>
        <div class="menu">
            <p class="title">Settings</p>
            <ul>
                <li>
                    <a href="user_profile.php">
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
                    <a href="userhelp.php">
                        <i class="fa-solid fa-circle-question fa-lg"></i>
                        <span class="text">FAQs</span>
                    </a>
                </li>
                <li>
                    <a href="../assets/user_login.php">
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
        const sidebar = document.querySelector('.sidebar');
        const toggleBtn = document.querySelector('.toggle-sidebar');

        // Create overlay element
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        document.body.appendChild(overlay);

        // Toggle sidebar function
        function toggleSidebar() {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
            document.body.classList.toggle('sidebar-open');
        }

        // Add click event to toggle button
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                toggleSidebar();
            });
        }

        // Close sidebar when clicking overlay
        overlay.addEventListener('click', toggleSidebar);

        // Handle swipe gestures
        let touchStartX = 0;
        let touchEndX = 0;

        document.addEventListener('touchstart', function (e) {
            touchStartX = e.touches[0].clientX;
        });

        document.addEventListener('touchmove', function (e) {
            touchEndX = e.touches[0].clientX;
        });

        document.addEventListener('touchend', function () {
            // Swipe right to open
            if (!sidebar.classList.contains('show') &&
                touchEndX - touchStartX > 50 &&
                touchStartX < 30) {
                toggleSidebar();
            }
            // Swipe left to close
            else if (sidebar.classList.contains('show') &&
                touchStartX - touchEndX > 50) {
                toggleSidebar();
            }
        });

        // Close sidebar on window resize if screen becomes larger than 425px
        window.addEventListener('resize', function () {
            if (window.innerWidth > 425 && sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                document.body.classList.remove('sidebar-open');
            }
        });
    });
</script>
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
        const managePages = ['managebooking.php', 'managecheckin.php', 'managecheckout.php', 'managecancel.php'];
        const settingsPages = ['user_account.php', 'user_history.php', 'user_history_facility.php'];

        if (managePages.includes(currentPage)) {
            const manageBookingLink = document.querySelector('a[href="managebooking.php"]');
            if (manageBookingLink) {
                const parentLi = manageBookingLink.closest('li');
                parentLi.classList.add('active');
            }
        } else if (settingsPages.includes(currentPage)) {
            const settingsLink = document.querySelector('a[href="user_profile.php"]');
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