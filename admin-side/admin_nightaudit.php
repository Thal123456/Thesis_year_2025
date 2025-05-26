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
<title> Room Status | Hostel Management </title>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Night Audit Management</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                <span>Efficient automated night audit system with export feature.
                </span>
                <div class="breadcrumb" style="font-size: 14.5px; margin-left: 1%; ">
                    <div class="filter-container" style="color: black;">
                        <span style="margin-right: 10px;">Monthly:</span>
                        <input type="month" id="monthPicker" onchange="filterRooms()">
                        <span style="margin-right: 10px;">Daily:</span>
                        <input type="date" id="roomStatusFilter" onchange="filterRoomDate(this.value)">
                        <button id="todayBtn">Today</button>
                    </div>
                    <a class="active" href="admin_transaction_history.php" style="color: #0175FE">Reports</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Night Audit</span>
                </div>
            </div>

            <!-- Room Reservations Table -->
            <div class="table-responsive">
                <table id="dataTable" class="data-table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAllRoom"></th>
                            <th>Room</th>
                            <th>Guest Name</th>
                            <th>Address</th>
                            <th>Contact</th>
                            <th>Checkin</th>
                            <th>Checkout</th>
                            <th>Adult</th>
                            <th>Child</th>
                            <th>Accompany</th>
                            <th>Mode of Payment</th>
                            <th>Room Rate</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $month = isset($_GET['month']) ? $_GET['month'] : '';
                        $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d'); // Default to today if no date selected
                        
                        $totalAmount = 0;
                        $totalAmountFacility = 0;

                        if ($month) {
                            $sql = "SELECT roomnumber, fullname, address, phonenumber, checkin, checkout, Totalguest, numchild, accompany, mode_payment, amount 
                                FROM room_reservation 
                                WHERE DATE_FORMAT(checkout, '%Y-%m') = ? 
                                AND reservation_status IN (0, 1)";
                            $param = $month;
                        } else {
                            $sql = "SELECT roomnumber, fullname, address, phonenumber, checkin, checkout, Totalguest, numchild, accompany, mode_payment, amount 
                                FROM room_reservation 
                                WHERE DATE(checkout) = ? 
                                AND reservation_status IN (0, 1)";
                            $param = $date;
                        }

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("s", $param);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><input type='checkbox' class='row-select' data-roomnumber='" . htmlspecialchars($row['roomnumber']) . "'></td>";
                                echo "<td>" . htmlspecialchars($row['roomnumber']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['phonenumber']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['checkin']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['checkout']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['Totalguest']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['numchild']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['accompany']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['mode_payment']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['amount']) . "</td>";
                                echo "<td style='color:green;'><strong>● Paid</strong></td>";
                                echo "</tr>";
                                $totalAmount += $row['amount'];
                            }
                        } else {
                            echo "<tr><td colspan='13'>No room reservations found</td></tr>";
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="10" style="text-align: right;"><strong>Total Amount:</strong></td>
                            <td colspan="2"><strong>₱<?php echo number_format($totalAmount, 2); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <!-- Facility Reservations Table -->
            <div class="table-responsive">
                <table id="facilityTable">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAllFacility"></th>
                            <th>Facility Name</th>
                            <th>Guest Name</th>
                            <th>Address</th>
                            <th>Contact</th>
                            <th>Guest Category</th>
                            <th>Event</th>
                            <th>Total Pax</th>
                            <th>Checkin</th>
                            <th>Checkout</th>
                            <th>Mode of Payment</th>
                            <th>Rate</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($month) {
                            $sql = "SELECT facilityname, fullname, address, phonenumber, guest_category, event, numguest, checkin, checkout, mode_payment, amount 
                                FROM facility_reservation 
                                WHERE DATE_FORMAT(checkout, '%Y-%m') = ? 
                                AND reservation_status IN (0, 1)";
                        } else {
                            $sql = "SELECT facilityname, fullname, address, phonenumber, guest_category, event, numguest, checkin, checkout, mode_payment, amount 
                                FROM facility_reservation 
                                WHERE DATE(checkout) = ? 
                                AND reservation_status IN (0, 1)";
                        }

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("s", $param);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><input type='checkbox' class='row-select' data-fullname='" . htmlspecialchars($row['fullname']) . "'></td>";
                                echo "<td>" . htmlspecialchars($row['facilityname']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['phonenumber']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['guest_category']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['event']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['numguest']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['checkin']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['checkout']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['mode_payment']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['amount']) . "</td>";
                                echo "<td style='color:green;'><strong>● Paid</strong></td>";
                                echo "</tr>";
                                $totalAmountFacility += $row['amount'];
                            }
                        } else {
                            echo "<tr><td colspan='13'>No facility reservations found</td></tr>";
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="11" style="text-align: right;"><strong>Total Amount:</strong></td>
                            <td colspan="2"><strong>₱<?php echo number_format($totalAmountFacility, 2); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="bottom-container">
                <button id="exportBtn" class="export-btn">Export to PDF</button>
                <div class="total-amount">
                    Grand Total: <?php echo number_format($totalAmount + $totalAmountFacility, 2); ?>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.14/jspdf.plugin.autotable.min.js"></script>

    <script>
        function filterRoomDate(selectedDate) {
            window.location.href = `admin_nightaudit.php?date=${selectedDate}`;
        }

        document.getElementById('selectAllRoom').addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('#dataTable .row-select');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked; // Set each checkbox to the state of the Select All checkbox
            });
        });

        // Separate Select All for Facility checkboxes
        document.getElementById('selectAllFacility').addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('#facilityTable .row-select');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked; // Set each checkbox to the state of the Select All checkbox
            });
        });

        function filterRooms() {
            const monthInput = document.getElementById('monthPicker');
            const selectedMonth = monthInput.value;
            if (selectedMonth) {
                window.location.href = `admin_nightaudit.php?month=${selectedMonth}`;
            }
        }

        document.getElementById('todayBtn').addEventListener('click', function () {
            const today = new Date().toISOString().split('T')[0];
            window.location.href = `admin_nightaudit.php?date=${today}`;
        });

        document.getElementById('exportBtn').addEventListener('click', async function () {
            try {
                const { jsPDF } = window.jspdf;
                // Initialize PDF in landscape orientation
                const doc = new jsPDF({
                    orientation: 'landscape',
                    unit: 'mm',
                    format: 'a4'
                });

                // Get selected rows from room table
                const selectedRoomRows = Array.from(document.querySelectorAll('#dataTable .row-select:checked')).map(checkbox => {
                    const row = checkbox.closest('tr');
                    return Array.from(row.cells).map(cell => cell.innerText);
                });

                // Get selected rows from facility table
                const selectedFacilityRows = Array.from(document.querySelectorAll('#facilityTable .row-select:checked')).map(checkbox => {
                    const row = checkbox.closest('tr');
                    return Array.from(row.cells).map(cell => cell.innerText);
                });

                if (selectedRoomRows.length === 0 && selectedFacilityRows.length === 0) {
                    swal("No Selection", "Please select at least one row from either table to export.", "warning");
                    return;
                }

                // Add title
                doc.setFontSize(18);
                doc.text('Night Audit Report', 20, 20);

                // Add horizontal line under title
                doc.setLineWidth(0.5);
                doc.line(20, 25, 270, 25); // Adjust width (270) based on your needs


                let currentY = 40;

                // Add room reservations if any selected
                if (selectedRoomRows.length > 0) {
                    doc.setFontSize(14);
                    doc.text('Room Reservations', 20, currentY);
                    
                    doc.autoTable({
                        startY: currentY + 5,
                        head: [['Room', 'Guest Name', 'Address', 'Contact', 'Check-in', 'Check-out', 'Adult', 'Child', 'Accompany', 'Mode of Payment', 'Room Rate', 'Status']],
                        body: selectedRoomRows.map(row => row.slice(1)), // Remove checkbox column
                        styles: { 
                            fontSize: 8,
                            cellPadding: 2
                        },
                        headStyles: { 
                            fillColor: [28, 37, 49],
                            fontSize: 8,
                            fontStyle: 'bold',
                            halign: 'center'
                        }
                    });

                    currentY = doc.lastAutoTable.finalY + 15;
                }

                // Add facility reservations if any selected
                if (selectedFacilityRows.length > 0) {
                    doc.setFontSize(14);
                    doc.text('Facility Reservations', 20, currentY);

                    doc.autoTable({
                        startY: currentY + 5,
                        head: [['Facility Name', 'Guest Name', 'Address', 'Contact', 'Guest Category', 'Event', 'Total Pax', 'Check-in', 'Check-out', 'Mode of Payment', 'Rate', 'Status']],
                        body: selectedFacilityRows.map(row => row.slice(1)), // Remove checkbox column
                        styles: { 
                            fontSize: 8,
                            cellPadding: 2
                        },
                        headStyles: { 
                            fillColor: [28, 37, 49],
                            fontSize: 8,
                            fontStyle: 'bold',
                            halign: 'center'
                        }
                    });
                }

                // Calculate and add total amounts
                const roomTotal = selectedRoomRows.reduce((sum, row) => {
                    // For room reservations, amount is in the Room Rate column (index 11)
                    console.log("Room amount:", row[11]); // Debug log
                    const amount = parseFloat(row[11].replace(/[^0-9]/g, '')) || 0;
                    return sum + amount;
                }, 0);

                const facilityTotal = selectedFacilityRows.reduce((sum, row) => {
                    // For facility reservations, amount is in the Rate column (index 11)
                    console.log("Facility amount:", row[11]); // Debug log
                    const amount = parseFloat(row[11].replace(/[^0-9]/g, '')) || 0;
                    return sum + amount;
                }, 0);

                const grandTotal = roomTotal + facilityTotal;
                console.log("Room total:", roomTotal); // Debug log
                console.log("Facility total:", facilityTotal); // Debug log
                console.log("Grand total:", grandTotal); // Debug log

                const finalY = doc.lastAutoTable ? doc.lastAutoTable.finalY + 10 : currentY;
                doc.setFontSize(10);
                doc.text(`Grand Total: ₱${grandTotal.toFixed(2)}`, 20, finalY);

                doc.save('Night_Audit_Report.pdf');

            } catch (error) {
                console.error('Detailed error:', error);
                swal("Error", "Failed to generate PDF: " + error.message, "error");
            }
        });


    </script>

</body>
<style>
    main {
        position: relative;
        left: 265px;
        width: 82%;
        transition: all 0.3s ease;
        padding: 30px 30px;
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

    .horizontal-box {
        border-radius: 5px;
    }

    .four-box-container {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin: 5px 0 0 0;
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

    #monthPicker,
    #roomStatusFilter {
        padding: 5px 5px;
        border-radius: 5px;
        font-size: 12px;
        margin-right: 8px;
        cursor: pointer;
        border: 1px solid gray;
    }

    .filter-container {
        margin-right: 20px;
    }

    .data-table,
    #facilityTable {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .data-table th,
    #facilityTable th {
        background-color: #f4f4f4;
    }

    #dataTable td {
        font-size: 14px;
        white-space: nowrap;
        padding: 25px;
    }

    #facilityTable {
        margin-top: 20px;
    }

    #facilityTable td {
        font-size: 14px;
        white-space: nowrap;
        padding: 25px;
    }

    #facilityTable th {
        padding: 12px;
        font-weight: 600;
    }

    #todayBtn {
        padding: 5px 15px;
        text-decoration: none;
        color: #fff;
        background-color: #1c2531;
        border-radius: 5px;
        border: none;
        transition: 0.3s ease;
        font-size: 12px;
        cursor: pointer;
    }

    .export-btn {
        border-radius: 50px;
        padding: 13px 20px;
        background-color: #01968F;
        border: none;
        cursor: pointer;
        color: white;
        margin-top: 20px;
    }

    .bottom-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .first-total {
        display: flex;
        align-items: center;
        justify-content: end;
    }

    /* Add new styles for the status badge */
    .status-badge {
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-badge.checkout {
        background-color: #d4edda;
        color: #155724;
    }

    /* Table styles */
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background-color: white;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .data-table th,
    .data-table td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    .data-table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }

    .data-table tbody tr:hover {
        background-color: #f5f5f5;
    }

    .data-table tfoot {
        background-color: #f8f9fa;
        font-weight: bold;
    }

    /* Export button styles */
    .export-btn {
        background-color: #01968F;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        transition: background-color 0.3s;
    }

    .export-btn:hover {
        background-color: #017a74;
    }

    /* Filter container styles */
    .filter-container {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .filter-container input {
        padding: 5px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    #todayBtn {
        background-color: #1c2531;
        color: white;
        border: none;
        padding: 5px 15px;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    #todayBtn:hover {
        background-color: #0175FE;
    }

    .bottom-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 10px;

    }

    .export-btn {
        background-color: #01968F;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        transition: background-color 0.3s;
    }

    .export-btn:hover {
        background-color: #017a74;
    }

    .total-amount {
        font-size: 16px;
        font-weight: bold;
        color: #333;
        padding: 20px 30px;
        background-color: #f8f9fa;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .table-responsive {
        overflow-x: auto;
        /* Enable horizontal scrolling */
        margin-bottom: 20px;
        /* Optional: add some space below the table */
    }

    .data-table {
        min-width: 800px;
        /* Set a minimum width for the table */
    }
</style>

</html>