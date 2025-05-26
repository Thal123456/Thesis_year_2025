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
?>

<?php include 'admin-includes/admin_head.php'; ?>
<title> Admin Dashboard | Hostel Management </title>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <?php include 'admin-includes/admin_header.php'; ?>
    <main>
        <div class="box-container-title">
            <span style="font-size: 24px; font-weight: bold;">Audit Logs</span>
        </div>
        <div class="four-box-container" style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
            <span>Detailed record of all user logins and logouts across all roles</span>
            <div class="breadcrumb" style="font-size: 14.5px;">
                <a class="active" href="admin_section_1.php" style="color: #0175FE">Settings</a>
                <i class='bx bx-chevron-right'></i>
                <span style="cursor: default; color: #5C5C5C">Audit Logs</span>
            </div>
        </div>
        <div class="box-info-container">
            <div class="box-info">
                <div class="mt-3">
                    <table id="bookingTable" class="table" style="width: 100%; table-layout: fixed;">
                        <!-- Added table-layout: fixed; -->
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</td>
                                <th>Permission</th>
                                <th>Login Time</th>
                                <th>Logout Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT user_id, fullname, email, permission, login, logout FROM user_tbl";
                            $result = mysqli_query($conn, $query);

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) { // Fetch each row
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['permission']); ?></td>
                                        <td><?php echo htmlspecialchars($row['login']); ?></td>
                                        <td><?php echo htmlspecialchars($row['logout']); ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='4'>No accounts found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="pagination-controls">
            <button id="prevPage" onclick="changePage(-1)">Previous</button>
            <span id="pageInfo">Page <span id="currentPage">1</span> of <span id="totalPages">1</span></span>
            <button id="nextPage" onclick="changePage(1)">Next</button>
        </div>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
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
        function openBlockedUsersModal() {
            $('#blockedUsersModal').modal('show');
        }
    </script>

    <style>
        @import url(https://fonts.googleapis.com/css?family=Inter:100,200,300,regular,500,600,700,800,900);

        /* ----------------------------------------SIDEBAR------------------------------------------*/
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Inter", sans-serif;
        }

        body {
            background-color: #F1F1F1;
        }

        .container {
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 100vh;
            position: fixed;
        }

        .sidebar {
            position: fixed;
            width: 256px;
            height: 100vh;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            gap: 20px;
            background-color: #1c2531;
            padding: 24px 0 24px 24px;
            overflow: auto;
            scrollbar-width: none;
            transition: all 0.3s;
        }

        .content {
            position: relative;
            width: calc(100% - 250px);
            left: 250px;
            transition: all 0.3s ease;
        }

        .sidebar.active {
            width: 60px;
            /* When sidebar is active */
        }

        .content.active {
            width: calc(100% - 60px);
            /* Adjust content width */
            left: 60px;
            /* Adjust content position */
        }

        main.active {
            width: calc(100% - 100px);
            /* Adjust content width */
            left: 100px;
            /* Adjust content position */
        }

        .sidebar::-webkit-scrollbar {
            display: none;
        }

        .sidebar .head {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .user-img img {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 70%;
            object-fit: cover;
            margin: 0 10px 0 9px;
        }

        .user-details .title,
        .menu .title {
            font-size: 10px;
            font-weight: 500;
            color: #c4c4c4;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .user-details .name {
            font-size: 14px;
            font-weight: 500;
        }

        .nav {
            flex: 1;
        }

        .menu ul li {
            position: relative;
            list-style: none;
            margin-bottom: 13px;
        }

        .menu ul li a {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 13px;
            font-weight: 500;
            text-wrap: nowrap;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 90px 10px 10px 90px;
            -webkit-border-radius: 90px 10px 10px 90px;
            -moz-border-radius: 90px 10px 10px 90px;
            transition: all 0.3s;
        }

        .menu ul li>a:hover,
        .menu ul li.active>a {
            color: #000;
            background-color: #ffffff;
        }

        .menu ul li .icon {
            font-size: 20px;
        }

        .menu ul li .text {
            flex: 1;
        }

        .menu ul li .arrow {
            font-size: 14px;
            transition: all 0.3s;
        }

        .menu ul li.active .arrow {
            transform: rotate(180deg);
        }

        .menu .sub-menu {
            display: none;
            margin-left: 20px;
            padding-left: 20px;
            padding-top: 5px;
            border-left: 1px solid #f6f6f6;
            overflow-y: hidden;
        }

        .menu .sub-menu li a {
            padding: 10px 30px;
            font-size: 12px;
        }

        .menu:not(:last-child) {
            padding-bottom: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #f6f6f6;
        }

        .sidebar.active {
            width: 92px;
        }

        .sidebar.active .menu-btn i {
            transform: rotate(180deg);
        }

        .sidebar.active .user-details {
            display: none;
        }

        .sidebar.active .menu .title {
            text-align: center;
        }

        .sidebar.active .menu ul li .arrow {
            display: none;
        }

        .sidebar.active .menu>ul>li>a {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar.active .menu>ul>li>a .text {
            position: absolute;
            left: 70px;
            top: 50%;
            transform: translateY(-50%);
            padding: 10px;
            border-radius: 4px;
            color: #fff;
            background-color: #000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }

        .sidebar.active .menu>ul>li>a .text::after {
            content: "";
            position: absolute;
            left: -5px;
            top: 20%;
            width: 20px;
            height: 20px;
            border-radius: 2px;
            background-color: #000;
            transform: rotate(45deg);
            z-index: -1;
        }

        .sidebar.active .menu>ul>li>a:hover .text {
            left: 50px;
            opacity: 1;
            visibility: visible;
        }

        .sidebar.active .menu .sub-menu {
            position: absolute;
            top: 0;
            left: 20px;
            width: 200px;
            border-radius: 20px;
            padding: 10px 20px;
            border: 1px solid #f6f6f6;
            background-color: #fff;
            box-shadow: 0px 10px 8px rgba(0, 0, 0, 0.1);
        }

        /* ----------------------------------------HEADER------------------------------------------*/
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
            background-color: #1c2531;
            height: 64px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            grid-gap: 28px;
        }

        nav .fa-bars {
            font-size: 18px;
            cursor: pointer;
            color: white;
            margin-left: 12px;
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
            border: none;
            outline: none;
            padding: 10px 36px 10px 16px;
            transition: all .3s ease;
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
            padding: 10px 0;
            box-shadow: 4px 4px 16px rgba(0, 0, 0, .1);
            border-radius: 10px;
            width: 160px;
            opacity: 0;
            pointer-events: none;
            transition: all .3s ease;
            z-index: 999;
        }

        nav .profile .profile-link.show {
            opacity: 1;
            pointer-events: visible;
            top: 100%;
        }

        nav .profile .profile-link a {
            padding: 10px 16px;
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

        /* ----------------------------------------DASHBOARD------------------------------------------*/
        main {
            position: relative;
            left: 265px;
            width: 82%;
            transition: all 0.3s ease;
            padding: 30px 30px;
        }

        .calendar {
            display: flex;
            flex-direction: column;
            height: 100%;
            width: 100%;
        }

        .head {
            margin-bottom: 10px;
        }

        #calendar {
            font-family: Arial, sans-serif;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .calendar-header button {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            padding: 5px 10px;
            z-index: 999;
        }

        .calendar-header h3 {
            margin: 0;
            white-space: nowrap;
        }

        table {
            width: 100%;
            height: 100%;
            border-collapse: collapse;
            flex-grow: 1;
        }

        th,
        td {
            text-align: center;
            padding: 20px 17px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        td {
            font-size: 14px;
        }

        .has-reservation {
            background-color: #ffeb3b;
            font-weight: bold;
        }

        @media (max-width: 600px) {

            th,
            td {
                padding: 5px 2px;
                font-size: 0.9em;
            }
        }

        /***Room/facility statistic */
        .room_statistics,
        .facility_statistics {
            width: 100%;
            height: 300px;
            /* Adjust as needed */
        }

        #roomStatsChart,
        #facilityStatsChart {
            width: 100%;
            height: 100%;
        }

        .box-info-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .box-info {
            flex: 1;
            min-width: 200px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
        }

        .box-info i {
            font-size: 32px;
            margin-right: 15px;
        }

        .box-info .text {
            flex-grow: 1;
        }

        .box-info h3 {
            margin: 0;
            font-size: 24px;
        }

        .box-info p {
            margin: 5px 0 0;
            color: #888;
        }

        @media (max-width: 768px) {
            .box-info {
                min-width: calc(50% - 10px);
            }
        }

        @media (max-width: 480px) {
            .box-info {
                min-width: 100%;
            }
        }

        .week-navigation {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .btn {
            padding: 5px 10px;
            text-decoration: none;
            color: #fff;
            background-color: #007bff;
            border-radius: 5px;
        }

        .btn:hover {
            background-color: #0056b3;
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

        .four-box-container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin: 5px 0 0 0;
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
    </style>

    </html>