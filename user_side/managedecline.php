<?php
session_start();
include('../session/sessioncheck.php');
include '../php/connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

// Get user information
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT fullname, email, phone, permission, profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($full_name, $email, $contact_number, $permission, $profile_picture);
$stmt->fetch();
$stmt->close();
?>

<?php include 'user-include/user_head.php'; ?>

<body>
    <?php include 'user-include/user_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'user-include/user_header.php'; ?>
        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Cancelled Booking History</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                All of your cancelled bookings in one place.
            </div>
            <div class="tab-container">
                <a href="managebooking.php">
                    <div class="tab">
                        Reserved
                    </div>
                </a>
                <a href="managecheckin.php">
                    <div class="tab">
                        Checkin
                    </div>
                </a>
                <a href="managecheckout.php">
                    <div class="tab">
                        Checkout
                    </div>
                </a>
                <a href="managecancel.php">
                    <div class="tab ">
                        Cancelled
                    </div>
                </a>
                <a href="managedecline.php">
                    <div class="tab active">
                        Declined
                    </div>
                </a>
                <div class="breadcrumb" style="font-size: 14.5px; margin-left: 33%;">
                    <a class="active" href="managebooking.php" style="color: #0175FE">Manage Booking</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Declined</span>
                </div>
            </div>
            <div class="box-info-container">
                <div class="horizontal-box" style="width: 100%; margin-top: -15px;">
                    <table id="bookingTable">
                        <thead>
                            <tr>
                                <th>Book Category</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $user_email = $email;

                            $roomBookings = 0;
                            $facilityBookings = 0;

                            $sql = "SELECT COUNT(*) FROM declined_bookings WHERE email = ? AND status = 1";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("s", $user_email);
                            $stmt->execute();
                            $stmt->bind_result($roomBookings);
                            $stmt->fetch();
                            $stmt->close();

                            // Check facility bookings
                            $sql = "SELECT COUNT(*) FROM declined_facility WHERE email = ? AND status = 1";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("s", $user_email);
                            $stmt->execute();
                            $stmt->bind_result($facilityBookings);
                            $stmt->fetch();
                            $stmt->close();

                            if ($roomBookings > 0 || $facilityBookings > 0) {
                                if ($roomBookings > 0) {
                                    $sql = "SELECT dec_id, email, roomnumber, checkin, checkout, amount FROM declined_bookings WHERE email = ? AND status = 1";
                                    $stmt = $conn->prepare($sql);
                                    $stmt->bind_param("s", $user_email); // Bind email as a string
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td style='text-align: center;'>" . htmlspecialchars($row['roomnumber']) . "</td>";
                                        echo "<td style='text-align: center;'>" . htmlspecialchars($row['checkin']) . "</td>";
                                        echo "<td style='text-align: center;'>" . htmlspecialchars($row['checkout']) . "</td>";
                                        echo "<td style='text-align: center;'>" . htmlspecialchars($row['amount']) . "</td>";
                                        echo "<td style='text-align: center;'>";
                                        $status = "Declined";
                                        echo "<span style='color: #FF0000; font-weight: bold;'>$status</span>";
                                        echo "</td>";
                                        echo "</tr>";
                                    }

                                }

                                if ($facilityBookings > 0) {
                                    $sql = "SELECT dec_fa_id, email, facilityname, checkin, checkout, amount FROM declined_facility WHERE email = ? and status = 1";
                                    $stmt = $conn->prepare($sql);
                                    $stmt->bind_param("s", $user_email); // Bind email as a string
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td style='text-align: center;'>" . htmlspecialchars($row['facilityname']) . "</td>";
                                        echo "<td style='text-align: center;'>" . htmlspecialchars($row['checkin']) . "</td>";
                                        echo "<td style='text-align: center;'>" . htmlspecialchars($row['checkout']) . "</td>";
                                        echo "<td style='text-align: center;'>" . htmlspecialchars($row['amount']) . "</td>";
                                        echo "<td style='text-align: center;'>";
                                        $status = "Declined";
                                        echo "<span style='color: #FF0000; font-weight: bold;'>$status</span>";
                                        echo "</td>";
                                        echo "</tr>";

                                    }

                                }
                            } else {
                                echo "<tr class='del-mes'><td colspan='6'>No cancelled booking yet</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Cancel Room Booking Modal -->
    <div id="cancelModal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:1000;">
        <div
            style="position:relative;top: -70px; background-color:white; margin:15% auto; padding:20px; width: 45%; border-radius:5px;">
            <div class="cancel-header">
                <h2>Cancel Booking</h2>
            </div>
            <input type="hidden" id="editRoomId" name="roomId">
            <div style="margin-bottom: 10px;">
                <div class="cancel-des">
                    <span style="font-size: 14px;
    color: #8b8b8b;">Select a reason for cancellation:</span>
                </div>
                <div class="reason">
                    <label style="display: block; width: 100%;"><input type="radio" name="reason"
                            value="Change of plans"> Change of plans</label>
                    <label style="display: block; width: 100%;"><input type="radio" name="reason"
                            value="Personal reasons"> Personal reasons</label>
                    <label style="display: block; width: 100%;"><input type="radio" name="reason"
                            value="Found a better option"> Found a better option</label>
                </div>
                <div class="reason">
                    <label style="display: block; width: 100%;"><input type="radio" name="reason" value="Health issues">
                        Health issues</label>
                    <label style="display: block; width: 100%;"><input type="radio" name="reason"
                            value="Travel Restrictions"> Travel Restrictions</label>
                    <label style="display: block; width: 100%;"><input type="radio" name="reason"
                            value="Weather Conditions"> Weather Conditions</label>
                </div>
                <div class="reason">
                    <label style="display: block; width: 100%;"><input type="radio" name="reason"
                            value="Financial Issues"> Financial Issues</label>
                    <label style="display: block; width: 100%;"><input type="radio" name="reason"
                            value="Work Commitments"> Work Commitments</label>
                    <label style="display: block; width: 100%;"><input type="radio" name="reason"
                            value="Transportation Issues"> Transportation Issues</label>
                </div>
                <div class="reason">
                    <label style="display: block; width: 100%;"><input type="radio" name="reason" value="Other">
                        Other</label>
                </div>
            </div>
            <textarea id="cancelReason" placeholder="Enter reason for cancellation" name="reason" rows="4"
                style="width:100%; margin-bottom: 10px;"></textarea>
            <div class="cancel-footer">
                <span style="font-size: 12px; color: #8b8b8b;">Note: Your payment cannot be refunded.</span>
                <div class="cancel-btn">
                    <button onclick="submitCancellation()"
                        style="background-color: #01968F; color: white; border: none; border-radius: 5px; padding: 10px 15px; cursor: pointer;">Submit</button>
                    <button onclick="closeModal()"
                        style="background-color: grey; color: white; border: none; border-radius: 5px; padding: 10px 15px; cursor: pointer;">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Facility Cancel Booking Modal -->
    <div id="facilityCancelModal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:1000;">
        <div style="background-color:white; margin:15% auto; padding:20px; width:300px; border-radius:5px;">
            <h3>Cancel Facility Booking</h3>
            <input type="hidden" id="editFacilityId" name="facilityId">
            <textarea id="facilityCancelReason" placeholder="Enter reason for cancellation" name="reason" rows="4"
                style="width:100%;"></textarea><br><br>
            <span style="font-size: 12px; color: #8b8b8b;">Note: Your payment cannot be refunded.</span>
            <button onclick="submitFacilityCancellation()"
                style="background-color: #01968F; color: white; border: none; border-radius: 5px; padding: 10px 15px; cursor: pointer;">Submit</button>
            <button onclick="closeFacilityModal()"
                style="background-color: grey; color: white; border: none; border-radius: 5px; padding: 10px 15px; cursor: pointer;">Close</button>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js" crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>
    <script>
        function openViewModal(roomId) {
            document.getElementById('cancelModal').style.display = 'block';
            document.getElementById('cancelModal').setAttribute('data-room-id', roomId);
        }

        function closeModal() {
            document.getElementById('cancelModal').style.display = 'none';
        }

        function submitCancellation() {
            const roomId = document.getElementById('cancelModal').getAttribute('data-room-id');
            const reason = document.querySelector('input[name="reason"]:checked') ? document.querySelector('input[name="reason"]:checked').value : '';
            const textareaReason = document.getElementById('cancelReason').value.trim();

            // Check if either the radio button or the textarea has a value
            if (!reason && !textareaReason) {
                alert('Please select a reason for cancellation or provide a reason in the text area.');
                return; // Prevent submission if both are empty
            }

            console.log('Room ID:', roomId); // Debugging line
            console.log('Cancellation Reason:', reason || textareaReason); // Debugging line

            $.ajax({
                type: "POST",
                url: "process_cancellation.php",
                data: {
                    room_id: roomId,
                    cancellation_reason: reason || textareaReason // Send either the radio button value or the textarea value
                },
                success: function (response) {
                    const data = JSON.parse(response); // Parse JSON response from server

                    console.log('Response from server:', data);

                    if (data.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            if (data.reload) {
                                location.reload();
                            }
                        });
                    } else {
                        alert(data.message); // Show error message
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error occurred:', error);
                    alert('An error occurred while processing your request. Please try again.');
                }
            });
        }

        function openViewFacilityModal(facilityId) {
            document.getElementById('facilityCancelModal').style.display = 'block';
            document.getElementById('facilityCancelModal').setAttribute('data-facility-id', facilityId);
        }

        function closeFacilityModal() {
            document.getElementById('facilityCancelModal').style.display = 'none';
        }

        function submitFacilityCancellation() {
            const facilityId = document.getElementById('facilityCancelModal').getAttribute('data-facility-id');
            const reason = document.getElementById('facilityCancelReason').value;

            console.log('Facility ID:', facilityId); // Debugging line
            console.log('Cancellation Reason:', reason); // Debugging line

            $.ajax({
                type: "POST",
                url: "process_facility_cancellation.php",
                data: {
                    facility_id: facilityId,
                    cancellation_reason: reason // Sending cancellation reason to the server
                },
                success: function (response) {
                    const data = JSON.parse(response); // Parse JSON response from server

                    console.log('Response from server:', data);

                    if (data.status === 'success') {
                        alert(data.message); // Show success message
                        closeFacilityModal(); // Close modal
                    } else {
                        alert(data.message); // Show error message
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error occurred:', error);
                    alert('An error occurred while processing your request. Please try again.');
                }
            });
        }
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

    .form-group input {
        margin-bottom: 10px;
    }

    .settings-form .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: bold;
        font-size: 17px;
    }

    .settings-form .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 0px;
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

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        float: right;
        margin-left: 5%;
        margin-bottom: 15px;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        float: right;
        margin-left: 30%;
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

    #bookingTable {
        width: 100%;
        border-collapse: collapse;
    }

    #bookingTable th {
        background-color: #f4f4f4;
    }

    #bookingTable th {
        position: relative;
    }

    th {
        text-align: center;
        background-color: #dddddd;
        padding: 8px;
        white-space: nowrap;
    }

    #bookingTable td {
        font-size: 14px;
        padding: 13px 17px;
    }

    td {
        border: 1px solid #dddddd;
        text-align: center;
        padding: 20px;
    }

    #bookingTable td a {
        color: #007bff;
        text-decoration: none;
    }

    #bookingTable td a:hover {
        text-decoration: underline;
    }

    .reason {
        display: flex;
        gap: 10px;
        margin-bottom: 25px;
        align-items: center;
    }

    .reason label {
        font-size: 15px;
    }

    .cancel-header {
        margin-bottom: 5px;
    }

    .cancel-des {
        margin-bottom: 20px;
    }

    .cancel-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>