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
<title>Facility Booking Information | Hostel Management</title>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Pending Room Booking </span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                View all pending room booking requests.
            </div>
            <div class="tab-container">
                <a href="admin_room_request.php">
                    <div class="tab active" id="roomInfoTab">Pending Room Booking</div>
                </a>
                <a href="admin_facility_request.php">
                    <div class="tab" id="facilityInfoTab">Pending Facility Booking</div>
                </a>
                <a href="admin_room_decline.php">
                    <div class="tab " id="roomInfoTab">Declined</div>
                </a>
                <a href="admin_room_cancel.php">
                    <div class="tab " id="roomInfoTab">Cancel</div>
                </a>
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Search..." onkeyup="searchTable()">
                </div>
                <div class="breadcrumb" style="font-size: 14.5px; margin-left: 7%;">
                    <a class="active" href="admin_confirmed_request.php" style="color: #0175FE">Verification</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Pending</span>
                </div>
            </div>
            <div class="box-info-container">
                <div class="horizontal-box" style="width: 100%; margin-top: -15px;">
                    <table id="bookingTable">
                        <thead>
                            <tr>
                                <th style="text-align: center;">Guest Name</th>
                                <th style="text-align: center;">Email Address</th>
                                <th style="text-align: center;">Total Payment</th>
                                <th style="text-align: center;">Down Payment</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT room_id, roomnumber, roomtype, checkin, checkout, fullname, email, amount, address, Totalguest, phonenumber, accompany, downpayment, numchild FROM room_reservation WHERE reservation_status='2'";
                            $result = $conn->query($sql);
                            $status = "• Pending";
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['amount']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['downpayment']) . "</td>";
                                    echo "<td style = 'color: #C89002; font-weight: bold;'>" . htmlspecialchars($status) . "</td>";
                                    echo "<td>
                                                <a class = 'tooltip-action' data-tooltip='Edit Information' href='admin_update_room_user.php?room_id=" . htmlspecialchars($row['room_id']) . "&fullname=" . urlencode($row['fullname']) . "&email=" . urlencode($row['email']) . "&address=" . urlencode($row['address']) . "&totalguest=" . htmlspecialchars($row['Totalguest']) . "&phonenumber=" . htmlspecialchars($row['phonenumber']) . "&accompany=" . urlencode($row['accompany']) . "&checkin=" . urlencode($row['checkin']) . "&checkout=" . urlencode($row['checkout']) . "&roomnumber=" . urlencode($row['roomnumber']) . "&roomtype=" . urlencode($row['roomtype']) . "&amount=" . urlencode($row['amount']) . "&numchild=" . urlencode($row['numchild']) . "' title='Update Information'><i class='bx bx-user' style='font-size: 17px;'></i></a> |
                                                <a class = 'tooltip-action' data-tooltip='View Payment' href='#' onclick='openViewModal(" . htmlspecialchars($row['room_id']) . ")'><i class='bx bx-show'></i></a> |
                                                <a class = 'tooltip-action' data-tooltip='Update Payment' href='#' onclick='openModal(" . htmlspecialchars($row['room_id']) . ")'><i class='bx bx-edit' style='font-size: 17px;'></i></a> |
                                                 <a class='tooltip' data-tooltip='Decline Booking' href='#' title='Click to confirm' onclick='declineBook(" . htmlspecialchars($row['room_id']) . ", \"" . htmlspecialchars($row['email']) . "\", \"" . htmlspecialchars($row['fullname']) . "\", \"" . htmlspecialchars($row['roomnumber']) . "\", \"" . htmlspecialchars($row['roomtype']) . "\", \"" . htmlspecialchars($row['checkin']) . "\", \"" . htmlspecialchars($row['checkout']) . "\", \"" . htmlspecialchars($row['amount']) . "\", \"" . htmlspecialchars($row['address']) . "\", \"" . htmlspecialchars($row['Totalguest']) . "\", \"" . htmlspecialchars($row['phonenumber']) . "\", \"" . htmlspecialchars($row['accompany']) . "\", \"" . htmlspecialchars($row['downpayment']) . "\", \"" . htmlspecialchars($row['numchild']) . "\")'>
                                                    <i class='bx bx-x' style='font-size: 22px; color: #FF0000;'></i> |
                                                </a>

                                                <a class = 'tooltip' data-tooltip='Accept Booking' href='#' title='Click to confirm' onclick='confirmBook(" . htmlspecialchars($row['room_id']) . ", \"" . htmlspecialchars($row['email']) . "\", \"" . htmlspecialchars($row['fullname']) . "\")'>
                                                    <i class='bx bx-check' style='font-size: 22px; color: #03A200;'></i>
                                                </a>
                                            </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr class='del-mes'><td colspan='6'>No bookings found</td></tr>";
                            }
                            ?>

                            <?php
                            use PHPMailer\PHPMailer\PHPMailer;
                            use PHPMailer\PHPMailer\Exception;

                            require 'phpmailer/src/Exception.php';
                            require 'phpmailer/src/PHPMailer.php';
                            require 'phpmailer/src/SMTP.php';

                            if (isset($_GET['delid']) && isset($_GET['email'])) {
                                $rid = intval($_GET['delid']);
                                $email = $_GET['email'];
                                $fullname = $_GET['fullname'];

                                $sql = "UPDATE room_reservation SET reservation_status='1' WHERE room_id=:rid";
                                $query = $dbh->prepare($sql);
                                $query->bindParam(':rid', $rid, PDO::PARAM_STR);

                                if ($query->execute()) {
                                    // Existing notification code...
                                    $caption = "Room reservation confirmed";
                                    $current_time = new DateTime();
                                    $current_time->modify('-5 hours');
                                    $formatted_time = $current_time->format("h:i:s A");
                                    $date = $current_time->format("Y-m-d H:i:s");

                                    $stmt_notification = $conn->prepare("INSERT INTO user_notification_tbl (email, caption, created_at, date) VALUES (?, ?, ?, ?)");
                                    $stmt_notification->bind_param("ssss", $email, $caption, $formatted_time, $date);
                                    $stmt_notification->execute();

                                    // Admin notification...
                                    $caption2 = "Confirmed the reservation";
                                    $name = "Super Administrator";
                                    $stmt_notification2 = $conn->prepare("INSERT INTO notification_tbl (email, name, caption, created_at, date) VALUES (?, ?, ?, ?, ?)");
                                    $stmt_notification2->bind_param("sssss", $email, $name, $caption2, $formatted_time, $date);
                                    $stmt_notification2->execute();

                                    // Send confirmation email
                                    $mail = new PHPMailer(true);
                                    try {
                                        // Server settings
                                        $mail->isSMTP();
                                        $mail->Host = 'smtp.gmail.com';
                                        $mail->SMTPAuth = true;
                                        $mail->Username = 'nhatalie.paras@cvsu.edu.ph'; //my gmail
                                        $mail->Password = 'rsga axnd vope lsqs'; //my password
                                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                                        $mail->Port = 465;

                                        // Recipients
                                        $mail->setFrom('your-email@gmail.com', 'Hostel Management');
                                        $mail->addAddress($email, $fullname);

                                        // Content
                                        $mail->isHTML(true);
                                        $mail->Subject = 'Booking Confirmation';
                                        $mail->Body = "Dear {$fullname},<br><br>
                                                    Your room booking has been confirmed!<br>
                                                    Thank you for choosing our hostel.<br><br>
                                                    Best regards,<br>
                                                    Hostel Management Team";

                                        $mail->send();

                                        echo "<script>
                                            Swal.fire({
                                                title: 'Successfully!',
                                                text: 'Booking confirmed and email sent.',
                                                icon: 'success',
                                                confirmButtonText: 'OK'
                                            }).then(() => {
                                                window.location.href = 'admin_room_request.php';
                                            });
                                        </script>";
                                    } catch (Exception $e) {
                                        echo "<script>
                                            Swal.fire({
                                                title: 'Warning!',
                                                text: 'Booking confirmed but email could not be sent.',
                                                icon: 'warning',
                                                confirmButtonText: 'OK'
                                            }).then(() => {
                                                window.location.href = 'admin_room_request.php';
                                            });
                                        </script>";
                                    }
                                } else {
                                    echo "<script>
                                        Swal.fire({
                                            title: 'Error!',
                                            text: 'There was an error confirming the booking.',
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

    <!----MODAL FOR EDITING THE STATUS--->
    <div id="editModal" class="modal" style="z-index: 999;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Booking</h2>
            <form id="paymentForm">
                <input type="hidden" id="editRoomId" name="roomId">
                <div class="payment" style="margin-top: 10px;">
                    <label for="modeOfPayment">Mode of Payment:</label>
                    <select id="modeOfPayment" name="modeOfPayment" style="margin-top: 5px;">
                        <option value="gcash">Gcash</option>
                        <option value="cash">Cash</option>
                    </select>
                </div>
                <br>
                <div class="amount">
                    <label for="amount">Amount:</label>
                    <input type="number" id="amount" name="amount" style="margin-top: 5px;" required>
                </div>
                <br>
                <button type="submit" class="save_changes">Save Changes</button>
            </form>
        </div>
    </div>

    <script>
        function confirmBook(roomId, email, fullname) {
            Swal.fire({
                title: 'Confirm Booking?',
                text: "Are you sure you want to confirm this booking for " + fullname + " (" + email + ")?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, confirm it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to confirm URL with email and fullname
                    window.location.href = 'admin_room_request.php?delid=' + roomId + '&email=' + encodeURIComponent(email) + '&fullname=' + encodeURIComponent(fullname);
                }
            });
        }
    </script>

    <script>
        function declineBook(roomId, email, fullname, roomnumber, roomtype, checkin, checkout, amount, address, totalguest, phonenumber, accompany, downpayment, numchild) {
            Swal.fire({
                title: 'Decline Booking?',
                html: `
            <p>Are you sure you want to decline the booking for ${fullname}?</p>
            <div class="form-group">
                <label for="attachment">Attachment (optional):</label>
                <input type="file" id="attachment" class="swal2-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
            </div>
        `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, decline it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('roomId', roomId);
                    formData.append('email', email);
                    formData.append('fullname', fullname);
                    formData.append('roomnumber', roomnumber);
                    formData.append('roomtype', roomtype);
                    formData.append('checkin', checkin);
                    formData.append('checkout', checkout);
                    formData.append('amount', amount);
                    formData.append('address', address);
                    formData.append('totalguest', totalguest);
                    formData.append('phonenumber', phonenumber);
                    formData.append('accompany', accompany);
                    formData.append('downpayment', downpayment);
                    formData.append('numchild', numchild);

                    const attachment = document.getElementById('attachment').files[0];
                    if (attachment) {
                        formData.append('attachment', attachment);
                    }

                    fetch('admin_decline_booking.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire(
                                    'Declined!',
                                    'The booking has been declined.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            }
                        });
                }
            });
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


    <script>
        function searchTable() {
            var input, filter, table, tr, tdName, tdRoom, i, txtValueName, txtValueRoom;
            input = document.getElementById("searchInput");
            filter = input.value.toUpperCase();
            table = document.getElementById("bookingTable");
            tr = table.getElementsByTagName("tr");
            var noResults = document.getElementById("noResults");
            var resultsFound = false;

            for (i = 1; i < tr.length; i++) { // Start from 1 to skip the header row
                tdRoom = tr[i].getElementsByTagName("td")[1];
                tdName = tr[i].getElementsByTagName("td")[2];
                if (tdRoom && tdName) {
                    txtValueRoom = tdRoom.textContent || tdRoom.innerText;
                    txtValueName = tdName.textContent || tdName.innerText;
                    if (txtValueRoom.toUpperCase().indexOf(filter) > -1 || txtValueName.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                        resultsFound = true;
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }

            if (resultsFound) {
                noResults.style.display = "none";
                table.style.display = "";
            } else {
                noResults.style.display = "block";
                table.style.display = "none";
            }
        }

        let sortColumn = 1;
        let sortDirection = 1;

        function sortTable(columnIndex) {
            const table = document.getElementById("bookingTable");
            const tbody = table.getElementsByTagName("tbody")[0];
            const rows = Array.from(tbody.getElementsByTagName("tr"));

            if (sortColumn === columnIndex) {
                sortDirection *= -1;
            } else {
                sortDirection = 1;
            }
            sortColumn = columnIndex;

            rows.sort((a, b) => {
                const aColText = a.getElementsByTagName("td")[columnIndex].textContent.trim();
                const bColText = b.getElementsByTagName("td")[columnIndex].textContent.trim();

                if (columnIndex === 0) {
                    return sortDirection * (parseInt(aColText) - parseInt(bColText));
                } else {
                    return sortDirection * aColText.localeCompare(bColText);
                }
            });

            rows.forEach(row => tbody.appendChild(row));
            updateSortIcons(columnIndex);
        }

        function updateSortIcons(activeColumn) {
            const sortIcons = document.querySelectorAll(".sort-icon");
            sortIcons.forEach((icon, index) => {
                if (index === activeColumn) {
                    icon.textContent = sortDirection === 1 ? "\u25B2" : "\u25BC";
                } else {
                    icon.textContent = "\u25B2\u25BC";
                }
            });
        }

        // Modal functionality
        var modal = document.getElementById("editModal");
        var span = document.getElementsByClassName("close")[0];

        function openModal(roomId) {
            document.getElementById("editRoomId").value = roomId;
            modal.style.display = "block";
        }

        span.onclick = function () {
            closeModal();
        }

        window.onclick = function (event) {
            if (event.target == modal) {
                closeModal();
            }
        }

        function closeModal() {
            modal.style.display = "none";
        }

        document.getElementById("paymentForm").onsubmit = function (event) {
            event.preventDefault(); // Prevent default form submission

            // Gather form data
            var roomId = document.getElementById("editRoomId").value;
            var modeOfPayment = document.getElementById("modeOfPayment").value;
            var amount = document.getElementById("amount").value;

            // Send data using AJAX
            fetch('pending_update.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'roomId=' + encodeURIComponent(roomId) +
                    '&modeOfPayment=' + encodeURIComponent(modeOfPayment) +
                    '&amount=' + encodeURIComponent(amount)
            })
                .then(response => response.json())
                .then(data => {
                    // Close the modal immediately after submission
                    closeModal(); // Close the modal before showing SweetAlert
                    if (data.success) {
                        // Show SweetAlert for success
                        Swal.fire({
                            title: 'Success!',
                            text: 'Payment recorded successfully',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload(); // Reload the page to see changes
                        });
                    } else {
                        // Show SweetAlert for error
                        Swal.fire({
                            title: 'Error!',
                            text: 'Error recording payment: ' + data.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while recording the payment: ' + error.message);
                });
        };

        // Function to open the update modal with user information
        function openUpdateModal(roomId, fullname, email, address, totalguest, phonenumber, accompany) {
            document.getElementById("updateRoomId").value = roomId;
            document.getElementById("firstname").value = fullname.split(' ')[0];
            document.getElementById("middlename").value = fullname.split(' ')[1];
            document.getElementById("lastname").value = fullname.split(' ')[2];
            document.getElementById("email").value = email;
            document.getElementById("address").value = address;
            document.getElementById("totalguest").value = totalguest;
            document.getElementById("phonenumber").value = phonenumber;
            document.getElementById("accompany").value = accompany;
            document.getElementById("updateModal").style.display = "block";
        }

        function closeUpdateModal() {
            document.getElementById("updateModal").style.display = "none";
        }

        document.getElementById("updateForm").onsubmit = function (event) {
            event.preventDefault(); // Prevent default form submission

            var roomId = document.getElementById("updateRoomId").value;
            var firstname = document.getElementById("firstname").value;
            var middlename = document.getElementById("middlename").value;
            var lastname = document.getElementById("lastname").value;
            var email = document.getElementById("email").value;
            var address = document.getElementById("address").value;
            var totalguest = document.getElementById("totalguest").value;
            var phonenumber = document.getElementById("phonenumber").value;
            var accompany = document.getElementById("accompany").value;

            // Send data using AJAX
            fetch('update_user_info.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'roomId=' + encodeURIComponent(roomId) +
                    '&firstname=' + encodeURIComponent(firstname) +
                    '&middlename=' + encodeURIComponent(middlename) +
                    '&lastname=' + encodeURIComponent(lastname) +
                    '&email=' + encodeURIComponent(email) +
                    '&address=' + encodeURIComponent(address) +
                    '&totalguest=' + encodeURIComponent(totalguest) +
                    '&phonenumber=' + encodeURIComponent(phonenumber) +
                    '&accompany=' + encodeURIComponent(accompany)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('User information updated successfully');
                        closeUpdateModal();
                        location.reload();
                    } else {
                        alert('Error updating user information: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while updating user information: ' + error.message);
                });
        };
    </script>

    <!----MODAL FOR VIEWING THE BOOKING--->
    <div id='viewModal' class='modal'>
        <div class='modal-content view-booking'
            style="width: 80%; margin: 4% auto; background-color: #1c2531; max-width: 450px;">
            <span class='close' onclick='closeViewModal()'>&times;</span>
            <div class="booking-header">
                <h2 style="color: white; font-size: 21px;">Payment Details</h2>
                <span style="color:#9d9d9d; font-size: 14px;">Guests proof of online payment</span>
            </div>
            <div class="booking-grid">
                <div class="booking-column">
                    <div class="booking-detail" style="margin: 20px 0;">
                        <img id="viewphoto" style="height: auto; border: 6px solid white; width: 100%;">
                    </div>
                    <div class="book-info"
                        style="display: flex; align-items: center; justify-content: start; flex-direction: column;">
                        <div class="booking-detail" style="margin-bottom: 10px;">
                            <label>Gcash Name:</label>
                            <span id='viewgcashname'></span>
                        </div>
                        <div class="booking-detail" style="margin-bottom: 10px;">
                            <label>Gcash Number:</label>
                            <span id='viewgcashnumber'></span>
                        </div>
                        <div class="booking-detail">
                            <label>Reference Number:</label>
                            <span id='viewrefnum'></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="foot-cont"
                style="display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 20px 0 0 0;">
                <span style="color:#9d9d9d; font-size: 14px; margin-bottom: 15px;">Note: Carefully view the receipt
                    before confirming</span>
                <button onclick="downloadAsPDF()"
                    style="background-color: #1f2834; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; width: 8.27in; max-width: 100%; margin-top: 10px;">
                    Download Receipt
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function openViewModal(roomId) {
            var modal = document.getElementById('viewModal');
            modal.style.display = 'block';

            fetch('get_room_details.php?id=' + roomId)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('viewphoto').src = data.photogcash || '';
                    document.getElementById('viewgcashname').textContent = data.gcashname || 'walkin';
                    document.getElementById('viewgcashnumber').textContent = data.gcashnumber || 'walkin';
                    document.getElementById('viewrefnum').textContent = data.refnum || 'walkin';
                })
                .catch(error => console.error('Error:', error));
        }

        function closeViewModal() {
            var modal = document.getElementById('viewModal');
            modal.style.display = 'none';
        }

        function downloadAsPDF() {
            const gcashName = document.getElementById('viewgcashname').textContent;
            const gcashNumber = document.getElementById('viewgcashnumber').textContent;
            const refNumber = document.getElementById('viewrefnum').textContent;
            const imgSrc = document.getElementById('viewphoto').src;

            const pdfContent = document.createElement('div');
            pdfContent.innerHTML = `
            <div style="padding: 20px; color: white; height: 100vh; background-color: #1f2834; text-align: center;">
                <h2 style="text-align: center; color: white;">Payment Details</h2>
                <hr style="margin: 20px 0;">
                <div style="margin-bottom: 20px;">
                    <p style="color: white;"><strong>Gcash Name:</strong> ${gcashName}</p>
                    <p style="color: white;"><strong>Gcash Number:</strong> ${gcashNumber}</p>
                    <p style="color: white;"><strong>Reference Number:</strong> ${refNumber}</p>
                </div>
                <div style="text-align: center;">
                    <img src="${imgSrc}" style="max-width: 100%; height: auto; margin-top: 20px;">
                </div>
            </div>
        `;

            const fullName = document.getElementById('viewgcashname').textContent;
            const cleanName = fullName.replace(/[^a-z0-9]/gi, '_').toLowerCase();

            const opt = {
                margin: 0,
                filename: `payment_details_${cleanName}.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: {
                    scale: 2,
                    backgroundColor: '#1f2834'
                },
                jsPDF: {
                    unit: 'in',
                    format: [8.27, 5.83],
                    orientation: 'portrait'
                }
            };

            html2pdf().set(opt).from(pdfContent).save();
        }

        window.onclick = function (event) {
            var modal = document.getElementById('viewModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>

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

    .tooltip:after {
        content: '';
        position: absolute;
        top: -180%;
        transform: translateX(-50%);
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
        margin-left: 24%;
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
        margin-left: 20px;
        margin-top: 5px;
        margin-bottom: 1px;
    }

    .tab-container .tab.active {
        background-color: #01968F;
        color: white;
    }

    .tab-container .tab {
        white-space: nowrap;
        padding: 12px 25px;
        text-align: center;
        cursor: pointer;
        border: 1px solid transparent;
        border-radius: 10px 10px 0 0;
        margin-right: 10px;
        transition: background-color 0.3s;
        background-color: #1c2531;
        color: white;
        border-bottom: 1px solid white;
        text-decoration: none;
        font-size: 12px;
    }

    .tab:hover {
        background-color: #0175FE;
        color: white;
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4);
    }



    #bookingTable th,
    #bookingTable td {
        text-align: center;
    }

    #bookingTable td {
        font-size: 14px;
        padding: 17px;
    }

    .del-mes td {
        color: #ff0000;
        font-weight: bold;
    }

    .save_changes {
        width: 100%;
        padding: 10px;
        background-color: #1c2531;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .save_changes:hover {
        background-color: #0175FE;
    }

    #modeOfPayment {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
    }

    #amount {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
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

    .booking-detail span,
    label {
        color: white;
    }
</style>

</html>