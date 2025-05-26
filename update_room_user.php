<?php
session_start();
include('session/sessioncheck.php');
include 'php/connection.php';

$sql3 = "SELECT roomnumber FROM add_room_management";
$result3 = $conn->query($sql3);

$roomnumbers = array();
if ($result3->num_rows > 0) {
    while ($row = $result3->fetch_assoc()) {
        $roomnumbers[] = $row["roomnumber"];
    }
}

$sql_room_types = "SELECT DISTINCT roomtype FROM add_room_management";
$result_room_types = $conn->query($sql_room_types);

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $room_id = isset($_GET['room_id']) ? htmlspecialchars($_GET['room_id']) : '';

    $stmt = $conn->prepare("SELECT * FROM room_reservation WHERE room_id = ?");
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $fullname = $row['fullname'];
        $nameParts = explode(' ', $fullname);

        $firstname = isset($nameParts[0]) ? $nameParts[0] : '';
        $middlename = isset($nameParts[1]) ? $nameParts[1] : '';
        $lastname = isset($nameParts[2]) ? $nameParts[2] : '';

        $email = $row['email'];
        $address = $row['address'];
        $totalguest = $row['Totalguest'];
        $phonenumber = $row['phonenumber'];
        $accompany = $row['accompany'];
        $checkin = $row['checkin'];
        $checkout = $row['checkout'];
        $roomnumber = $row['roomnumber'];
        $roomtype = $row['roomtype'];
        $amount = $row['amount'];
    } else {
        echo "No record found for room_id: " . $room_id;
        exit;
    }
    $stmt->close();
}


?>

<?php include 'includes/head.php'; ?>
<title> Room Reservation Management | Hostel Management </title>

<body>
    <?php include 'includes/sidebar.php'; ?>
    <div id="main-content">
        <?php include 'includes/header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Update Guest Information</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                Information
                about the Guest
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="#" style="color: #0175FE">Verification</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Pending</span>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Update Information</span>
                </div>
            </div>
            <div class="horizontal-box" style="width: 100%; margin-top: -15px;">
                <div class="guest-details">
                    <form method="POST" action="update_room_user.php">
                        <input type="hidden" name="updateRoomId" value="<?php echo htmlspecialchars($room_id); ?>">
                        <div class="guest-info-title">
                            <h2>Guest Details</h2>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>First Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="firstname"
                                    value="<?php echo htmlspecialchars($firstname); ?>" required><br><br>
                            </div>
                            <div class="form-group">
                                <label>Middle Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="middlename"
                                    value="<?php echo htmlspecialchars($middlename); ?>" required><br><br>
                            </div>
                            <div class="form-group">
                                <label>Last Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="lastname"
                                    value="<?php echo htmlspecialchars($lastname); ?>" required><br><br>
                            </div>

                            <div class="form-group">
                                <label>Email<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="email"
                                    value="<?php echo htmlspecialchars($email); ?>" required><br><br>
                            </div>
                        </div>

                        <div class="guest-info-row" style="margin-top:-3%;">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Address<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="address"
                                    value="<?php echo htmlspecialchars($address); ?>" required>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Contact Number<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="contactnum"
                                    value="<?php echo htmlspecialchars($phonenumber); ?>" required>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Number of Guests<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="numguest"
                                    value="<?php echo htmlspecialchars($totalguest); ?>" required>
                            </div>
                        </div>
                        <div class="guest-info-title">
                            <h2>Room Details</h2>
                        </div>

                        <div class="guest-info-row">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Room Type<span style="color:red"> *</span></label>
                                <select class="form-control" name="roomtype" id="room-type" onchange="filterRooms()"
                                    required>
                                    <option value="" disabled selected>Select Room type</option>
                                    <?php while ($row = $result_room_types->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($row['roomtype']); ?>" <?php echo ($row['roomtype'] == htmlspecialchars($roomtype)) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($row['roomtype']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group" style="width: 24.4%;">
                                <label>Room Number<span style="color:red"> *</span></label>
                                <select class="form-control" name="room_number" id="room-number" required>
                                    <option value="" disabled selected>Select a room number</option>
                                </select>
                            </div>

                            <script>
                                function filterRooms() {
                                    const roomType = document.getElementById('room-type').value;

                                    if (roomType === '') {
                                        document.getElementById('room-number').innerHTML = "<option value=''>Select a room type first</option>";
                                        return;
                                    }

                                    const xhr = new XMLHttpRequest();
                                    xhr.open('GET', 'reservation_room.php?roomtype=' + roomType, true);

                                    xhr.onload = function () {
                                        if (xhr.status === 200) {
                                            document.getElementById('room-number').innerHTML = xhr.responseText;
                                        } else {
                                            alert('Error fetching data');
                                        }
                                    };

                                    xhr.send();
                                }
                            </script>


                            <div class="form-group" style="width: 24.4%;">
                                <label>Arrival Date<span style="color:red"> *</span></label>
                                <input class="form-control" type="date" name="check_in" id="check_in"
                                    value="<?php echo htmlspecialchars($checkin); ?>" required>
                            </div>

                            <div class="form-group" style="width: 24.4%;">
                                <label>Departure Date<span style="color:red"> *</span></label>
                                <input class="form-control" type="date" name="check_out" id="check_out"
                                    value="<?php echo htmlspecialchars($checkout); ?>" required>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    // Get the form element by ID
                                    const form = document.getElementById('bookingForm');
                                    const checkInInput = document.getElementById('check_in');
                                    const checkOutInput = document.getElementById('check_out');

                                    // Debug logs
                                    console.log('Form:', form);
                                    console.log('Check-in input:', checkInInput);
                                    console.log('Check-out input:', checkOutInput);

                                    function validateDates() {
                                        const arrivalDate = new Date(checkInInput.value);
                                        const departureDate = new Date(checkOutInput.value);
                                        const today = new Date();

                                        today.setHours(0, 0, 0, 0);

                                        // Debug logs
                                        console.log('Arrival Date:', arrivalDate);
                                        console.log('Departure Date:', departureDate);
                                        console.log('Today:', today);

                                        if (arrivalDate < today) {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Invalid Date',
                                                text: 'Arrival date cannot be in the past. Please select today or a future date.'
                                            });
                                            return false;
                                        }

                                        if (departureDate < today) {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Invalid Date',
                                                text: 'Departure date cannot be in the past. Please select today or a future date.'
                                            });
                                            return false;
                                        }

                                        if (departureDate < arrivalDate) {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Invalid Date',
                                                text: 'Departure date cannot be before arrival date. Please check your selected dates.'
                                            });
                                            return false;
                                        }

                                        if (arrivalDate.getTime() === departureDate.getTime()) {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Invalid Date Range',
                                                text: 'Arrival and departure dates cannot be the same. Please select different dates.'
                                            });
                                            return false;
                                        }

                                        return true;
                                    }

                                    // Add form submit event listener
                                    if (form) {
                                        form.addEventListener('submit', function (e) {
                                            e.preventDefault(); // Always prevent default first
                                            console.log('Form submitted');

                                            if (validateDates()) {
                                                console.log('Dates are valid');
                                                this.submit(); // Manually submit the form if validation passes
                                            } else {
                                                console.log('Date validation failed');
                                            }
                                        });
                                    }

                                    // Add change event listeners to date inputs
                                    if (checkInInput) {
                                        checkInInput.addEventListener('change', function () {
                                            console.log('Check-in date changed:', this.value);
                                            validateDates();
                                        });
                                    }

                                    if (checkOutInput) {
                                        checkOutInput.addEventListener('change', function () {
                                            console.log('Check-out date changed:', this.value);
                                            validateDates();
                                        });
                                    }
                                });
                            </script>
                        </div>

                        <div class="guest-info-row">
                            <div class="form-group" style="width: 66.5%;">
                                <label>Amount<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="amount"
                                    value="<?php echo htmlspecialchars($amount); ?>" required>
                            </div>

                            <div class="form-group">
                                <p id="daysDisplay" class="text-center fw-bold"
                                    style="color: #007bff; align-items: center; justify-content:center;"></p>
                            </div>

                            <div class="form-group">
                                <input class="form-control" type="hidden" required>
                            </div>
                        </div>

                        <script>
                            // Ensure this function is defined only once and is correctly referenced
                            function calculateDays() {
                                const checkin = new Date(document.getElementById('check_in').value);
                                const checkout = new Date(document.getElementById('check_out').value);
                                const daysDisplay = document.getElementById('daysDisplay');

                                if (checkin && checkout && checkout > checkin) {
                                    const diffTime = Math.abs(checkout - checkin);
                                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                                    daysDisplay.textContent = `You're booking for ${diffDays} day${diffDays > 1 ? 's' : ''}.`;
                                } else {
                                    daysDisplay.textContent = ''; // Clear the display if dates are invalid
                                }
                            }

                            function filterRoomNumbers() {
                                const roomType = document.getElementById('roomTypeSelect').value;
                                const roomNumberSelect = document.getElementById('roomNumberSelect');
                                const options = roomNumberSelect.options;

                                // Hide all options initially
                                for (let i = 0; i < options.length; i++) {
                                    options[i].style.display = 'none';
                                }

                                // Show options based on selected room type
                                for (let i = 0; i < options.length; i++) {
                                    if (roomType === '') {
                                        options[i].style.display = 'block'; // Show all if no type selected
                                    } else if (roomType === 'Standard Room' && options[i].classList.contains('standard')) {
                                        options[i].style.display = 'block'; // Show only standard room options
                                    } else if (roomType === 'Vip Room' && options[i].classList.contains('vip')) {
                                        options[i].style.display = 'block'; // Show only VIP room options
                                    }
                                }
                            }
                        </script>

                        <div id="additional-rooms"></div><br>
                        <div class="guest-info-row">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Accompany By:<span style="color:red"> *</span></label>
                            </div>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <input class="form-control" type="text" name="accompany"
                                    value="<?php echo htmlspecialchars($accompany); ?>">
                            </div>
                        </div>
                        <div class="room-info">
                            <p class="room-number">
                                <span class="label">Room Number:</span>
                                <span class="value"><?php echo htmlspecialchars($roomnumber); ?></span>
                            </p>
                        </div>
                        <div class="card-footer" style="display: flex; gap: 10px;">
                            <button type="button" onclick="window.history.back()">Back</button>
                            <button type="submit" name="submit">Submit</button>
                        </div>

                    </form>
                    <?php
                    include 'php/connection.php';

                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $room_id = isset($_POST['updateRoomId']) ? htmlspecialchars($_POST['updateRoomId']) : '';
                        $firstname = isset($_POST['firstname']) ? htmlspecialchars($_POST['firstname']) : '';
                        $middlename = isset($_POST['middlename']) ? htmlspecialchars($_POST['middlename']) : '';
                        $lastname = isset($_POST['lastname']) ? htmlspecialchars($_POST['lastname']) : '';
                        $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
                        $address = isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '';
                        $phonenumber = isset($_POST['contactnum']) ? htmlspecialchars($_POST['contactnum']) : '';
                        $totalguest = isset($_POST['numguest']) ? htmlspecialchars($_POST['numguest']) : '';
                        $roomtype = isset($_POST['roomtype']) ? htmlspecialchars($_POST['roomtype']) : '';
                        $roomnumber = isset($_POST['room_number']) ? htmlspecialchars($_POST['room_number']) : '';
                        $checkin = isset($_POST['check_in']) ? htmlspecialchars($_POST['check_in']) : '';
                        $checkout = isset($_POST['check_out']) ? htmlspecialchars($_POST['check_out']) : '';
                        $amount = isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : '';
                        $accompany = isset($_POST['accompany']) ? htmlspecialchars($_POST['accompany']) : '';
                        $reservation_status = 2; // Example status value
                    
                        $fullname = trim($firstname . ' ' . $middlename . ' ' . $lastname);

                        $stmt = $conn->prepare("UPDATE room_reservation SET fullname=?, email=?, address=?, phonenumber=?, accompany=?, totalguest=?,  amount=?,   checkin=?, checkout=?,  roomnumber=?, roomtype=?, reservation_status=? WHERE room_id=?");

                        $stmt->bind_param("ssssssisssssi", $fullname, $email, $address, $phonenumber, $accompany, $totalguest, $amount, $checkin, $checkout, $roomnumber, $roomtype, $reservation_status, $room_id);

                        if ($stmt->execute()) {
                            echo "
                                <script>
                                    Swal.fire({
                                        title: 'Update successful!',
                                        text: 'Your changes have been saved.',
                                        icon: 'success',
                                        confirmButtonText: 'OK'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href='room_request.php';
                                        }
                                    });
                                </script>";
                        } else {
                            echo "Error updating record: " . $stmt->error; // Output the error message
                        }

                        $stmt->close();
                        $conn->close();
                    }

                    ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>

</body>
<style>
    .room-info {
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin: 10px 0;
    }

    .room-number {
        margin: 0;
        font-size: 16px;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .room-number .label {
        font-weight: 600;
        color: #555;
    }

    .room-number .value {
        color: #2c3e50;
        font-weight: 500;
    }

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
        margin-left: 25.5%;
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