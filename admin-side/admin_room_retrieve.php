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
<title> Room Booking Information | Hostel Management </title>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Room Archive</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                Contains details about current room archived records

            </div>
            <div class="tab-container">
                <a href="admin_room_retrieve.php">
                    <div class="tab active" id="roomInfoTab">
                        Room Archive
                    </div>
                </a>
                <a href="admin_facility_retrieve.php">
                    <div class="tab" id="facilityInfoTab">
                        Facility Archive
                    </div>
                </a>
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Search..." onkeyup="searchTable()">
                </div>
                <div class="breadcrumb" style="font-size: 14.5px; margin-left: 23%;">
                    <a class="active" href="admin_roombooking.php" style="color: #0175FE">In-House</a>
                    <i class='bx bx-chevron-right'></i>
                    <a class="active" href="admin_room_retrieve.php" style="color: #0175FE">Archive</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Room Archive</span>
                </div>
            </div>
            <div class="box-info-container">
                <div class="horizontal-box" style="width: 100%; margin-top: -15px;">
                    <table id="bookingTable">
                        <thead>
                            <tr>
                                <th onclick="sortTable(0)" class="sortable">
                                    ID <i class='bx bx-sort'></i>
                                </th>
                                <th onclick="sortTable(1)" class="sortable">
                                    Room Number <i class='bx bx-sort'></i>
                                </th>
                                <th onclick="sortTable(2)" class="sortable">
                                    Name <i class='bx bx-sort'></i>
                                </th>
                                <th>
                                    Check-in
                                </th>
                                <th>
                                    Check-out
                                </th>
                                <th>Guest</th>
                                <th>
                                    Status
                                    <button class="filter-icon" onclick="toggleStatusFilter(event)">
                                        <i class='bx bx-filter-alt'></i>
                                    </button>
                                    <div class="date-filter-popup" id="statusFilterPopup">
                                        <select id="statusFilter" onchange="filterByStatus()">
                                            <option value="all">All</option>
                                            <option value="checkin">Check-in</option>
                                            <option value="checkout">Check-out</option>
                                            <option value="reserved">Reserved</option>
                                            <option value="done">Done</option>
                                            <option value="canceled">Cancelled</option>
                                        </select>
                                    </div>
                                </th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $counter = 1;
                            $sql = "SELECT room_id, roomnumber, fullname, checkin, checkout, Totalguest, status FROM room_reservation WHERE reservation_status='0'";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $counter++ . "</td>";
                                    echo "<td>" . htmlspecialchars($row['roomnumber']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['checkin']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['checkout']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['Totalguest']) . "</td>";
                                    $status = htmlspecialchars($row['status']);
                                    if ($status === 'checkin') {
                                        echo "<td><img src='assets/svg/Group 50.svg' alt='Check In' style='width: 85px; height: 25px;'></td>";
                                    } elseif ($status === 'checkout') {
                                        echo "<td><img src='assets/svg/checkout.svg' alt='Check Out' style='width: 85px; height: 25px;'></td>";
                                    } elseif ($status === 'Reserved') {
                                        echo "<td><img src='assets/svg/Group 49.svg' alt='Reserved' style='width: 80px; height: 25px;'></td>";
                                    } elseif ($status === 'Done') {
                                        echo "<td style='color: #278a1c; background-color: #d4edda; padding: 5px 10px; border-radius: 4px; text-align: center;'><strong>Done</strong></td>";
                                    } elseif ($status === 'Canceled') {
                                        echo "<td style='color: white; background-color: red; padding: 5px 10px; border-radius: 4px; text-align: center;'><strong>Cancelled</strong></td>";
                                    } else {
                                        echo "<td style='color:grey;'><strong>" . $status . "</strong></td>";
                                    }

                                    echo "<td>
                                                <a class = 'tooltip-action' data-tooltip='Click to Retrieve' href='#' onclick='confirmRetrieve(" . htmlspecialchars($row['room_id']) . ")'>
                                                    <i class='bx bx-archive'></i> |
                                                </a> 
                                                <a class = 'tooltip' data-tooltip='Click to Permanently Delete' href='#' onclick='deletePermanently(" . htmlspecialchars($row['room_id']) . ")'>
                                                    <i class='bx bx-trash'></i> 
                                                </a>
                                            </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr class = 'del-mes'><td colspan='8'>No Deleted found</td></tr>";
                            }
                            ?>

                            <?php
                            include 'php/connection.php';

                            if (isset($_GET['delid'])) {
                                $rid = intval($_GET['delid']);
                                $sql = "UPDATE room_reservation SET reservation_status='1' where room_id=:rid";
                                $query = $dbh->prepare($sql);
                                $query->bindParam(':rid', $rid, PDO::PARAM_STR);
                                if ($query->execute()) {
                                    echo "<script>
                                            Swal.fire({
                                                title: 'Retrieve Successfully!',
                                                text: 'The room has been retrieved successfully.',
                                                icon: 'success',
                                                confirmButtonText: 'OK'
                                            }).then(() => {
                                                window.location.href = 'admin_room_retrieve.php';
                                            });
                                        </script>";
                                } else {
                                    echo "<script>
                                            Swal.fire({
                                            title: 'Error!',
                                            text: 'There was an error deleting the room.',
                                            icon: 'error',
                                            confirmButtonText: 'OK'
                                            });
                                        </script>";
                                }
                            }
                            ?>

                            <?php
                            include 'php/connection.php';

                            if (isset($_GET['delete'])) {
                                $rid = intval($_GET['delete']);
                                $sql = "DELETE FROM room_reservation WHERE room_id = :rid";
                                $query = $dbh->prepare($sql);
                                $query->bindParam(':rid', $rid, PDO::PARAM_INT);
                                if ($query->execute()) {
                                    echo "<script>
                                            Swal.fire({
                                                title: 'Deleted Successfully!',
                                                text: 'The room has been deleted successfully.',
                                                icon: 'success',
                                                confirmButtonText: 'OK'
                                            }).then(() => {
                                                window.location.href = 'admin_room_retrieve.php';
                                            });
                                        </script>";
                                } else {
                                    echo "<script>
                                            Swal.fire({
                                            title: 'Error!',
                                            text: 'There was an error deleting the room.',
                                            icon: 'error',
                                            confirmButtonText: 'OK'
                                            });
                                        </script>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                    <div id="noResults">No Results Found</div>
                </div>
            </div>
            <div class="pagination-controls">
                <button id="prevPage" onclick="changePage(-1)">Previous</button>
                <span id="pageInfo">Page <span id="currentPage">1</span> of <span id="totalPages">1</span></span>
                <button id="nextPage" onclick="changePage(1)">Next</button>
            </div>
        </main>
    </div>

    <script>
        function confirmRetrieve(roomId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to retrieve this room!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, retrieve it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to the retrieve action
                    window.location.href = 'admin_room_retrieve.php?delid=' + roomId;
                }
            });
        }

        function deletePermanently(roomId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to delete this room!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to the retrieve action
                    window.location.href = 'admin_room_retrieve.php?delete=' + roomId;
                }
            });
        }

        function toggleStatusFilter(event) {
            event.stopPropagation(); // Prevent event bubbling
            const popup = document.getElementById('statusFilterPopup');
            const allPopups = document.querySelectorAll('.date-filter-popup');

            // Close all other popups first
            allPopups.forEach(p => {
                if (p !== popup) {
                    p.classList.remove('show');
                }
            });

            // Toggle current popup
            popup.classList.toggle('show');

            // Close popup when clicking outside
            function closePopup(e) {
                if (!popup.contains(e.target) && !event.target.contains(e.target)) {
                    popup.classList.remove('show');
                    document.removeEventListener('click', closePopup);
                }
            }

            document.addEventListener('click', closePopup);
        }

        function filterByStatus() {
            const statusFilter = document.getElementById("statusFilter").value;
            const table = document.getElementById("bookingTable");
            const tr = table.getElementsByTagName("tr");
            let found = false;
            // Start from 1 to skip header row
            for (let i = 1; i < tr.length; i++) {
                const statusCell = tr[i].getElementsByTagName("td")[4]; // Status is in 5th column (index 4)
                if (statusCell) {
                    let status;
                    // Check if status is represented by an image
                    const statusImg = statusCell.querySelector('img');
                    if (statusImg) {
                        status = statusImg.alt.toLowerCase(); // Ensure this matches your filter options
                    } else {
                        status = statusCell.textContent.toLowerCase().trim();
                    }
                    // Match status with filter value
                    const showRow = statusFilter === 'all' ||
                        (statusFilter === 'checkin' && status === 'check in') || // Ensure this matches the actual status value
                        (statusFilter === 'checkout' && status === 'check out') ||
                        (statusFilter === 'reserved' && status === 'reserved') ||
                        (statusFilter === 'done' && status === 'done') ||
                        (statusFilter === 'canceled' && (
                            status === 'canceled' ||
                            status === 'cancelled' ||
                            statusCell.textContent.includes('Canceled')
                        ));


                    tr[i].style.display = showRow ? "" : "none"; // Show or hide the row
                    if (showRow) {
                        found = true; // At least one row matches
                    }
                }
            }
            // Show/hide no results message
            const noResults = document.getElementById("noResults");
            noResults.style.display = found ? "none" : "block";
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

        // Pagination and search functions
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
            const noResults = document.getElementById("noResults");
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
        const sortStates = {
            0: true, 1: true, 2: true, 3: true, 4: true, 5: true
        };

        function sortTable(columnIndex) {
            const table = document.getElementById("bookingTable");
            const tbody = table.getElementsByTagName("tbody")[0];
            const rows = Array.from(tbody.getElementsByTagName("tr"));

            const headers = table.getElementsByTagName("th");
            const clickedHeader = headers[columnIndex];
            const icon = clickedHeader.querySelector('.bx');

            document.querySelectorAll('.bx-sort-up, .bx-sort-down').forEach(otherIcon => {
                if (otherIcon !== icon) {
                    otherIcon.className = 'bx bx-sort';
                }
            });

            icon.className = sortStates[columnIndex] ? 'bx bx-sort-up' : 'bx bx-sort-down';

            rows.sort((a, b) => {
                let aValue = a.cells[columnIndex].textContent.trim();
                let bValue = b.cells[columnIndex].textContent.trim();

                if (columnIndex === 0 || columnIndex === 5) {
                    aValue = parseInt(aValue);
                    bValue = parseInt(bValue);
                    return sortStates[columnIndex] ? aValue - bValue : bValue - aValue;
                }

                if (columnIndex === 3 || columnIndex === 4) {
                    aValue = new Date(aValue);
                    bValue = new Date(bValue);
                    return sortStates[columnIndex] ? aValue - bValue : bValue - aValue;
                }

                return sortStates[columnIndex]
                    ? aValue.localeCompare(bValue)
                    : bValue.localeCompare(aValue);
            });

            rows.forEach(row => tbody.appendChild(row));

            sortStates[columnIndex] = !sortStates[columnIndex];
        }
    </script>

    <script>
        let nameSort = true;

        function sortTableAlphabetically(columnIndex) {
            const table = document.getElementById("bookingTable");
            const tbody = table.getElementsByTagName("tbody")[0];
            const rows = Array.from(tbody.getElementsByTagName("tr"));

            const headers = table.getElementsByTagName("th");
            const clickedHeader = headers[columnIndex];
            const icon = clickedHeader.querySelector('.bx');

            document.querySelectorAll('.bx-sort-up, .bx-sort-down').forEach(otherIcon => {
                if (otherIcon !== icon) {
                    otherIcon.className = 'bx bx-sort';
                }
            });

            icon.className = nameSort ? 'bx bx-sort-up' : 'bx bx-sort-down';

            rows.sort((a, b) => {
                const aValue = a.cells[columnIndex].textContent.trim().toLowerCase();
                const bValue = b.cells[columnIndex].textContent.trim().toLowerCase();

                if (nameSort) {
                    return aValue.localeCompare(bValue);
                } else {
                    return bValue.localeCompare(aValue);
                }
            });

            rows.forEach(row => tbody.appendChild(row));

            nameSort = !nameSort;
        }
    </script>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>
    <script src="assets/js/roombooking.js"></script>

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
            top: -180%;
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

        main {
            position: relative;
            left: 265px;
            width: 82%;
            transition: all 0.3s ease;
            padding: 30px 30px;
        }

        th {
            text-align: center;
            background-color: #dddddd;
            padding: 17px;
        }

        .search-bar {
            display: flex;
            align-items: center;
        }

        .search-bar input[type="text"] {
            padding: 12px 20px;
            font-size: 12px;
            border: 1px solid #ccc;
            border-radius: 20px;
            outline: none;
            width: 300px;
            margin-left: 15px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            float: right;
            margin-left: 14%;
            margin-bottom: 15px;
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

        .tab-container {
            display: flex;
            margin-left: 40px;
            margin-top: 5px;
            margin-bottom: 1px;
        }

        .tab-container .tab.active {
            background-color: #01968F;
            color: white;
        }

        .tab-container .tab {
            padding: 12px 25px;
            text-align: center;
            cursor: pointer;
            border: 1px solid transparent;
            border-radius: 10px 10px 0 0;
            margin-right: 10px;
            transition: background-color 0.3s;
            background-color: white;
            font-size: 12px;
            background-color: #1c2531;
            color: white;
            border-bottom: 1px solid white;
            text-decoration: none;
        }

        .tab:hover {
            background-color: #0175FE;
            color: white;
        }

        #bookingTable th,
        #bookingTable td {
            text-align: center;
        }

        .del-mes td {
            color: #ff0000;
            font-weight: bold;
        }

        #bookingTable td {
            font-size: 14px;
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

        .date-filter-popup {
            display: none;
            z-index: 1000;
            margin-top: 5px;
        }

        .date-filter-popup.show {
            display: block;
        }

        .filter-icon {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            margin-left: 5px;
            color: #666;
        }

        .filter-icon:hover {
            color: #0175FE;
        }

        .date-filter-popup select {
            padding: 6px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 12px;
            min-width: 150px;
            background-color: white;
        }

        .date-filter-popup select:focus {
            outline: none;
            border-color: #0175FE;
        }

        #noResults {
            display: none;
            text-align: center;
            color: #ff0000;
            font-weight: bold;
            padding: 20px;
        }

        .sortable {
            cursor: pointer;
            user-select: none;
        }

        .sortable:hover {
            background-color: #f5f5f5;
        }

        .sortable i {
            margin-left: 5px;
            font-size: 14px;
            color: #666;
            transition: color 0.3s;
        }

        .sortable:hover i {
            color: #0175FE;
        }
    </style>

</body>

</html>