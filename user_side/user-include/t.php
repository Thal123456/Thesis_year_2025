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
<?php include 'user-include/user_head.php'; ?>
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
                    <a href="#">
                        <i class="fa-solid fa-star fa-lg"></i>
                        <span class="text">Feedback & Reviews</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="menu">
            <p class="title">Guide</p>
            <ul>
                <li>
                    <a href="dashboard.php">
                        <i class="fa-solid fa-comments fa-lg"></i>
                        <span class="text">Policy</span>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <i class="icon ph-bold ph-info fa-lg"></i>
                        <span class="text">Help</span>
                    </a>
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
                    <a href="#">
                        <i class="fa-solid fa-circle-question fa-lg"></i>
                        <span class="text">Help</span>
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
        const navLinks = document.querySelectorAll('.nav-link');
        const menuBtn = document.querySelector('.menu-btn'); // Added this line
        const sidebar = document.querySelector('.sidebar'); // Added this line
        const content = document.querySelector('.content'); // Added this line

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
        menuBtn.addEventListener('click', function () { // Added this block
            sidebar.classList.toggle('active'); // Toggle the sidebar visibility
            content.classList.toggle('active'); // Toggle the content visibility
            // Adjust main content based on sidebar state
            document.querySelector('main').classList.toggle('active'); // Toggle main content visibility
        });

        navLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();

                const listItem = this.parentElement;
                const subMenu = listItem.querySelector('.sub-menu');
                const arrow = this.querySelector('.arrow');

                if (subMenu) {
                    closeAllSubmenus(listItem);

                    // Toggle active state and arrow rotation
                    const isActive = listItem.classList.toggle('active');
                    if (arrow) {
                        arrow.style.transform = isActive ? 'rotate(-180deg)' : 'rotate(0deg)';
                    }
                }
            });
        });

        // Set initial active state based on current URL
        const currentPage = window.location.pathname.split('/').pop();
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
    });
</script>