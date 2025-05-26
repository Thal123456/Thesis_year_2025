<?php
session_start();
include('session/sessioncheck.php');
include 'php/connection.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_picture);
$stmt->fetch();
$stmt->close();
?>

<?php include 'includes/head.php'; ?>
<title> Room Booking Information | Hostel Management </title>

<body>
    <?php include 'includes/sidebar.php'; ?>
    <div id="main-content">
        <?php include 'includes/header.php'; ?>
        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Room Booking Information</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                Contains details about current room bookings

            </div>
            <div class="tab-container">
                <a href="roombooking.php">
                    <div class="tab active" id="roomInfoTab">
                        Room Booking
                    </div>
                </a>
                <a href="room_retrieve.php">
                    <div class="tab" id="archiveInfoTab">
                        Archive
                    </div>
                </a>
                <a href="facilitybooking.php">
                    <div class="tab" id="facilityInfoTab">
                        Facility Booking
                    </div>
                </a>
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Search..." onkeyup="searchTable()">
                </div>
                <div class="breadcrumb" style="font-size: 14.5px; margin-left: 21%;">
                    <a class="active" href="roombooking.php" style="color: #0175FE">In-House</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Room Booking</span>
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
                                    <button class="filter-icon" onclick="toggleDateFilter(event)">
                                        <i class='bx bx-filter-alt'></i>
                                    </button>
                                    <div class="date-filter-popup" id="dateFilterPopup">
                                        <select id="dateFilter" onchange="filterByDate()">
                                            <option value="all">All Dates</option>
                                            <?php
                                            include 'php/connection.php';

                                            $sql = "SELECT DISTINCT YEAR(checkin) as year, MONTH(checkin) as month, 
        DATE_FORMAT(checkin, '%M') as month_name 
        FROM room_reservation 
        WHERE reservation_status='1'
        ORDER BY year ASC, month ASC";
                                            $result = $conn->query($sql);
                                            $currentYear = null;

                                            while ($row = $result->fetch_assoc()) {
                                                if ($currentYear !== $row['year']) {
                                                    if ($currentYear !== null) {
                                                        echo "</optgroup>";
                                                    }
                                                    echo "<optgroup label='" . $row['year'] . "'>";
                                                    $currentYear = $row['year'];
                                                }
                                                $value = $row['year'] . '-' . str_pad($row['month'], 2, '0', STR_PAD_LEFT);
                                                echo "<option value='" . $value . "'>" . $row['month_name'] . " " . $row['year'] . "</option>";
                                            }
                                            if ($currentYear !== null) {
                                                echo "</optgroup>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </th>
                                <th>
                                    Check-out
                                    <button class="filter-icon" onclick="toggleCheckoutDateFilter(event)">
                                        <i class='bx bx-filter-alt'></i>
                                    </button>
                                    <div class="date-filter-popup" id="checkoutDateFilterPopup">
                                        <select id="checkoutDateFilter" onchange="filterByCheckoutDate()">
                                            <option value="all">All Dates</option>
                                            <?php
                                            $sql = "SELECT DISTINCT YEAR(checkout) as year, MONTH(checkout) as month, 
                    DATE_FORMAT(checkout, '%M') as month_name 
                    FROM room_reservation 
                    WHERE reservation_status='1'
                    ORDER BY year ASC, month ASC";
                                            $result = $conn->query($sql);
                                            $currentYear = null;

                                            while ($row = $result->fetch_assoc()) {
                                                if ($currentYear !== $row['year']) {
                                                    if ($currentYear !== null) {
                                                        echo "</optgroup>";
                                                    }
                                                    echo "<optgroup label='" . $row['year'] . "'>";
                                                    $currentYear = $row['year'];
                                                }
                                                $value = $row['year'] . '-' . str_pad($row['month'], 2, '0', STR_PAD_LEFT);
                                                echo "<option value='" . $value . "'>" . $row['month_name'] . " " . $row['year'] . "</option>";
                                            }
                                            if ($currentYear !== null) {
                                                echo "</optgroup>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </th>
                                <th>
                                    Adult
                                </th>
                                <th>
                                    Child
                                </th>
                                <th>
                                    Amount
                                </th>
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
                                        </select>
                                    </div>
                                </th>
                                <script>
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
                                            const statusCell = tr[i].getElementsByTagName("td")[6]; // Status is in 7th column (index 6)
                                            if (statusCell) {
                                                let status;
                                                // Check if status is represented by an image
                                                const statusImg = statusCell.querySelector('img');
                                                if (statusImg) {
                                                    status = statusImg.alt.toLowerCase();
                                                } else {
                                                    status = statusCell.textContent.toLowerCase().trim();
                                                }

                                                // Match status with filter value
                                                const showRow = statusFilter === 'all' ||
                                                    (statusFilter === 'checkin' && status === 'check in') ||
                                                    (statusFilter === 'checkout' && status === 'check out') ||
                                                    (statusFilter === 'reserved' && status === 'reserved') ||
                                                    (statusFilter === 'done' && status === 'done');

                                                tr[i].style.display = showRow ? "" : "none";
                                                if (showRow) {
                                                    found = true;
                                                }
                                            }
                                        }

                                        // Show/hide no results message
                                        const noResults = document.getElementById("noResults");
                                        noResults.style.display = found ? "none" : "block";
                                    }

                                    // Stop event propagation when clicking inside popup
                                    document.getElementById('statusFilterPopup').addEventListener('click', function (e) {
                                        e.stopPropagation();
                                    });
                                </script>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $counter = 1;
                            $sql = "SELECT room_id, roomnumber, roomtype, checkin, checkout, fullname, email, amount, address, Totalguest, phonenumber, accompany, downpayment, status, numchild FROM room_reservation WHERE reservation_status='1'";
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
                                    echo "<td>" . htmlspecialchars($row['numchild']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['amount']) . "</td>";

                                    // Modified status cell to use SVG for checkin status
                                    $status = htmlspecialchars($row['status']);
                                    if ($status === 'checkin') {
                                        echo "<td><img src='assets/svg/Group 50.svg' alt='Check In' style='width: 85px; height: 25px;'></td>";
                                    } elseif ($status === 'checkout') {
                                        echo "<td><img src='assets/svg/checkout.svg' alt='Check Out' style='width: 85px; height: 25px;'></td>";
                                    } elseif ($status === 'Reserved') {
                                        echo "<td><img src='assets/svg/Group 49.svg' alt='Reserved' style='width: 80px; height: 25px;'></td>";
                                    } elseif ($status === 'Done') {
                                        echo "<td style='color: #278a1c; background-color: #d4edda; padding: 5px 10px; border-radius: 4px; text-align: center;'><strong>Done</strong></td>";
                                    } elseif ($status === 'Cancelled') {
                                        echo "<td style='color: #dc3545; background-color: #f8d7da; padding: 5px 10px; border-radius: 4px; text-align: center;'><strong>Cancel</strong></td>";
                                    } else {
                                        echo "<td style='color:grey;'><strong>" . $status . "</strong></td>";
                                    }
                                    $isCheckin = $status === 'checkin';
                                    $isCheckout = $status === 'checkout';

                                    echo "<td>
                                                <a class = 'tooltip-action' data-tooltip='Edit Information' href='room_in_house.php?room_id=" . htmlspecialchars($row['room_id']) . "&fullname=" . urlencode($row['fullname']) . "&email=" . urlencode($row['email']) . "&address=" . urlencode($row['address']) . "&totalguest=" . htmlspecialchars($row['Totalguest']) . "&phonenumber=" . htmlspecialchars($row['phonenumber']) . "&accompany=" . urlencode($row['accompany']) . "&checkin=" . urlencode($row['checkin']) . "&checkout=" . urlencode($row['checkout']) . "&roomnumber=" . urlencode($row['roomnumber']) . "&roomtype=" . urlencode($row['roomtype']) . "&amount=" . urlencode($row['amount']) . "&numchild=" . urlencode($row['numchild']) . "' title='Update Information'><i class='bx bx-user' style='font-size: 17px;'></i></a> |
                                                <a class = 'tooltip-action' data-tooltip='View Information' href='#' onclick='openViewModal(" . htmlspecialchars($row['room_id']) . ")'><i class='bx bx-show'></i></a> |
                                                <a class = 'tooltip-action' data-tooltip='Edit Checkin' href='#' onclick='openModal(" . htmlspecialchars($row['room_id']) . ")' " . ($isCheckin || $isCheckout ? "style=' pointer-events: none; opacity: 0.5;'" : "") . "><i class='bx bx-edit'></i></a> |
                                                <a class = 'tooltip-action' data-tooltip='Edit Checkout' href='#' onclick='openCheckoutModal(" . htmlspecialchars($row['room_id']) . ", " . htmlspecialchars($row['roomnumber']) . ")' " . ($isCheckout ? "style='pointer-events: none; opacity: 0.5;'" : "") . "><i class='bx bx-log-out'></i></a> |
                                                <a class='tooltip' data-tooltip='Edit Additional Fee' href='#' onclick='openAdditionalFeeModal(" . htmlspecialchars($row['room_id']) . ")'><i class='bx bx-money'></i></a> |
                                                <a class = 'tooltip' data-tooltip='Remove' href='#' title='Click to block' onclick='confirmDelete(" . htmlspecialchars($row['room_id']) . ")'>
                                                    <i class='bx bx-trash'></i>
                                                </a>
                                            </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr class = 'del-mes'><td colspan='8'>No bookings found</td></tr>";
                            }
                            ?>
                            <?php
                            include 'php/connection.php';

                            if (isset($_GET['delid'])) {
                                $rid = intval($_GET['delid']);
                                $sql = "UPDATE room_reservation SET reservation_status='0' WHERE room_id=:rid";
                                $query = $dbh->prepare($sql);
                                $query->bindParam(':rid', $rid, PDO::PARAM_INT); // Changed to PDO::PARAM_INT for room_id
                                if ($query->execute()) {
                                    echo "<script>
                                            Swal.fire({
                                                title: 'Deleted Successfully!',
                                                text: 'The room has been deleted successfully.',
                                                icon: 'success',
                                                confirmButtonText: 'OK'
                                            }).then(() => {
                                                window.location.href = 'roombooking.php';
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

    <script>
        function confirmDelete(roomId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to delete URL
                    window.location.href = 'roombooking.php?delid=' + roomId;
                }
            });
        }
    </script>

    <script>
        function openModal(roomId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to edit this booking!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1c2531',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, edit it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    openModal(roomId); // Call the original openModal function if confirmed
                }
            });
        }
    </script>

    <!----MODAL FOR EDITING THE STATUS--->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Booking</h2>
            <form id="editForm">
                <input type="hidden" id="editRoomId" name="roomId">
                <label for="status">Status:</label>
                <select id="status" name="status">
                    <option value="checkin" style="color:green;">Check-in</option>
                </select>
                <button type="submit">Save Changes</button>
            </form>
        </div>
    </div>
    <!----MODAL FOR VIEWING THE BOOKING--->
    <div id='viewModal' class='modal'>
        <div class='modal-content view-booking'>
            <span class='close' onclick='closeViewModal()'>&times;</span>
            <div class="booking-header">
                <h2>Booking Details</h2>
            </div>
            <div class="booking-grid">
                <div class="booking-column">
                    <div class="booking-detail">
                        <label>Guest Name</label>
                        <span id='viewFullName'></span>
                    </div>
                    <div class="booking-detail">
                        <label>Email Address</label>
                        <span id='viewEmail'></span>
                    </div>
                    <div class="booking-detail">
                        <label>Complete Address</label>
                        <span id='viewCompleteAddress'></span>
                    </div>
                </div>
                <div class="booking-column">
                    <div class="booking-detail">
                        <label>Contact Number</label>
                        <span id='viewContact'></span>
                    </div>
                    <div class="booking-detail">
                        <label>Arrival Time</label>
                        <span id='viewArrivaltime'></span>
                    </div>
                    <div class="booking-detail">
                        <label>Departure Time</label>
                        <span id='viewDeparturetime'></span>
                    </div>
                </div>
                <div class="booking-detail expandable full-width" onclick="toggleExpandDetails(this)">
                    <label>Room Details</label>
                    <span id='viewRoomSummary'></span>
                    <div class="expanded-details expanded-columns" style="display: none;">
                        <div class="expanded-column">
                            <p>Room Type: <span id='viewRoomType'></span></p>
                            <p>Room Number: <span id='viewRoomNumber'></span></p>
                            <p>Adult: <span id='viewTotalGuest'></span></p>
                            <p>Child: <span id='viewNumchild'></span></p>
                        </div>
                        <div class="expanded-column">
                            <p>Check-in: <span id='viewCheckin' class="detail-value"></span></p>
                            <p>Check-out: <span id='viewCheckout' class="detail-value"></span></p>
                            <p>Amount: <span id='viewAmount' class="amount-display"></span></p>
                            <p>Accompany By: <span id='viewAccompany'></span></p>
                            <p>Status: <span id='viewStatus' class="status-badge"></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!----Modal for checkout--->
    <div id="checkoutModal" class="modal">
        <div class="modal-content-status">
            <span class="close" onclick="closeCheckoutModal()">&times;</span>
            <h2>Checkout</h2>
            <p>Room Number: <span id="displayRoomNumber"></span></p> <!-- Visible room number -->
            <form id="checkoutForm">
                <input type="hidden" id="checkoutRoomId" name="roomId">
                <input type="hidden" id="checkoutRoomNumber" name="roomNumber">
                <div class="modal-label">
                    <label for="checkoutStatus">Status:</label>
                </div>
                <div class="modal-select">
                    <select id="checkoutStatus" name="status">
                        <option value="checkout">Checkout</option>
                    </select>
                </div>
                <div class="modal-btn">
                    <button type="submit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-----Modal additional fee------>
    <div id="additionalFeeModal" class="modal" style="display:none;">
        <div class="modal-content">
            <h4>Extend Checkout Time</h4>
            <form id="extendCheckoutForm">
                <div class="form-group">
                    <label for="reason">Reason for Extension:</label>
                    <select id="reason" name="reason" required>
                        <option value="">-- Select a Reason --</option>
                        <option value="Business">Business</option>
                        <option value="Travel Delay">Travel Delay</option>
                        <option value="Leisure">Leisure</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="hours">Number of Hours:</label>
                    <input type="number" id="hours" name="hours" min="1" max="24" required>
                </div>

                <div class="form-group">
                    <label>Total Fee:</label>
                    <p id="totalFee">₱0</p>
                </div>

                <input type="hidden" id="roomId" name="roomId">
                <button onclick="saveCheckoutExtension()">Save</button>
                <button onclick="closeAdditionalFeeModal()">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function toggleExpandDetails(element) {
            const expandedDetails = element.querySelector('.expanded-details');
            if (expandedDetails.style.display === 'none') {
                expandedDetails.style.display = 'block';
                element.classList.add('expanded');
            } else {
                expandedDetails.style.display = 'none';
                element.classList.remove('expanded');
            }
        }
    </script>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    <!-- script of modal -->
    <script>
        var modal = document.getElementById("editModal");
        var span = document.getElementsByClassName("close")[0];
        function openModal(roomId) {
            document.getElementById("editRoomId").value = roomId;
            modal.style.display = "block";
        }

        span.onclick = function () {
            modal.style.display = "none";
        }

        window.onclick = function (event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        document.getElementById("editForm").onsubmit = function (e) {
            e.preventDefault();
            var roomId = document.getElementById("editRoomId").value;
            var status = document.getElementById("status").value;

            console.log('Submitting form with:', { roomId, status });

            fetch('update_roombooking.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'roomId=' + encodeURIComponent(roomId) +
                    '&status=' + encodeURIComponent(status)
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.text();
                })
                .then(text => {
                    console.log('Response text:', text);
                    return JSON.parse(text);
                })
                .then(data => {
                    if (data.success) {
                        // Use SweetAlert to show success message
                        Swal.fire({
                            title: 'Success!',
                            text: 'Booking updated successfully',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload(); // Reload the page after confirmation
                        });
                    } else {
                        // Use SweetAlert to show error message
                        Swal.fire({
                            title: 'Error!',
                            text: 'Error updating booking: ' + data.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while updating the booking: ' + error.message);
                });

            modal.style.display = "none";
        }
    </script>

    <!----SCRIPT FOR VIEWING THE BOOKING--->
    <script>
        function openViewModal(roomId) {
            var modal = document.getElementById('viewModal');
            modal.style.display = 'block';

            fetch('view_room_booking_details.php?id=' + roomId)
                .then(response => response.json())
                .then(data => {
                    // Update all the fields
                    document.getElementById('viewRoomNumber').textContent = data.roomnumber || '-';
                    document.getElementById('viewFullName').textContent = data.fullname || '-';
                    document.getElementById('viewEmail').textContent = data.email || '-';
                    document.getElementById('viewCompleteAddress').textContent = data.address || '-';
                    document.getElementById('viewContact').textContent = data.phonenumber || '-';
                    document.getElementById('viewCheckin').textContent = data.checkin || '-';
                    document.getElementById('viewCheckout').textContent = data.checkout || '-';
                    document.getElementById('viewTotalGuest').textContent = data.Totalguest || '-';
                    document.getElementById('viewArrivaltime').textContent = data.arrival_time || '-';
                    document.getElementById('viewDeparturetime').textContent = data.departure_time || '-';
                    document.getElementById('viewAccompany').textContent = data.accompany || '-';
                    document.getElementById('viewNumchild').textContent = data.numchild || '-';
                    document.getElementById('viewRoomType').textContent = data.roomtype || '-';
                    document.getElementById('viewAmount').textContent = data.amount || '-';


                    // Format amount with peso sign and proper decimal places
                    const amount = data.amount ? parseFloat(data.amount) : 0;
                    document.getElementById('viewAmount').textContent = `₱${amount.toLocaleString('en-PH', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })}`;

                    // Add status with color coding
                    const statusElement = document.getElementById('viewStatus');
                    statusElement.textContent = data.status || '-';
                    statusElement.className = 'status-badge';

                    // Add status color coding
                    switch (data.status?.toLowerCase()) {
                        case 'pending':
                            statusElement.style.backgroundColor = '#fff3cd';
                            statusElement.style.color = '#856404';
                            break;
                        case 'approved':
                            statusElement.style.backgroundColor = '#d4edda';
                            statusElement.style.color = '#155724';
                            break;
                        case 'cancelled':
                            statusElement.style.backgroundColor = '#f8d7da';
                            statusElement.style.color = '#721c24';
                            break;
                        default:
                            statusElement.style.backgroundColor = '#e2e3e5';
                            statusElement.style.color = '#383d41';
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function closeViewModal() {
            var modal = document.getElementById('viewModal');
            modal.style.display = 'none';
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function (event) {
            var modal = document.getElementById('viewModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>

    <script>
        function openCheckoutModal(roomId, roomNumber) {
            document.getElementById("checkoutRoomId").value = roomId;
            document.getElementById("checkoutRoomNumber").value = roomNumber;
            document.getElementById("displayRoomNumber").textContent = roomNumber;
            document.getElementById("checkoutModal").style.display = "block";
        }

        function closeCheckoutModal() {
            document.getElementById("checkoutModal").style.display = "none";
        }

        document.getElementById("checkoutForm").onsubmit = function (e) {
            e.preventDefault();
            var roomId = document.getElementById("checkoutRoomId").value;
            var status = document.getElementById("checkoutStatus").value;
            var roomNumber = document.getElementById("checkoutRoomNumber").value;

            fetch('update_checkout.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'roomId=' + encodeURIComponent(roomId) +
                    '&status=' + encodeURIComponent(status) +
                    '&roomNumber=' + encodeURIComponent(roomNumber)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Updated Successfully',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Error updating booking: ' + data.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred during checkout: ' + error.message);
                });

            closeCheckoutModal();
        }

    </script>

    <script>
        function searchTable() {
            const input = document.getElementById("searchInput");
            const filter = input.value.toLowerCase();
            const table = document.getElementById("bookingTable");
            const tr = table.getElementsByTagName("tr");
            let found = false; // Track if any row matches the search term

            for (let i = 1; i < tr.length; i++) { // Start from 1 to skip the header row
                const td = tr[i].getElementsByTagName("td");
                let rowContainsSearchTerm = false;

                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        const cellValue = td[j].textContent || td[j].innerText;
                        if (cellValue.toLowerCase().indexOf(filter) > -1) {
                            rowContainsSearchTerm = true;
                            break; // No need to check other cells in this row
                        }
                    }
                }

                tr[i].style.display = rowContainsSearchTerm ? "" : "none"; // Show or hide the row
                if (rowContainsSearchTerm) {
                    found = true; // At least one row matches
                }
            }

            // Get the "not found" message element
            const noResults = document.getElementById("noResults");
            if (!found) {
                noResults.style.display = "block"; // Show the message
            } else {
                noResults.style.display = "none"; // Hide the message
            }
        }
    </script>

    <script>
        const sortStates = {
            0: true, 1: true, 2: true, 3: true, 4: true, 5: true
        }; // Tracks sort direction for each column

        function sortTable(columnIndex) {
            const table = document.getElementById("bookingTable");
            const tbody = table.getElementsByTagName("tbody")[0];
            const rows = Array.from(tbody.getElementsByTagName("tr"));

            // Update sort icons
            const headers = table.getElementsByTagName("th");
            const clickedHeader = headers[columnIndex];
            const icon = clickedHeader.querySelector('.bx');

            // Reset other icons
            document.querySelectorAll('.bx-sort-up, .bx-sort-down').forEach(otherIcon => {
                if (otherIcon !== icon) {
                    otherIcon.className = 'bx bx-sort';
                }
            });

            // Update clicked icon
            icon.className = sortStates[columnIndex] ? 'bx bx-sort-up' : 'bx bx-sort-down';

            // Sort the rows
            rows.sort((a, b) => {
                let aValue = a.cells[columnIndex].textContent.trim();
                let bValue = b.cells[columnIndex].textContent.trim();

                // Handle numeric columns
                if (columnIndex === 0 || columnIndex === 5) {
                    aValue = parseInt(aValue);
                    bValue = parseInt(bValue);
                    return sortStates[columnIndex] ? aValue - bValue : bValue - aValue;
                }

                // Handle date columns
                if (columnIndex === 3 || columnIndex === 4) {
                    aValue = new Date(aValue);
                    bValue = new Date(bValue);
                    return sortStates[columnIndex] ? aValue - bValue : bValue - aValue;
                }

                // Handle text columns
                return sortStates[columnIndex]
                    ? aValue.localeCompare(bValue)
                    : bValue.localeCompare(aValue);
            });

            // Reorder the rows
            rows.forEach(row => tbody.appendChild(row));

            // Toggle sort direction for next click
            sortStates[columnIndex] = !sortStates[columnIndex];
        }
    </script>

    <script>
        function filterByCheckoutDate() {
            const dateFilter = document.getElementById("checkoutDateFilter").value;
            const table = document.getElementById("bookingTable");
            const tr = table.getElementsByTagName("tr");
            let found = false;

            // Start from 1 to skip header row
            for (let i = 1; i < tr.length; i++) {
                const dateCell = tr[i].getElementsByTagName("td")[4]; // Check-out is in 5th column (index 4)
                if (dateCell) {
                    const date = new Date(dateCell.textContent);
                    const rowDate = date.getFullYear() + '-' +
                        String(date.getMonth() + 1).padStart(2, '0');

                    if (dateFilter === 'all' || rowDate === dateFilter) {
                        tr[i].style.display = "";
                        found = true;
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }

            // Show/hide no results message
            const noResults = document.getElementById("noResults");
            noResults.style.display = found ? "none" : "block";
        }
    </script>
    <script>
        let nameSort = true; // true for A-Z, false for Z-A

        function sortTableAlphabetically(columnIndex) {
            const table = document.getElementById("bookingTable");
            const tbody = table.getElementsByTagName("tbody")[0];
            const rows = Array.from(tbody.getElementsByTagName("tr"));

            // Update sort icon
            const headers = table.getElementsByTagName("th");
            const clickedHeader = headers[columnIndex];
            const icon = clickedHeader.querySelector('.bx');

            // Reset other icons
            document.querySelectorAll('.bx-sort-up, .bx-sort-down').forEach(otherIcon => {
                if (otherIcon !== icon) {
                    otherIcon.className = 'bx bx-sort';
                }
            });

            // Update clicked icon
            icon.className = nameSort ? 'bx bx-sort-up' : 'bx bx-sort-down';

            // Sort the rows alphabetically
            rows.sort((a, b) => {
                const aValue = a.cells[columnIndex].textContent.trim().toLowerCase();
                const bValue = b.cells[columnIndex].textContent.trim().toLowerCase();

                if (nameSort) {
                    // A to Z
                    return aValue.localeCompare(bValue);
                } else {
                    // Z to A
                    return bValue.localeCompare(aValue);
                }
            });

            // Reorder the rows
            rows.forEach(row => tbody.appendChild(row));

            // Toggle sort direction for next click
            nameSort = !nameSort;
        }
    </script>

    <script>
        function filterByDate() {
            const dateFilter = document.getElementById("dateFilter").value;
            const table = document.getElementById("bookingTable");
            const tr = table.getElementsByTagName("tr");
            let found = false;

            // Start from 1 to skip header row
            for (let i = 1; i < tr.length; i++) {
                const dateCell = tr[i].getElementsByTagName("td")[3]; // Check-in is in 4th column (index 3)
                if (dateCell) {
                    const date = new Date(dateCell.textContent);
                    const rowDate = date.getFullYear() + '-' +
                        String(date.getMonth() + 1).padStart(2, '0');

                    if (dateFilter === 'all' || rowDate === dateFilter) {
                        tr[i].style.display = "";
                        found = true;
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }

            // Show/hide no results message
            const noResults = document.getElementById("noResults");
            noResults.style.display = found ? "none" : "block";
        }
    </script>

    <script>
        function toggleDateFilter() {
            const popup = document.getElementById('dateFilterPopup');
            popup.classList.toggle('show');

            // Close popup when clicking outside
            document.addEventListener('click', function closePopup(e) {
                const popup = document.getElementById('dateFilterPopup');
                const filterIcon = document.querySelector('.filter-icon');

                if (!popup.contains(e.target) && !filterIcon.contains(e.target)) {
                    popup.classList.remove('show');
                    document.removeEventListener('click', closePopup);
                }
            });
        }

        // Stop event propagation when clicking inside popup
        document.getElementById('dateFilterPopup').addEventListener('click', function (e) {
            e.stopPropagation();
        });

    </script>

    <script>
        function updateDateFilter() {
            fetch('get_date_options.php')
                .then(response => response.text())
                .then(html => {
                    const dateFilter = document.getElementById('dateFilter');
                    // Preserve current selection
                    const currentValue = dateFilter.value;
                    dateFilter.innerHTML = '<option value="all">All Dates</option>' + html;
                    if (dateFilter.querySelector(`option[value="${currentValue}"]`)) {
                        dateFilter.value = currentValue;
                    } else {
                        dateFilter.value = 'all';
                        filterByDate(); // Refresh the table view
                    }
                });
        }

        // Modify the delete confirmation handler
        document.querySelectorAll('a[href*="delid"]').forEach(link => {
            link.onclick = function (e) {
                if (confirm("Are you sure you want to Delete user?")) {
                    fetch(this.href)
                        .then(response => response.text())
                        .then(() => {
                            updateDateFilter(); // Update the date filter after deletion
                            location.reload();
                        });
                }
                return false;
            };
        });
    </script>

    <script>
        function toggleCheckoutDateFilter(event) {
            event.stopPropagation(); // Prevent event bubbling
            const popup = document.getElementById('checkoutDateFilterPopup');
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

        // Stop event propagation when clicking inside popup
        document.getElementById('checkoutDateFilterPopup').addEventListener('click', function (e) {
            e.stopPropagation();
        });
    </script>

    <script>
        function openAdditionalFeeModal(roomId) {
            document.getElementById("roomId").value = roomId;
            document.getElementById("additionalFeeModal").style.display = "block";

            const hoursInput = document.getElementById("hours");
            const totalFeeDisplay = document.getElementById("totalFee");

            // Update total fee dynamically
            hoursInput.addEventListener("input", () => {
                const hours = parseInt(hoursInput.value) || 0;
                totalFeeDisplay.textContent = `₱${hours * 500}`;
            });
        }

        function closeAdditionalFeeModal() {
            document.getElementById("additionalFeeModal").style.display = "none";
            document.getElementById("extendCheckoutForm").reset();
            document.getElementById("totalFee").textContent = "₱0";
        }

        function saveCheckoutExtension() {
            const formData = new FormData(document.getElementById("extendCheckoutForm"));

            fetch("save_extension.php", {
                method: "POST",
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Extension saved successfully',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.message || 'Failed to save extension',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error',
                        text: 'An unexpected error occurred',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
        }

    </script>

</body>
<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 20px;
        border-radius: 8px;
        width: 80%;
        max-width: 800px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .booking-header {
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #eee;
    }

    .booking-header h2 {
        color: #333;
        margin: 0;
    }

    .booking-grid {
        display: grid;
        gap: 20px;
    }

    .booking-column {
        display: grid;
        gap: 15px;
    }

    .booking-detail {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .booking-detail:hover {
        background: #f0f2f5;
    }

    .booking-detail label {
        display: block;
        color: #666;
        font-size: 0.9em;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #333;
        font-weight: 500;
    }

    .amount-display {
        color: #2dce89;
        font-weight: 600;
        font-size: 1.1em;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.9em;
        font-weight: 500;
    }

    .expanded-details {
        margin-top: 15px;
        padding: 15px;
        background: #fff;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .expanded-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .expanded-column p {
        display: flex;
        justify-content: space-between;
        margin: 10px 0;
        padding: 8px;
        border-radius: 4px;
    }

    .expanded-column p:hover {
        background: #f8f9fa;
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .close:hover {
        color: #333;
    }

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
        transform: translateX(-60%);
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
        transform: translateX(-60%);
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
        margin-left: 5%;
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
        margin: 10% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 500px;
    }

    .modal-content h2 {
        margin-bottom: 10px;
    }

    .modal-content select {
        padding: 10px 0;
    }

    .modal-content input {
        padding: 10px 0;
    }

    .modal-content button {
        background-color: #1c2531;
        border: none;
        color: white;
        cursor: pointer;
        border-radius: 5px;
        padding: 10px 0;
        font-weight: bold;
        margin-top: 15px;
        transition: 0.3s;
    }

    .modal-content button:hover {
        background-color: #0175FE;
    }

    .modal-content-status {
        background-color: #fefefe;
        margin: 10% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 500px;
    }

    .modal-content-status h2,
    p {
        margin-bottom: 10px;
    }

    .modal-content-status {
        margin-bottom: 10px;
    }

    .modal-content-status button {
        background-color: #1c2531;
        border: none;
        color: white;
        cursor: pointer;
        border-radius: 5px;
        padding: 10px 10px;
        font-weight: bold;
        margin-top: 15px;
        transition: 0.3s;
    }

    .modal-content-status button:hover {
        background-color: #0175FE;
    }

    .modal-btn {
        display: flex;
        justify-content: end;
        align-items: center;
    }

    .modal-label {
        margin-bottom: 5px;
    }

    .modal-select select {
        padding: 10px 0;
        width: 100%;
    }

    .archive {
        margin-top: 20px;
        border-radius: 50px;
        padding: 10px 25px;
        background-color: #01968F;
        border: none;
        cursor: pointer;
        color: white;
    }

    #noResults {
        display: none;
        text-align: center;
        color: #ff0000;
        font-weight: bold;
        padding: 20px;
    }

    .del-mes td {
        color: #ff0000;
        font-weight: bold;
    }

    #bookingTable td {
        font-size: 14px;
        padding: 13px 17px;
        white-space: nowrap;
    }

    #statusFilter {
        margin-left: 8px;
        padding: 4px;
        border-radius: 4px;
        border: 1px solid #ccc;
        font-size: 12px;
    }

    #bookingTable th {
        position: relative;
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

    .bx-sort-up,
    .bx-sort-down {
        color: #0175FE !important;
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

    .date-filter-popup optgroup {
        font-weight: bold;
        color: #666;
    }

    .date-filter-popup option {
        padding: 4px;
        color: #333;
    }

    #statusFilter {
        margin-left: 8px;
        padding: 4px;
        border-radius: 4px;
        border: 1px solid #ccc;
        font-size: 12px;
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

    .view-booking {
        max-width: 800px !important;
        border-radius: 12px;
        padding: 24px !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        position: relative;
        top: -100px;
    }

    .booking-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eee;
    }

    .booking-header h2 {
        color: #1c2531;
        font-size: 24px;
        margin: 0;
    }

    .booking-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .booking-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    .booking-column {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .booking-detail {
        background: #f8f9fa;
        padding: 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .booking-detail:hover {
        background: #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transform: translateY(-2px);
    }

    .booking-detail label {
        display: block;
        color: #6c757d;
        font-size: 13px;
        margin-bottom: 4px;
        font-weight: 500;
    }

    .booking-detail span {
        display: block;
        color: #1c2531;
        font-size: 15px;
        font-weight: 500;
    }

    /* Status colors */
    .status-checkin {
        background: #e1f7e1;
        color: #0a8a0a;
    }

    .status-checkout {
        background: #ffe1e1;
        color: #c91515;
    }

    .status-reserved {
        background: #fff3cd;
        color: #856404;
    }

    .booking-detail.expandable {
        cursor: pointer;
        transition: all 0.3s ease;
    }


    .booking-detail.expandable:hover {
        background: #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transform: translateY(-2px);
    }

    .booking-detail.expandable::after {
        content: '\25BC';
        float: right;
        transition: transform 0.3s ease;
        font-size: 12px;
    }

    .booking-detail.expandable.expanded::after {
        transform: rotate(180deg);
    }

    .expanded-details {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #eee;
    }

    .expanded-details p {
        margin: 5px 0;
        font-size: 14px;
    }

    .booking-detail.full-width {
        grid-column: 1 / -1;
    }

    /* Optional: Make the expanded details section look better when full-width */
    .booking-detail.full-width .expanded-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        padding: 16px;
    }

    .booking-detail.full-width .expanded-details p {
        margin: 0;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }

    .expanded-columns {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .expanded-column {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .expanded-column p {
        margin: 0;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }


    /* Responsive design */
    @media (max-width: 768px) {
        .booking-grid {
            grid-template-columns: 1fr;
        }

        .view-booking {
            margin: 16px;
            padding: 16px !important;
        }
    }
</style>

</html>