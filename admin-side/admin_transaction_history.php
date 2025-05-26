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
<title> Transaction History | Hostel Management </title>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Transaction History</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                <span>Full access to detailed information on all past transactions.</span>

            </div>
            <div class="tab-container">
                <a href="admin_transaction_history.php">
                    <div class="tab active">
                        Room
                    </div>
                </a>
                <a href="admin_transaction_facility.php">
                    <div class="tab">
                        Facility
                    </div>
                </a>
                <div class="breadcrumb" style="font-size: 14.5px; margin-left: 18%;">
                    <div class="filter-container" style="color: black;">
                        <span style="margin-right: 10px;">Monthly:</span>
                        <input type="month" id="monthPicker" onchange="filterRooms()">
                        <span style="margin-right: 10px;">Daily:</span>
                        <input type="date" id="roomStatusFilter" onchange="filterRoomDate(this.value)">
                        <button id="todayBtn">Today</button>
                    </div>
                    <a class="active" href="admin_transaction_history.php" style="color: #0175FE">Reports</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Transaction History</span>
                </div>
            </div>
            <table id="dataTable" class="data-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAllRoom"></th>
                        <th>Guest Name</th>
                        <th>Email</th>
                        <th>Room Number</th>
                        <th>Check-in Date</th>
                        <th>Check-out Date</th>
                        <th>Total Guest</th>
                        <th>Room Rate</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $month = isset($_GET['month']) ? $_GET['month'] : '';
                    $date = isset($_GET['date']) ? $_GET['date'] : '';

                    $totalAmount = 0;

                    $sql = "SELECT roomnumber, fullname, email, checkin, checkout, Totalguest, amount, status 
                           FROM room_reservation 
                           WHERE (status = 'checkout' OR status = 'Done') AND reservation_status IN (0, 1)";
                    $sqlSum = "SELECT SUM(amount) AS total_amount 
                             FROM room_reservation 
                             WHERE (status = 'checkout' OR status = 'Done')  AND reservation_status IN (0, 1)";

                    if ($month) {
                        $sql .= " AND DATE_FORMAT(checkout, '%Y-%m') = '$month'";
                        $sqlSum .= " AND DATE_FORMAT(checkout, '%Y-%m') = '$month'";
                    } elseif ($date) {
                        $sql .= " AND checkout = '$date'";
                        $sqlSum .= " AND checkout = '$date'";
                    }

                    $resultSum = $conn->query($sqlSum);
                    if ($resultSum->num_rows > 0) {
                        $rowSum = $resultSum->fetch_assoc();
                        $totalAmount = $rowSum['total_amount'];
                    }

                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td><input type='checkbox' class='row-select' data-roomnumber='" . htmlspecialchars($row['roomnumber']) . "'></td>";
                            echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['roomnumber']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['checkin']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['checkout']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['Totalguest']) . "</td>";
                            echo "<td>₱" . htmlspecialchars($row['amount']) . "</td>";
                            echo "<td><span class='status-badge checkout'>Paid</span></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>No transactions found for the selected period</td></tr>";
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7" style="text-align: right;"><strong>Total Amount:</strong></td>
                        <td colspan="2"><strong>₱<?php echo number_format($totalAmount, 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
            <div class="bottom-container">
                <button id="exportBtn" class="export-btn">Export to PDF</button>
            </div>
        </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.14/jspdf.plugin.autotable.min.js"></script>

    <script>

        document.getElementById('selectAllRoom').addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('#dataTable .row-select');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked; // Set each checkbox to the state of the Select All checkbox
            });
        });

        document.getElementById('exportBtn').addEventListener('click', async function () {
            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();

                const selectedRows = Array.from(document.querySelectorAll('#dataTable .row-select:checked')).map(checkbox => {
                    const row = checkbox.closest('tr');
                    return {
                        data: Array.from(row.cells).map(cell => cell.innerText),
                        fullname: row.cells[1].innerText
                    };
                });

                if (selectedRows.length === 0) {
                    alert('Please select at least one row to export.');
                    return;
                }

                // Create header with title and logo
                const addHeader = () => {
                    // Add logo
                    try {
                        const img = new Image();
                        img.crossOrigin = "Anonymous"; // Add this line for CORS
                        img.src = '../logo.png';

                        // Wait for image to load before adding to PDF
                        return new Promise((resolve, reject) => {
                            img.onload = () => {
                                try {
                                    doc.addImage(img, 'PNG', 20, 10, 30, 30);

                                    // Add title next to logo
                                    doc.setFont('helvetica', 'bold');
                                    doc.setFontSize(24);
                                    doc.setTextColor(28, 37, 49);
                                    doc.text('Hostel: CCAT Hotel Management', 60, 30);

                                    // Add horizontal line
                                    doc.setDrawColor(28, 37, 49);
                                    doc.setLineWidth(0.5);
                                    doc.line(20, 45, 190, 45);

                                    resolve();
                                } catch (error) {
                                    console.error('Error in header creation:', error);
                                    reject(error);
                                }
                            };
                            img.onerror = (error) => {
                                console.error('Error loading image:', error);
                                // Continue without logo if image fails to load
                                try {
                                    // Add title without logo
                                    doc.setFont('helvetica', 'bold');
                                    doc.setFontSize(24);
                                    doc.setTextColor(28, 37, 49);
                                    doc.text('Hostel: CCAT Hotel Management', 20, 30);

                                    // Add horizontal line
                                    doc.setDrawColor(28, 37, 49);
                                    doc.setLineWidth(0.5);
                                    doc.line(20, 45, 190, 45);

                                    resolve();
                                } catch (error) {
                                    reject(error);
                                }
                            };
                        });
                    } catch (error) {
                        console.error('Error in addHeader:', error);
                        return Promise.reject(error);
                    }
                };

                // Wait for header to be added
                await addHeader();

                // Add table
                doc.autoTable({
                    startY: 60,
                    head: [['Guest Name', 'Email', 'Room Number', 'Check-in', 'Check-out', 'Total Guest', 'Amount', 'Status']],
                    body: selectedRows.map(row => row.data.slice(1)),
                    styles: {
                        fontSize: 8,
                        font: 'helvetica'
                    },
                    headStyles: {
                        fillColor: [28, 37, 49],
                        fontSize: 8,
                        font: 'helvetica',
                        fontStyle: 'bold'
                    },
                    margin: { top: 60 }
                });

                const fileName = 'Transaction_history.pdf';

                doc.save(fileName);

            } catch (error) {
                console.error('Detailed error:', error);
                alert('Error details: ' + error.message);
            }
        });

        function filterRoomDate(selectedDate) {
            window.location.href = `admin_transaction_history.php?date=${selectedDate}`;
        }

        function filterRooms() {
            const monthInput = document.getElementById('monthPicker');
            const selectedMonth = monthInput.value;
            if (selectedMonth) {
                window.location.href = `admin_transaction_history.php?month=${selectedMonth}`;
            }
        }

        document.getElementById('todayBtn').addEventListener('click', function () {
            const today = new Date().toISOString().split('T')[0];
            window.location.href = `admin_transaction_history.php?date=${today}`;
        });
    </script>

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
        }

        #facilityTable {
            margin-top: 20px;
        }

        #facilityTable td {
            font-size: 14px;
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

        .tab-container {
            display: flex;
            margin-left: 40px;
            margin-top: 20px;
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
    </style>
</body>

</html>