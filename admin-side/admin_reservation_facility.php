<?php
session_start();
include('../session/sessioncheck.php');

include 'php/connection.php';

$sql3 = "SELECT facilityname FROM add_facility_management";
$result3 = $conn->query($sql3);

$facilitynames = array();
if ($result3->num_rows > 0) {
    while ($row = $result3->fetch_assoc()) {
        $facilitynames[] = $row["facilityname"];
    }
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_picture);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<?php include 'admin-includes/admin_head.php'; ?>
<title> Facility Reservation | Hostel Management </title>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Facility Reservation Management</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                This section allows you to manage new reservations with easily. Add facility reservations
                tailored to the customer's specific needs.

            </div>
            <div class="tab-container">
                <a href="admin_reservation_room.php">
                    <div class="tab" id="roomInfoTab">
                        Add Room Reservation
                    </div>
                </a>
                <a href="admin_reservation_facility.php">
                    <div class="tab active" id="facilityInfoTab">
                        Add Facility Reservation
                    </div>
                </a>
                <div class="breadcrumb" style="font-size: 14.5px; margin-left: 41%;">
                    <a class="active" href="admin_reservation_room.php" style="color: #0175FE">Reservation</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Add Facility Reservation</span>
                </div>
            </div>
            <div class="horizontal-box" style="width: 100%; margin-top: -15px;">
                <div class="guest-details">
                    <form method="post" enctype="multipart/form-data">
                        <div class="guest-info-title">
                            <h2>Guest Details</h2>
                        </div>

                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>First Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="firstname" placeholder="Enter first name"
                                    required><br>
                            </div>

                            <div class="form-group">
                                <label>Middle Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="middlename"
                                    placeholder="Enter middle name" required><br>
                            </div>

                            <div class="form-group">
                                <label>Last Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="lastname" placeholder="Enter last name"
                                    required><br>
                            </div>

                            <div class="form-group">
                                <label>Email<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="email" placeholder="Enter email"
                                    required><br>
                            </div>
                        </div>

                        <div class="guest-info-row">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Address<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="address"
                                    placeholder="Enter complete address" required><br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Contact Number<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="phonenumber"
                                    placeholder="Enter contact number" required><br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Guest Category<span style="color:red"> *</span></label>
                                <select class="form-control" name="guest_category" required>
                                    <option value="">Select Guest Category</option>
                                    <option value="outside guest">Outside guest</option>
                                    <option value="inside guest">Inside guest</option>
                                </select><br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Event<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="event" placeholder="Enter event"
                                    required><br>
                            </div>
                        </div>

                        <div class="guest-info-row">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Number of guest<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="numguest"
                                    placeholder="Enter number of guests" required>
                            </div>

                            <div class="form-group" style="width: 24.4%;">
                                <label>Upload Valid ID<span style="color:red"> *</span></label>
                                <input type="file" name="photo_facility" id="photo_facility">
                            </div>
                        </div>
                        <div class="guest-info-title" style="margin-top: 20px;">
                            <h2>Facility Details</h2>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>Facility Name<span style="color:red"> *</span></label>
                                <Select class="form-control" name="facilityname" required>
                                    <option value="">Select Facility Name</option>
                                    <?php foreach ($facilitynames as $facilityname): ?>
                                        <option value="<?php echo htmlspecialchars($facilityname); ?>">
                                            <?php echo htmlspecialchars($facilityname); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Facility Type<span style="color:red"> *</span></label>
                                <input type="text" class="form-control" name="facility_type" id="facility-type" readonly required>
                            </div>

                            <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const facilityNameSelect = document.querySelector('select[name="facilityname"]');
                                const facilityTypeInput = document.getElementById('facility-type');

                                facilityNameSelect.addEventListener('change', function() {
                                    const selectedFacility = this.value;
                                    if(selectedFacility) {
                                        // Fetch facility type from database
                                        fetch(`admin_get_facility_type.php?facilityname=${encodeURIComponent(selectedFacility)}`)
                                            .then(response => response.text())
                                            .then(facilityType => {
                                                facilityTypeInput.value = facilityType;
                                            });
                                    } else {
                                        facilityTypeInput.value = '';
                                    }
                                });
                            });
                            </script>


                            <div class="form-group">
                                <label>Arrival Date<span style="color:red"> *</span></label>
                                <input class="form-control datetimepicker" type="date" name="checkin" id="checkin"
                                    required onchange="calculateDays()">
                            </div>

                            <div class="form-group">
                                <label>Departure Date<span style="color:red"> *</span></label>
                                <input class="form-control datetimepicker" type="date" name="checkout" id="checkout"
                                    required onchange="calculateDays()">
                            </div>
                        </div>

                        <div class="guest-info-row">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Amount<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="amount" readonly required>
                            </div>

                            <div class="form-group">
                                <p id="daysDisplay" class="text-center fw-bold"
                                    style="color: #007bff; align-items: center; justify-content:center;"></p>
                            </div>
                            
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const guestCategorySelect = document.querySelector('select[name="guest_category"]');
                                    const facilityNameSelect = document.querySelector('select[name="facilityname"]');
                                    const timeSlotSelect = document.getElementById('timeSlot');
                                    const amountInput = document.querySelector('input[name="amount"]');

                                    function updateTimeSlots() {
                                        const selectedCategory = guestCategorySelect.value;
                                        const selectedFacilityName = facilityNameSelect.value;
                                        
                                        // Reset time slot options
                                        timeSlotSelect.innerHTML = '<option value="">Select Time Slot</option>';

                                        if (selectedCategory && selectedFacilityName) {
                                            if (selectedCategory === 'outside guest') {
                                                if (selectedFacilityName === 'Hostel Function Hall') {
                                                    timeSlotSelect.innerHTML += `
                                                        <option value="3-4 hours" data-amount="6000">3-4 hours (₱6,000)</option>
                                                        <option value="5-8 hours" data-amount="10000">5-8 hours (₱10,000)</option>
                                                    `;
                                                } else if (selectedFacilityName === 'Hostel VIP Room') {
                                                    timeSlotSelect.innerHTML += `
                                                        <option value="3-4 hours" data-amount="4000">3-4 hours (₱4,000)</option>
                                                        <option value="5-8 hours" data-amount="6000">5-8 hours (₱6,000)</option>
                                                    `;
                                                } else {
                                                    timeSlotSelect.innerHTML += `
                                                        <option value="5-8 hours" data-amount="12000">5-8 hours (₱12,000)</option>
                                                    `;
                                                }
                                            } else if (selectedCategory === 'inside guest') {
                                                if (selectedFacilityName === 'Hostel Function Hall') {
                                                    timeSlotSelect.innerHTML += `
                                                        <option value="3-4 hours" data-amount="4000">3-4 hours (₱4,000)</option>
                                                        <option value="5-8 hours" data-amount="6000">5-8 hours (₱6,000)</option>
                                                    `;
                                                } else if (selectedFacilityName === 'Hostel VIP Room') {
                                                    timeSlotSelect.innerHTML += `
                                                        <option value="3-4 hours" data-amount="3000">3-4 hours (₱3,000)</option>
                                                        <option value="5-8 hours" data-amount="5000">5-8 hours (₱5,000)</option>
                                                    `;
                                                } else {
                                                    timeSlotSelect.innerHTML += `
                                                        <option value="5-8 hours" data-amount="8000">5-8 hours (₱8,000)</option>
                                                    `;
                                                }
                                            }
                                        }
                                    }

                                    function updateAmount() {
                                        const selectedOption = timeSlotSelect.options[timeSlotSelect.selectedIndex];
                                        if (selectedOption) {
                                            const amount = selectedOption.getAttribute('data-amount');
                                            amountInput.value = amount || '';
                                        }
                                    }

                                    // Event listeners
                                    guestCategorySelect.addEventListener('change', updateTimeSlots);
                                    facilityNameSelect.addEventListener('change', updateTimeSlots);
                                    timeSlotSelect.addEventListener('change', updateAmount);
                                });


                            </script>

                        <div class="form-group" style="width: 24.4%;">
                            <label>Select time<span style="color:red"> *</span></label>
                            <select name="time_slot" class="form-control" id="timeSlot" required>
                                <option value="">Select Time Slot</option>
                            </select>
                        </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="submit">Submit</button>
                        </div>
                    </form>
                    <?php
                    include 'php/connection.php';
                    
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $email = $_POST['email'];
                        $name = "Super Administrator";
                        
                        // Insert into notification_tbl
                        $caption = "Added a Room Reservation";
                        $current_time = new DateTime();
                        $current_time->modify('-5 hours');
                        $formatted_time = $current_time->format("h:i:s A"); 
                        $date = $current_time->format("Y-m-d H:i:s");
                        $stmt_notification = $conn->prepare("INSERT INTO notification_tbl (email, name, caption, created_at, date) VALUES (?, ?, ?, ?, ?)");                        $stmt_notification = $conn->prepare("INSERT INTO notification_tbl (email, name, caption, created_at, date) VALUES (?, ?, ?, ?, ?)");
                        $stmt_notification->bind_param("sssss", $email, $name, $caption, $formatted_time, $date);
                        $stmt_notification->execute();
                        $stmt_notification->close();
                    }

                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                        function isFacilityAvailable($conn, $facilityName, $checkIn, $checkOut)
                        {
                            $stmt = $conn->prepare("SELECT * FROM facility_reservation WHERE facilityname = ? AND (checkin <= ? AND checkout >= ?)");
                            $stmt->bind_param("sss", $facilityName, $checkOut, $checkIn);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            return $result->num_rows === 0;
                        }

                        $firstname = $_POST['firstname'];
                        $middlename = $_POST['middlename'];
                        $lastname = $_POST['lastname'];
                        $fullname = $firstname . ' ' . $middlename . ' ' . $lastname;
                        $address = $_POST['address'];
                        $email = $_POST['email'];
                        $phonenumber = $_POST['phonenumber'];
                        $guest_category = $_POST['guest_category'];
                        $event = $_POST['event'];
                        $numguest = $_POST['numguest'];
                        $photo_facility = $_POST['photo_facility'];
                        $facilityname = $_POST['facilityname'];
                        $facility_type = $_POST['facility_type'];
                        $status = 'Reserved';
                        $amount = $_POST['amount'];
                        $reservation_status = 2;
                        $timeSlot = $_POST['time_slot'];

                        if (!isset($_FILES['photo_facility'])) {
                            die("No file was uploaded.");
                        }

                        if ($_FILES["photo_facility"]["error"] !== UPLOAD_ERR_OK) {
                            die("File upload error: " . $_FILES["photo_facility"]["error"]);
                        }

                        $photo_facility = $_FILES["photo_facility"]["name"];
                        if (!move_uploaded_file($_FILES["photo_facility"]["tmp_name"], "../guestimage" . $photo_facility)) {
                            die("Failed to move uploaded file.");
                        }

                        $facilities = [];
                        $facilities[] = [
                            'facilityname' => $_POST['facilityname'],
                            'check_in' => $_POST['checkin'],
                            'check_out' => $_POST['checkout'],
                        ];

                        // Add additional facilities if provided
                        if (isset($_POST['additional_facilities'])) {
                            foreach ($_POST['additional_facilities']['facilityname'] as $facilityName) {
                                $facilities[] = [
                                    'facilityname' => $facilityName,
                                    'check_in' => $_POST['checkin'],
                                    'check_out' => $_POST['checkout']
                                ];
                            }
                        }

                        foreach ($facilities as $facility) {
                            $facilityName = $facility['facilityname'];
                            $checkIn = $facility['check_in'];
                            $checkOut = $facility['check_out'];

                            if (!isFacilityAvailable($conn, $facilityName, $checkIn, $checkOut)) {
                                echo "<script>alert('Facility $facilityName is not available for the selected dates. Please try again.')</script>";
                                echo '<script>window.location.href = "admin_reservation_facility.php";</script>';
                                exit;
                            }
                        }

                        $stmt = $conn->prepare("INSERT INTO facility_reservation (fullname, email, address, phonenumber, guest_category, event, numguest, photo_facility, facilityname, facility_type, checkin, checkout, status, reservation_status, amount, time_slot) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        foreach ($facilities as $facility) {
                            $stmt->bind_param("ssssssissssssiss", $fullname, $email, $address, $phonenumber, $guest_category, $event, $numguest, $photo_facility, $facility['facilityname'], $facility_type, $facility['check_in'], $facility['check_out'], $status, $reservation_status, $amount ,$timeSlot);
                            $stmt->execute();
                        }
                        // Updated SweetAlert for booking success
                        echo "
                           <script>
                               Swal.fire({
                                   title: 'Success',
                                   text: 'Booking successful',
                                   icon: 'success',
                                   confirmButtonText: 'OK'
                               }).then(() => {
                                   window.location.href = 'admin_reservation_facility.php';
                               });
                           </script>";
                        $stmt->close();
                        $conn->close();
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>

    <script>
        function calculateDays() {
            const checkin = new Date(document.getElementById('checkin').value);
            const checkout = new Date(document.getElementById('checkout').value);
            const daysDisplay = document.getElementById('daysDisplay');

            if (checkin && checkout && checkout > checkin) {
                const diffTime = Math.abs(checkout - checkin);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                daysDisplay.textContent = `You're booking for ${diffDays} day${diffDays > 1 ? 's' : ''}.`;
            } else {
                daysDisplay.textContent = '';
            }
        }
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
        margin-left: 24.5%;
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

    .form-group label {
        margin-bottom: 5px;
        font-size: 15px;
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

    .guest-details {
        margin: 12px 0 0 0;
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 20px;
        margin-bottom: 20px;
        width: 100%;
    }

    .guest-details .guest-info-title {
        margin-top: 0;
        margin-bottom: 15px;
        color: #333;
        border-bottom: 1px solid rgba(0, 0, 0, .1);
        padding: 0 10px 10px 0;
    }

    .guest-info-form {
        width: 100%;
    }

    .guest-info-row {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
    }

    .guest-info-row input {
        flex: 1;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }

    .guest-info-row input:focus {
        outline: none;
        border-color: #4caf50;
        box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
    }

    .card-footer {
        display: flex;
        justify-content: end;
        align-items: center;
        padding: 15px 0 0 0;
        border-top: 1px solid rgba(0, 0, 0, .1);
    }

    .card-footer button {
        border-radius: 50px;
        padding: 13px 30px;
        background-color: #01968F;
        border: none;
        cursor: pointer;
        color: white;
    }

    .add-btn {
        display: flex;
        align-items: center;
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .add-btn button {
        display: flex;
        align-items: center;
        padding: 5px 10px;
        text-decoration: none;
        color: #fff;
        background-color: #1c2531;
        border-radius: 5px;
        border: none;
        justify-content: center;
        transition: 0.3s ease;
        font-size: 12px;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .guest-info-row {
            flex-direction: column;
        }
    }
</style>

</html>