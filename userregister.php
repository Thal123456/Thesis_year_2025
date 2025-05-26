<?php
session_start();
include('session/sessioncheck.php');
include 'php/connection.php';

$view = 'all_user_register.php';

if (isset($_POST['time-filter-Users'])) {
    $room_filter = $_POST['time-filter-Users'];

    if ($room_filter == 'super_admin') {
        $view = 'super_admin_register.php';
    } elseif ($room_filter == 'admin') {
        $view = 'admin_register.php';
    } elseif ($room_filter == 'user') {
        $view = 'user_register.php';
    } elseif ($room_filter == 'House_Keeping') {
        $view = 'House_Keeping.php';
    }
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_picture);
$stmt->fetch();
$stmt->close();
?>

<?php include 'includes/head.php'; ?>
<title> Admin Dashboard | Hostel Management </title>

<body>
    <?php include 'includes/sidebar.php'; ?>
    <?php include 'includes/header.php'; ?>
    <main>
        <div class="box-container-title">
            <span style="font-size: 24px; font-weight: bold;">User Register</span>
        </div>
        <div class="four-box-container" style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
            <span>Displays the total and specific numbers of the registered users across all roles
            </span>
            <div class="breadcrumb" style="font-size: 14.5px;">
                <a class="active" href="section_1.php" style="color: #0175FE">Settings</a>
                <i class='bx bx-chevron-right'></i>
                <span style="cursor: default; color: #5C5C5C">User Register</span>
            </div>
        </div>
        <div class="box-header-container">
            <div class="box-info">
                <i class='bx bxs-calendar-check'></i>
                <span class="text">
                    <?php
                    $Total_user = "SELECT COUNT(*) as total_user FROM user_tbl";
                    $total_result = mysqli_query($conn, $Total_user);
                    $total_row = mysqli_fetch_assoc($total_result);
                    ?>
                    <h3><?php echo htmlspecialchars($total_row['total_user']); ?></h3>
                    <p>Total User</p>
                </span>
            </div>
            <div class="box-info">
                <i class='bx bx-female'></i>
                <span class="text">
                    <?php
                    $female = "SELECT COUNT(*) as total_super_admins FROM user_tbl WHERE permission = 'Super Admin'";
                    $female_result = mysqli_query($conn, $female);
                    $female_row = $female_result->fetch_assoc(); // Fetch the result
                    ?>
                    <h3><?php echo htmlspecialchars($female_row['total_super_admins']); ?></h3>
                    <p>Super Admin</p>
                </span>
            </div>
            <div class="box-info">
                <i class='bx bx-male'></i>
                <span class="text">
                    <?php
                    $male = "SELECT COUNT(*) as total_admins FROM user_tbl WHERE permission = 'Admin'";
                    $male_result = mysqli_query($conn, $male);
                    $female_row = $male_result->fetch_assoc(); // Fetch the result
                    ?>
                    <h3><?php echo htmlspecialchars($female_row['total_admins']); ?></h3>
                    <p>Admin</p>
                </span>
            </div>
            <div class="box-info">
                <i class='bx bx-male'></i>
                <span class="text">
                    <?php
                    $male = "SELECT COUNT(*) as total_house_keepings FROM user_tbl WHERE permission = 'House_Keeping'";
                    $male_result = mysqli_query($conn, $male);
                    $female_row = $male_result->fetch_assoc(); // Fetch the result
                    ?>
                    <h3><?php echo htmlspecialchars($female_row['total_house_keepings']); ?></h3>
                    <p>House Keeping</p>
                </span>
            </div>
            <div class="box-info">
                <i class='bx bx-male'></i>
                <span class="text">
                    <?php
                    $male = "SELECT COUNT(*) as total_users FROM user_tbl WHERE permission = 'User'";
                    $male_result = mysqli_query($conn, $male);
                    $female_row = $male_result->fetch_assoc(); // Fetch the result
                    ?>
                    <h3><?php echo htmlspecialchars($female_row['total_users']); ?></h3>
                    <p>Guest</p>
                </span>
            </div>
        </div>

        <div class="box-info-container">
            <div class="box-info">
                <div>
                    <div class="head">
                        <h4>Registered Users</h4>
                        <div class="head-container">
                            <div class="sec-container">
                                <button type="button" class="btn-block" onclick="openBlockedUsersModal()">
                                    See Blocked Users
                                </button>
                                <button class="btn btn-sm btn-secondary" id="openModal">Register New User</button>
                            </div>
                            <form method="POST">
                                <label for="time-filter-Users">Filter by:</label>
                                <select id="time-filter-Users" name="time-filter-Users" onchange="this.form.submit()">
                                    <option value="all" <?php if ($view == 'all_user_register.php')
                                        echo 'selected'; ?>>All Users</option>
                                    <option value="super_admin" <?php if ($view == 'super_admin_register.php')
                                        echo 'selected'; ?>>Super Admin</option>
                                    <option value="admin" <?php if ($view == 'admin_register.php')
                                        echo 'selected'; ?>>admin</option>
                                    <option value="user" <?php if ($view == 'user_register.php')
                                        echo 'selected'; ?>>User</option>
                                    <option value="House_Keeping" <?php if ($view == 'House_Keeping.php')
                                        echo 'selected'; ?>>House Keeping</option>
                                </select>
                                <?php
                                include 'php/connection.php';

                                if (isset($_GET['delid'])) {
                                    $rid = intval($_GET['delid']);
                                    $sql = "UPDATE user_tbl SET status='0' where user_id=:rid";
                                    $query = $dbh->prepare($sql);
                                    $query->bindParam(':rid', $rid, PDO::PARAM_STR);
                                    $query->execute();
                                    echo "<script>
                                            Swal.fire({
                                                title: 'Success!',
                                                text: 'Blocked Successfully',
                                                icon: 'success',
                                                confirmButtonText: 'OK'
                                            }).then(() => {
                                                window.location.href = 'userregister.php';
                                            });
                                          </script>";
                                }
                                ?>
                            </form>
                        </div>
                    </div>
                    <?php include($view); ?>
                </div>
            </div>
        </div>
        <div class="pagination-controls">
            <button id="prevPage" onclick="changePage(-1)">Previous</button>
            <span id="pageInfo">Page <span id="currentPage">1</span> of <span id="totalPages">1</span></span>
            <button id="nextPage" onclick="changePage(1)">Next</button>
        </div>
    </main>
    <!-- MAIN -->

    <!-- Blocked Users Modal -->
    <div id="blockedUsersModal" class="modal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Blocked Users</h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="border: none; background-color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php include 'block_user.php'; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" style="margin-right: 10px;">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="registrationModal" tabindex="-1" role="dialog" aria-labelledby="registrationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="registrationModalLabel">Register New User</h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        style="border: none; background-color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="registrationForm" action="new_user.php" method="POST">
                        <div class="form-row">
                            <div class="form-group flex-item">
                                <label for="fullname">Full Name:</label>
                                <input type="text" class="form-control" id="fullname" name="fullname" required>
                            </div>
                            <div class="form-group flex-item">
                                <label for="email">Email:</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group flex-item">
                                <label for="contact">Contact Number:</label>
                                <input type="text" class="form-control" id="contact" name="contact" required>
                            </div>
                            <div class="form-group flex-item">
                                <label for="permission">Permission:</label>
                                <select class="form-control" id="permission" name="permission" required>
                                    <option value="">Select Permission</option>
                                    <option value="admin">Admin</option>
                                    <option value="Super Admin">Super Admin</option>
                                    <option value="House_Keeping">House Keeping</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group flex-item">
                                <label for="gender">Gender:</label>
                                <select class="form-control" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="form-group flex-item">
                                <label for="password">Password:</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <p id="message" style="display: none;">Password is <span id="strength"></span></p>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group flex-item">
                                <label for="confirm_password">Confirm Password:</label>
                                <input type="password" class="form-control" id="confirm_password"
                                    name="confirm_password" required>
                            </div>
                            <div class="form-group flex-item">
                                <div class="form-group flex-item">
                                    <label for="hostel-logo">Upload Photo</label>
                                    <input type="file" name="photo">
                                </div>
                            </div>
                        </div>
                        <button type="submit" id="submitBtn">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

    <script>
        $(document).ready(function () {
            $('#openModal').on('click', function () {
                $('#registrationModal').modal('show');
            });
        });
    </script>

    <script>
        var pass = document.getElementById("password");
        var msg = document.getElementById("message");
        var strength = document.getElementById("strength");
        var arrow = document.querySelector("button[type='submit']");

        document.getElementById("submitBtn").addEventListener("click", function (event) {
            if (pass.value.length === 0) {
                alert("Tip💡: Add UPPERCASE, lowercase, symbols, letters for more secure passwords");
                event.preventDefault(); // Prevent form submission
            } else if (pass.value.length < 4) {
                alert("🙅🏻‍♀️Password seems to be weak, Try more secure passwords.");
                event.preventDefault(); // Prevent form submission
            } else if (pass.value.length >= 6 && pass.value.length < 12) {
                alert("📈Password seems to be medium, update it to be more secure.");
                event.preventDefault(); // Prevent form submission
            }
        });

        pass.addEventListener("input", () => {
            if (pass.value.length > 0) {
                msg.style.display = "block";
            } else {
                msg.style.display = "none";
            }

            // Password strength criteria
            var hasUpperCase = /[A-Z]/.test(pass.value);
            var hasLowerCase = /[a-z]/.test(pass.value);
            var hasNumbers = /\d/.test(pass.value);
            var hasSpecialChars = /[!@#$%^&*(),.?":{}|<>]/.test(pass.value);
            var strengthCriteriaMet = hasUpperCase && hasLowerCase && hasNumbers && hasSpecialChars;

            if (pass.value.length >= 4 && !strengthCriteriaMet) {
                strength.innerHTML = "Weak (Requires uppercase, lowercase, number, and symbol)"; // Only one weak message
                pass.style.borderColor = "#ff5925";
                msg.style.color = "#ff5925";
                passwordStrength = "Weak"; // Update password strength variable
            } else if (pass.value.length >= 5 && pass.value.length < 8 && strengthCriteriaMet) {
                strength.innerHTML = "Medium";
                pass.style.borderColor = "yellow";
                msg.style.color = "yellow";
                passwordStrength = "Medium"; // Update password strength variable
            } else if (pass.value.length >= 8 && strengthCriteriaMet) {
                strength.innerHTML = "Strong";
                pass.style.borderColor = "#26d730";
                msg.style.color = "#26d730";
                passwordStrength = "Strong"; // Update password strength variable
            }
        });

    </script>

    <style>
        @import url(https://fonts.googleapis.com/css?family=Inter:100,200,300,regular,500,600,700,800,900);

        /* ----------------------------------------DASHBOARD------------------------------------------*/

        .box-info-container {
            margin: 25px 0;
        }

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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .head-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        td {
            font-size: 14px;
        }

        a {
            color: #0000EE;
        }

        th,
        td {
            text-align: center;
            padding: 10px 5px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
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

        .box-header-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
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

        .btn-block {
            border: none;
            background: none;
            color: black;
            padding: 7px 12px;
            transition: 0.5s;
            border-radius: 5px;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-block:hover {
            background-color: #eaeaea;
        }

        .btn {
            padding: 7px 12px;
            text-decoration: none;
            color: #fff;
            border-radius: 5px;
            background-color: #1c2531;
            border: none;
            transition: 0.3s;
            font-size: 13px;
            margin-left: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #0175FE;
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

        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 7% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 100%;
            max-width: 700px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .form-group label {
            margin-bottom: 10px;
        }

        #registrationForm {
            display: flex;
            flex-direction: column;
        }

        #registrationForm label {
            margin-bottom: 10px;
        }

        #registrationForm select,
        #registrationForm input,
        #registrationForm button {
            margin-bottom: 5px;
        }

        #registrationForm input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 0px;
        }

        #registrationForm button {
            background-color: #1c2531;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
            padding: 10px 0;
            font-weight: bold;
            transition: 0.3s;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .flex-item {
            flex: 1;
            margin-right: 15px;
        }

        .flex-item:last-child {
            margin-right: 0;
        }

        .modal-footer {
            margin-top: 20px;
        }

        .modal-footer button {
            background-color: #1c2531;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
            padding: 10px 20px;
            font-weight: bold;
            transition: 0.3s;
        }

        .head-container label {
            font-size: 14px;
            margin-right: 5px;
        }

        .sec-container {
            margin-right: 30px;
        }

        .head-container select {
            padding: 5px 5px;
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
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