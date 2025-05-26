<?php
session_start();
include('session/sessioncheck.php');

include 'php/connection.php';

$sql = "SELECT * FROM add_facility_management";
$result = $conn->query($sql);
$facilities = [];
while ($row = $result->fetch_assoc()) {
    $facilities[] = $row;
}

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

<?php include 'includes/head.php'; ?>
<title> Facility Reservation | Hostel Management </title>

<body>
    <?php include 'includes/sidebar.php'; ?>
    <div id="main-content">
        <?php include 'includes/header.php'; ?>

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
                <a href="reservation_room.php">
                    <div class="tab" id="roomInfoTab">
                        Add Room Reservation
                    </div>
                </a>
                <a href="reservation_facility.php">
                    <div class="tab active" id="facilityInfoTab">
                        Add Facility Reservation
                    </div>
                </a>
                <div class="breadcrumb" style="font-size: 14.5px; margin-left: 41%;">
                    <a class="active" href="reservation_room.php" style="color: #0175FE">Reservation</a>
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
                                    placeholder="Enter complete address" required>
                                <br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Contact Number<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="contactnum"
                                    placeholder="Enter contact number" required>
                                <br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Event<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="event" placeholder="Enter event" required>
                                <br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Number of guests<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="numguest"
                                    placeholder="Enter number of guests" required style="max-height: 42.4px;">
                            </div>
                        </div>

                        <div class="guest-info-row">


                            <div class="form-group" style="width: 24.4%;">
                                <label>Upload Valid ID<span style="color:red"> *</span></label>
                                <input type="file" name="photo" id="photo_facility" style="max-height: 42.4px;">
                            </div>
                        </div>
                        <div class="guest-info-title" style="margin-top: 20px;">
                            <h2>Facility Details</h2>
                        </div>
                        <?php
                        include 'php/connection.php';

                        // Handle AJAX request for facility types
                        if (isset($_GET['facilityname'])) {
                            $facilityName = $_GET['facilityname'];
                            $stmt = $conn->prepare("SELECT facilitytype FROM add_facility_management WHERE facilityname = ?");
                            $stmt->bind_param("s", $facilityName);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            echo "<option value='' disabled selected>Select Facility Type</option>";
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . htmlspecialchars($row['facilitytype']) . "'>" . htmlspecialchars($row['facilitytype']) . "</option>";
                            }
                            exit; // Important: stop here for AJAX requests
                        }

                        // Fetch facility names for the main form
                        $sql_facility_names = "SELECT DISTINCT facilityname FROM add_facility_management";
                        $result_facility_names = $conn->query($sql_facility_names);
                        ?>

                        <div class="guest-info-row">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Guest Category<span style="color:red"> *</span></label>
                                <select class="form-control" name="guest_category" id="guest-category" required>
                                    <option value="" disabled>Select Guest Category</option>
                                    <option value="inside guest">Inside Guest</option>
                                    <option value="outside guest">Outside Guest</option>
                                </select>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Time<span style="color:red"> *</span></label>
                                <select class="form-control" name="time" id="time-slot" required>
                                    <option value="" disabled>Select Time</option>
                                    <option value="3-4 Hrs">3-4 Hrs</option>
                                    <option value="5-8 Hrs">5-8 Hrs</option>
                                </select>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Facility Name<span style="color:red"> *</span></label>
                                <select class="form-control" name="facilityname" id="facility-name"
                                    onchange="filterFacility()" required>
                                    <option value="" disabled selected>Select Facility Name</option>
                                    <?php while ($row = $result_facility_names->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($row['facilityname']); ?>">
                                            <?php echo htmlspecialchars($row['facilityname']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Facility Type<span style="color:red"> *</span></label>
                                <input type="text" class="form-control" name="facility_type" id="facility-type" readonly
                                    required>
                            </div>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Arrival Date<span style="color:red"> *</span></label>
                                <input class="form-control datetimepicker" type="date" name="checkin" id="checkin"
                                    required onchange="calculateDays()">
                            </div>

                            <div class="form-group" style="width: 24.4%;">
                                <label>Departure Date<span style="color:red"> *</span></label>
                                <input class="form-control datetimepicker" type="date" name="checkout" id="checkout"
                                    required onchange="calculateDays()">
                            </div>

                            <div class="form-group" style="width: 24.4%;">
                                <label>Amount<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="amount" id="amount" readonly required>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="submit" onclick="return validateDates();">Submit</button>
                        </div>
                    </form>
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                        function isFacilityAvailable($conn, $facilityName, $checkIn, $checkOut)
                        {
                            $query = "SELECT * FROM facility_reservation 
                                      WHERE facilityname = ? 
                                      AND (
                                          (checkin < ? AND checkout > ?) OR
                                          (checkin <= ? AND checkout >= ?) OR
                                          (checkin >= ? AND checkout <= ?)
                                      )";
                            $stmt = $conn->prepare($query);
                            $stmt->bind_param("sssssss", $facilityName, $checkOut, $checkIn, $checkIn, $checkOut, $checkIn, $checkOut);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            return $result->num_rows === 0; // Return true if available
                        }

                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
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

                            // Check availability for each facility
                            foreach ($facilities as $facility) {
                                $facilityName = $facility['facilityname'];
                                $checkIn = $facility['check_in'];
                                $checkOut = $facility['check_out'];

                                if (!isFacilityAvailable($conn, $facilityName, $checkIn, $checkOut)) {
                                    echo "<script>alert('Facility $facilityName is not available for the selected dates. Please try again.')</script>";
                                    echo '<script>window.location.href = "reservation_facility.php";</script>';
                                    exit;
                                }
                            }

                            // Retrieve the first name, middle name, and last name from the POST data
                            $firstname = $_POST['firstname'];
                            $middlename = $_POST['middlename'];
                            $lastname = $_POST['lastname'];

                            // Construct the full name
                            $fullname = $firstname . ' ' . $middlename . ' ' . $lastname;

                            // Insert reservations if all facilities are available
                            foreach ($facilities as $facility) {
                                $facilityName = $facility['facilityname'];
                                $checkIn = $facility['check_in'];
                                $checkOut = $facility['check_out'];

                                $timeSlot = $_POST['time_slot'];

                                $sql = "INSERT INTO facility_reservation (fullname, email, address, phonenumber, guest_category, event, numguest, photo_facility, facilityname, facility_type, checkin, checkout, status, reservation_status, amount, time) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Reserved', ?, ?, ?)";

                                $stmtInsert = $conn->prepare($sql);

                                $reservationStatus = 2; // Define a variable for reservation status
                                $stmtInsert->bind_param(
                                    "sssssssssssssss",
                                    $fullname,
                                    $_POST['email'],
                                    $_POST['address'],
                                    $_POST['contactnum'],
                                    $_POST['guest_category'],
                                    $_POST['event'],
                                    $_POST['numguest'],
                                    $_FILES['photo']['name'],
                                    $facilityName,
                                    $_POST['facility_type'],
                                    $checkIn,
                                    $checkOut,
                                    $reservationStatus,
                                    $_POST['amount'],
                                    $_POST['time']
                                );

                                if (!$stmtInsert->execute()) {
                                    echo "Error: " . $stmtInsert->error;
                                    exit;
                                }
                            }

                            echo "
                            <script>
                                Swal.fire({
                                    title: 'Success',
                                    text: 'Booking Added Successfully!',
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    window.location.href = 'reservation_facility.php';
                                            });
                            </script>";
                        }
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
        function validateDates() {
            const arrivalDate = new Date(document.getElementById('checkin').value);
            const departureDate = new Date(document.getElementById('checkout').value);
            const today = new Date();

            today.setHours(0, 0, 0, 0);

            if (arrivalDate < today) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Date',
                    text: 'Arrival date cannot be in the past. Please select today or a future date.',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            if (departureDate < today) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Date',
                    text: 'Departure date cannot be in the past. Please select today or a future date.',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            if (departureDate < arrivalDate) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Date Range',
                    text: 'Departure date cannot be before arrival date. Please check your selected dates.',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            if (arrivalDate.getTime() === departureDate.getTime()) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Date Range',
                    text: 'Arrival and departure dates cannot be the same. Please select different dates.',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            return true;
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const guestCategorySelect = document.getElementById('guest-category');
            const timeSelect = document.getElementById('time-slot');
            const facilityNameSelect = document.getElementById('facility-name');
            const amountInput = document.getElementById('amount');

            // Fetch facility prices from database
            let facilities = <?php echo json_encode($facilities); ?>;

            function updateAmount() {
                const guestCategory = guestCategorySelect.value;
                const selectedTime = timeSelect.value;
                const selectedFacility = facilityNameSelect.value;

                if (!guestCategory || !selectedTime || !selectedFacility) {
                    amountInput.value = '';
                    return;
                }

                const facility = facilities.find(f => f.facilityname === selectedFacility);
                if (!facility) {
                    amountInput.value = '';
                    return;
                }

                let amount = 0;
                if (guestCategory === 'inside guest') {
                    if (selectedTime === '3-4 Hrs') {
                        amount = parseFloat(facility.inside_price_short) || 0;
                    } else if (selectedTime === '5-8 Hrs') {
                        amount = parseFloat(facility.inside_price_long) || 0;
                    }
                } else if (guestCategory === 'outside guest') {
                    if (selectedTime === '3-4 Hrs') {
                        amount = parseFloat(facility.outside_price_short) || 0;
                    } else if (selectedTime === '5-8 Hrs') {
                        amount = parseFloat(facility.outside_price_long) || 0;
                    }
                }

                amountInput.value = amount;
            }

            // Event listeners
            guestCategorySelect.addEventListener('change', updateAmount);
            timeSelect.addEventListener('change', updateAmount);
            facilityNameSelect.addEventListener('change', updateAmount);

            // Initialize amount on page load
            updateAmount();
        });
    </script>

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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const facilityNameSelect = document.querySelector('select[name="facilityname"]');
            const facilityTypeInput = document.getElementById('facility-type');

            facilityNameSelect.addEventListener('change', function () {
                const selectedFacility = this.value;
                if (selectedFacility) {
                    // Fetch facility type from database
                    fetch(`get_facility_type.php?facilityname=${encodeURIComponent(selectedFacility)}`)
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Function to handle facility type selection
            function handleFacilityTypeSelection() {
                const facilityName = document.getElementById('facility-name').value;

                if (facilityName === '') {
                    document.getElementById('facility-type').innerHTML = "<option value=''>Select a facility name first</option>";
                    return;
                }

                const xhr = new XMLHttpRequest();
                xhr.open('GET', 'reservation_facility.php?facilityname=' + encodeURIComponent(facilityName), true);

                xhr.onload = function () {
                    if (xhr.status === 200) {
                        document.getElementById('facility-type').innerHTML = xhr.responseText;
                    } else {
                        alert('Error fetching facility types');
                    }
                };

                xhr.send();
            }

            // Attach event listener to facility-name select element
            const facilityNameSelect = document.getElementById('facility-name');
            if (facilityNameSelect) {
                facilityNameSelect.addEventListener('change', handleFacilityTypeSelection);
            }

            // Function to handle guest category selection
            function handleGuestCategorySelection() {
                const guestCategory = document.getElementById('guestcategory').value;
                console.log('Guest category selected:', guestCategory);
                // Additional logic specific to guest category can be added here
            }

            // Attach event listener to guestcategory select element
            const guestCategorySelect = document.getElementById('guestcategory');
            if (guestCategorySelect) {
                guestCategorySelect.addEventListener('change', handleGuestCategorySelection);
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