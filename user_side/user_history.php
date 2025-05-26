<?php
session_start();
include('../session/sessioncheck.php');
include '../php/connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT fullname, email, phone, permission, profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($full_name, $email, $contact_number, $permission, $profile_picture);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<?php include 'user-include/user_head.php'; ?>

<body>
    <?php include 'user-include/user_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'user-include/user_header.php'; ?>
        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Transaction History</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                <span>This section allows guests to see all their past transactions with the hostel
                </span>
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="settings.php" style="color: #0175FE">Settings</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Transaction History</span>
                </div>
            </div>
            <div class="tab-container">
                <a href="user_history.php">
                    <div class="tab active">
                        Room
                    </div>
                </a>
                <a href="user_history_facility.php">
                    <div class="tab">
                        Facility
                    </div>
                </a>
            </div>
            <div class="flex-container">
                <div class="sidebar-settings">
                    <div class="settings-links">
                        <ul>
                            <div class="links">
                                <li><a href="user_profile.php">View Profile<i class="fa-solid fa-chevron-right"></i></a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="user_account.php">Account Settings<i
                                            class="fa-solid fa-chevron-right"></i></a>
                                </li>
                            </div>
                            <div class="links">
                                <li class="active"><a href="user_history.php" style="white-space: nowrap;">Transaction
                                        History<i class="fa-solid fa-chevron-right"></i></a>
                                </li>
                            </div>
                            <div class="links">
                                <li><a href="../website/homepage.php">Go to Website<i
                                            class="fa-solid fa-chevron-right"></i></a></li>
                            </div>
                        </ul>
                    </div>
                </div>
                <div class="main-content">
                    <div class="settings-form-container">
                        <table id="dataTable" class="data-table">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAllRoom"></th>
                                    <th>Room Number</th>
                                    <th>Fullname</th>
                                    <th>Checkin</th>
                                    <th>Checkout</th>
                                    <th>Adult</th>
                                    <th>Child</th>
                                    <th>Room Rate</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Reopen connection since it was closed earlier
                                include '../php/connection.php';

                                $totalAmount = 0;

                                $sql = "SELECT roomnumber, checkin, fullname, checkout, Totalguest, amount, numchild, status, address, email
                                       FROM room_reservation 
                                       WHERE email = ? AND (status = 'checkout' OR status = 'checkin' OR status = 'Reserved') 
                                       AND reservation_status IN (0, 1)";

                                if ($stmt = $conn->prepare($sql)) {
                                    $stmt->bind_param("s", $email);
                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $totalAmount += $row['amount'];
                                            echo "<tr>";
                                            echo "<td><input type='checkbox' class='row-select' data-roomnumber='" . htmlspecialchars($row['roomnumber']) . "'></td>";
                                            echo "<td>" . htmlspecialchars($row['roomnumber']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['checkin']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['checkout']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['Totalguest']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['numchild']) . "</td>";
                                            echo "<td>₱" . htmlspecialchars($row['amount']) . "</td>";
                                            echo "<td><span class='status-badge checkout'>Paid</span></td>";
                                            echo "<td style='display:none;'>" . htmlspecialchars($row['address']) . "</td>";//9
                                            echo "<td style='display:none;'>" . htmlspecialchars($row['email']) . "</td>";//9


                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='9'>No transactions found</td></tr>";
                                    }
                                    $stmt->close();
                                }
                                $conn->close();
                                ?>
                            </tbody>
                        </table>
                        <div class="bottom-container">
                            <button id="exportBtn" class="export-btn">Export to PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js" crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.14/jspdf.plugin.autotable.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.querySelector('.settings-form-container');

            function checkScroll() {
                if (container.scrollWidth > container.clientWidth) {
                    container.classList.add('has-scroll');
                } else {
                    container.classList.remove('has-scroll');
                }
            }

            container.addEventListener('scroll', checkScroll);
            window.addEventListener('resize', checkScroll);
            checkScroll();
        });
    </script>
    <script>
        document.getElementById('selectAllRoom').addEventListener('change', function () {
            this.checked = false;
            alert('Please select only one transaction to export.');
        });

        document.querySelectorAll('.row-select').forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                if (this.checked) {
                    document.querySelectorAll('.row-select').forEach(cb => {
                        if (cb !== this) cb.checked = false;
                    });
                }
            });
        });

        document.getElementById('exportBtn').addEventListener('click', async function () {
            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();

                const selectedCheckbox = document.querySelector('.row-select:checked');
                if (!selectedCheckbox) {
                    Swal.fire({
                        title: 'Selection Required',
                        text: 'Please select one transaction to export.',
                        icon: 'warning'
                    });
                    return;
                }

                const row = selectedCheckbox.closest('tr');
                const rowData = Array.from(row.cells).map(cell => cell.textContent.trim());

                // Add header with logo
                doc.setFillColor(31, 37, 47);
                doc.rect(0, 0, doc.internal.pageSize.width, 47, 'F');

                // Logo
                const img = new Image();
                img.src = '../assets/img/navlogo.png';
                await new Promise((resolve) => {
                    img.onload = resolve;
                    img.onerror = resolve;
                });
                doc.addImage(img, 'PNG', 13, 18, 50, 17);

                // Header text
                doc.setTextColor(255, 255, 255);
                doc.setFontSize(30);
                doc.setFont('times', 'bold');
                doc.text('HOSTEL RECEIPT', doc.internal.pageSize.width / 1.7, 20, { align: 'center' });
                
                // Contact info
                doc.setFontSize(10);
                doc.text('CAVITE STATE UNIVERSITY CCAT CAMPUS', doc.internal.pageSize.width / 1.7, 27, { align: 'center' });
                doc.text('Tejero Convention, Rosario, Cavite', doc.internal.pageSize.width / 1.7, 32, { align: 'center' });
                doc.text('(046) 123-4567 | cvsu.edu.ph', doc.internal.pageSize.width / 1.7, 37.5, { align: 'center' });

                // Reset text color for content
                doc.setTextColor(0, 0, 0);

                // Customer details
                doc.setFontSize(12);
                doc.setFont('times', 'bold');
                doc.text('BILL TO', 20, 55);

                const yStart = 65;
                doc.setFont('times', 'bold');
                doc.text(`Name: ${rowData[2]}`, 20, yStart);
                doc.text(`Room Number: ${rowData[1]}`, 20, yStart + 10);
                doc.text(`Check In: ${rowData[3]}`, 20, yStart + 20);
                doc.text(`Check Out: ${rowData[4]}`, 20, yStart + 30);

                // Create table
                doc.autoTable({
                    startY: 120,
                    head: [['Room Number', 'Guest Name', 'Check-in', 'Check-out', 'Adult', 'Child', 'Amount', 'Status']],
                    body: [[
                        rowData[1],
                        rowData[2],
                        rowData[3],
                        rowData[4],
                        rowData[5],
                        rowData[6],
                        rowData[7],
                        'Paid'
                    ]],
                    styles: { fontSize: 10 },
                    headStyles: { fillColor: [31, 37, 47] }
                });

                // Signature lines
                const signatureY = doc.internal.pageSize.height - 30;
                doc.line(20, signatureY, 90, signatureY);
                doc.line(120, signatureY, 190, signatureY);
                doc.text("Cashier's Signature", 30, signatureY + 10);
                doc.text("Customer's Signature", 130, signatureY + 10);

                // Save PDF
                const fileName = `Receipt_${rowData[2].replace(/[^a-zA-Z0-9]/g, '_')}.pdf`;
                doc.save(fileName);

            } catch (error) {
                Swal.fire({
                    title: 'Error',
                    text: 'Failed to generate PDF: ' + error.message,
                    icon: 'error'
                });
            }
        });

    </script>
</body>

<style>
    body {
        box-sizing: border-box;
    }

    main {
        position: relative;
        left: 255px;
        width: 83%;
        transition: all 0.3s ease;
        padding: 27px 30px 0 35px;
    }

    .flex-container {
        display: flex;
        gap: 20px;
    }

    .sidebar-settings {
        display: flex;
        flex-direction: column;
        width: 230px;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 35px 15px 15px 15px;
        align-items: center;
        justify-content: center;
    }

    .settings-links {
        width: 100%
    }

    .settings-links ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .settings-links li {
        margin-bottom: 10px;
        text-align: center;
    }

    .settings-links a {
        text-decoration: none;
        color: #333;
        padding: 10px 15px;
        border-radius: 5px;
        transition: 0.3s;
    }

    .settings-links a:hover {
        background-color: #ddd;
    }

    .settings-links .links {
        margin-bottom: 30px;
    }

    .main-content {
        flex: 1;
        padding: 25px;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .form-group {
        display: flex;
        flex-direction: column;
        margin-bottom: 15px;
        width: 100%;
    }


    .form-group input {
        margin-bottom: 10px;
    }

    .settings-form .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: bold;
        font-size: 15px;
    }

    .settings-form .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 0px;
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

    .links {
        border-bottom: 1px solid #ccc;
    }

    .links:last-child {
        border-bottom: none;
    }

    .links i {
        font-size: 12px;
    }

    .links li a {
        display: flex;
        align-items: center;
        gap: 20px;
        font-size: 15px;
        font-weight: 600;
        padding: 15px 20px;
        transition: all 0.3s;
        justify-content: space-between;
    }

    .links .active a {
        background-color: #1c2531;
        color: white;
        border-radius: 10px 10px 10px 10px;
    }

    .button-container {
        display: flex;
        justify-content: end;
    }

    button {
        border-radius: 50px;
        padding: 13px 30px;
        background-color: #01968F;
        border: none;
        cursor: pointer;
        text-decoration: none;
        color: white;
    }

    #current-profile-picture {
        border: 2px solid #01968F;
        /* Add a border around the profile picture */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        /* Add shadow for depth */
        transition: transform 0.3s;
        /* Smooth transition for hover effect */
    }

    #current-profile-picture:hover {
        transform: scale(1.05);
        /* Slightly enlarge on hover */
    }

    .form-group input[type="file"] {
        margin-top: 10px;
        /* Space between the image and the file input */
        padding: 5px;
        /* Add padding for better touch targets */
        border: 1px solid #ddd;
        /* Border for the file input */
        border-radius: 5px;
        /* Rounded corners */
        background-color: #f9f9f9;
        /* Light background for the input */
    }

    nav .form-group input {
        width: 100%;
        background-color: white;
        border-radius: 5px;
        border: 1px solid var(--secondary-color);
        outline: none;
        padding: 10px 36px 10px 16px;
        transition: all 0.3s ease;
        margin-top: 40px;
        display: flex;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    th,
    td {
        white-space: nowrap;
    }

    td {
        font-size: 14px;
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

    .bottom-container {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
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

    .tab-container {
        display: flex;
        margin-left: 24%;
        margin-top: 5px;
        margin-bottom: 1px;
    }

    .tab-container .tab.active {
        background-color: #01968F;
        color: white;
    }

    .tab-container .tab {
        padding: 8px 26px;
        text-align: center;
        cursor: pointer;
        border: 1px solid transparent;
        border-radius: 10px 10px 0 0;
        margin-right: 21px;
        transition: 0.3s;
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

    @media (max-width: 425px) {
        #main-content {
            width: 100%;
            overflow-x: hidden;
        }

        main {
            position: relative;
            width: 106%;
            transition: all 0.3s ease;
            padding: 30px 30px;
            left: -3%;
        }

        .breadcrumb {
            display: none;
        }

        /* Header Sections */
        .box-container-title {
            padding: 0;
        }

        .box-container-title span {
            font-size: 20px !important;
        }

        .four-box-container {
            padding: 0;
            flex-direction: column;
            gap: 10px;
        }

        .four-box-container span {
            font-size: 12px;
        }

        /* Tab Container */
        .tab-container {
            display: flex;
            gap: 10px;
            margin-left: 20px;
            overflow-x: auto;
            padding: 0;
            -webkit-overflow-scrolling: touch;
        }

        .tab-container .tab {
            margin: 0;
        }

        .tab {
            padding: 10px 20px;
            font-size: 14px;
            white-space: nowrap;
            border-radius: 20px;
            background: #f5f5f5;
        }

        .tab.active {
            background: #0175FE;
            color: white;
        }

        /* Flex Container Layout */
        .flex-container {
            flex-direction: column-reverse;
            gap: 20px;
        }

        /* Sidebar */
        .sidebar-settings {
            width: 100%;
            margin-bottom: 15px;
        }

        .settings-links ul {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 0;
        }

        /* Main Content Area */
        .main-content {
            width: 100%;
            padding: 0;
        }

        .settings-form-container {
            padding: 10px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        /* Table Styling */
        .data-table {
            width: 100%;
            font-size: 12px;
            border-collapse: collapse;
            min-width: 600px;
            /* Ensure horizontal scroll for small screens */
        }

        .data-table thead {
            background-color: #f8f9fa;
        }

        .data-table th {
            padding: 12px 8px;
            text-align: left;
            font-weight: 600;
            color: #333;
            white-space: nowrap;
        }

        nav .form-group input {
            display: none;
        }

        .data-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #eee;
            white-space: nowrap;
        }

        /* Checkbox Styling */
        .data-table input[type="checkbox"] {
            width: 16px;
            height: 16px;
            margin: 0;
            vertical-align: middle;
        }

        /* Status Badge */
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
        }

        .status-badge.checkout {
            background-color: #e6f4ea;
            color: #1e7e34;
        }

        /* Bottom Container */
        .bottom-container {
            margin-top: 20px;
            padding: 10px;
            display: flex;
            justify-content: flex-start;
        }

        .data-table td {
            font-size: 13px;
        }

        .export-btn {
            padding: 10px 20px;
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 12px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        /* Table Container Scroll Indicator */
        .settings-form-container::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 30px;
            background: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.9));
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .settings-form-container.has-scroll::after {
            opacity: 1;
        }

        /* Scrollbar Styling */
        .settings-form-container::-webkit-scrollbar {
            height: 4px;
        }

        .settings-form-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .settings-form-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        /* Loading State */
        .data-table.loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Empty State */
        .data-table tr td[colspan="9"] {
            text-align: center;
            padding: 30px;
            color: #666;
        }
    }

    /* Touch Device Optimizations */
    @media (max-width: 425px) and (hover: none) {
        .export-btn:active {
            opacity: 0.8;
            transform: scale(0.98);
        }

        .tab:active {
            opacity: 0.9;
        }

        /* Improve touch targets */
        .tab,
        .export-btn,
        .data-table td,
        .data-table th {
            min-height: 44px;
        }
    }
</style>