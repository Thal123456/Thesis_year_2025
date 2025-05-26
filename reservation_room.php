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
<title> Room Reservation Management | Hostel Management </title>

<body>
    <?php include 'includes/sidebar.php'; ?>
    <div id="main-content">
        <?php include 'includes/header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Room Reservation Management</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                This section allows you to manage new reservations with easily. Add room reservations
                tailored to the customer's specific needs.

            </div>
            <div class="tab-container">
                <a href="reservation_room.php">
                    <div class="tab active" id="roomInfoTab">
                        Add Room Reservation
                    </div>
                </a>
                <a href="reservation_facility.php">
                    <div class="tab" id="facilityInfoTab">
                        Add Facility Reservation
                    </div>
                </a>
                <div class="breadcrumb" style="font-size: 14.5px; margin-left: 41%;">
                    <a class="active" href="reservation_room.php" style="color: #0175FE">Reservation</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Add Room Reservation</span>
                </div>
            </div>
            <div class="horizontal-box" style="width: 100%; margin-top: -15px;">
                <div class="guest-details">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="guest-info-title">
                            <h2>Guest Details</h2>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>First Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="firstname" placeholder="Enter first name"
                                    required><br><br>
                            </div>
                            <div class="form-group">
                                <label>Middle Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="middlename"
                                    placeholder="Enter middle name" required><br><br>
                            </div>
                            <div class="form-group">
                                <label>Last Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="lastname" placeholder="Enter last name"
                                    required><br><br>
                            </div>
                            <div class="form-group">
                                <label>Email<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="email" placeholder="Enter email"
                                    required><br><br>
                            </div>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Address<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="address"
                                    placeholder="Enter complete address" required><br><br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Contact Number<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="contactnum"
                                    placeholder="Enter contact number" required><br><br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Adult<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="numguest"
                                    placeholder="Enter number of adult" required><br><br>
                            </div>

                            <div class="form-group" style="width: 24.4%;">
                                <label>Child<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="numchild"
                                    placeholder="Enter number of child" required><br><br>
                            </div>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Upload Valid ID<span style="color:red"> *</span></label>
                                <input type="file" name="photo" id="photo" accept="image/*" required><br>
                            </div>
                        </div>
                        <div class="guest-info-title">
                            <h2>Room Details</h2>
                        </div>

                        <?php
                        if (isset($_GET['roomtype'])) {
                            // This handles the AJAX request
                            $roomType = $_GET['roomtype'];
                            $stmt = $conn->prepare("SELECT roomnumber FROM add_room_management WHERE roomtype = ?");
                            $stmt->bind_param("s", $roomType);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            echo "<option value='' disabled selected>Select Room Number</option>";
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . htmlspecialchars($row['roomnumber']) . "'>Room " .
                                    htmlspecialchars($row['roomnumber']) . "</option>";
                            }
                            exit; // Important: stop here for AJAX requests
                        }

                        // Get room types for the main form
                        $sql_room_types = "SELECT DISTINCT roomtype FROM add_room_management";
                        $result_room_types = $conn->query($sql_room_types);
                        ?>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>Room Type<span style="color:red"> *</span></label>
                                <select class="form-control" name="roomtype" id="room-type" onchange="filterRooms()">
                                    <option value="" disabled selected>Select Room type</option>
                                    <?php while ($row = $result_room_types->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($row['roomtype']); ?>">
                                            <?php echo htmlspecialchars($row['roomtype']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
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
                                    xhr.open('GET', 'reservation_room.php?roomtype=' + encodeURIComponent(roomType), true);

                                    xhr.onload = function () {
                                        if (xhr.status === 200) {
                                            document.getElementById('room-number').innerHTML = xhr.responseText;
                                        } else {
                                            alert('Error fetching rooms');
                                        }
                                    };

                                    xhr.send();
                                }
                            </script>


                            <div class="form-group">
                                <label>Arrival Date<span style="color:red"> *</span></label>
                                <input class="form-control datetimepicker" type="date" name="check_in" id="check_in"
                                    required onchange="calculateDays()">
                            </div>

                            <div class="form-group">
                                <label>Departure Date<span style="color:red"> *</span></label>
                                <input class="form-control datetimepicker" type="date" name="check_out" id="check_out"
                                    required onchange="calculateDays()">
                            </div>
                        </div>

                        <div class="guest-info-row">
                            <div class="form-group" style="width: 66.5%;">
                                <label>Amount<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="amount" placeholder="Enter amount"
                                    required>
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
                        <div class="guest-info-row">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Accompany By:<span style="color:red"> *</span></label>
                            </div>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <input class="form-control" type="text" name="accompany" placeholder="Enter accompany"
                                    required>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" onclick="return validateDates();" name="submit">Submit</button>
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
                        $stmt_notification = $conn->prepare("INSERT INTO notification_tbl (email, name, caption, created_at, date) VALUES (?, ?, ?, ?, ?)");
                        $stmt_notification = $conn->prepare("INSERT INTO notification_tbl (email, name, caption, created_at, date) VALUES (?, ?, ?, ?, ?)");
                        $stmt_notification->bind_param("sssss", $email, $name, $caption, $formatted_time, $date);
                        $stmt_notification->execute();
                        $stmt_notification->close();
                    }

                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        function isRoomAvailable($conn, $roomNumber, $checkIn, $checkOut)
                        {
                            $stmt = $conn->prepare("SELECT * FROM room_reservation WHERE roomnumber = ? AND (checkin <= ? AND checkout >= ?)");
                            $stmt->bind_param("iss", $roomNumber, $checkOut, $checkIn);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            return $result->num_rows === 0;
                        }

                        // Collecting form data
                        $firstname = $_POST['firstname'];
                        $middlename = $_POST['middlename'];
                        $lastname = $_POST['lastname'];
                        $fullname = $firstname . ' ' . $middlename . ' ' . $lastname;
                        $address = $_POST['address'];
                        $email = $_POST['email'];
                        $contactnum = $_POST['contactnum'];
                        $numguest = $_POST['numguest'];
                        $roomtype = $_POST['roomtype'];
                        $accompany = $_POST['accompany'];
                        $numchild = $_POST['numchild'];
                        $status = 'Reserved';
                        $amount = $_POST['amount'];
                        $reservation_status = 2;

                        $arrival_time = date("Y-m-d", strtotime("today")) . " 14:00:00"; // 2 PM in 24-hour format
                        $departure_time = date("Y-m-d H:i:s", strtotime($arrival_time) + (21 * 3600)); // 21 hours after arrival time
                    
                        if (!isset($_FILES['photo'])) {
                            die("No file was uploaded.");
                        }

                        if ($_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {
                            die("File upload error: " . $_FILES["photo"]["error"]);
                        }

                        $photo = $_FILES["photo"]["name"];
                        if (!move_uploaded_file($_FILES["photo"]["tmp_name"], "guestimage/" . $photo)) {
                            die("Failed to move uploaded file.");
                        }

                        $rooms = [];
                        $rooms[] = [
                            'room_number' => $_POST['room_number'],
                            'check_in' => $_POST['check_in'],
                            'check_out' => $_POST['check_out'],
                        ];

                        if (isset($_POST['additional_rooms'])) {
                            foreach ($_POST['additional_rooms']['room_number'] as $roomNumber) {
                                $rooms[] = [
                                    'room_number' => $roomNumber,
                                    'check_in' => $_POST['check_in'],
                                    'check_out' => $_POST['check_out']
                                ];
                            }
                        }

                        foreach ($rooms as $room) {
                            $roomNumber = $room['room_number'];
                            $checkIn = $room['check_in'];
                            $checkOut = $room['check_out'];

                            if (!isRoomAvailable($conn, $roomNumber, $checkIn, $checkOut)) {
                                echo "Room $roomNumber is not available for the selected dates. Please try again.";
                                exit;
                            }
                        }

                        // If available, insert into the database
                        $stmt = $conn->prepare("INSERT INTO room_reservation (fullname, email, address, phonenumber, Totalguest, roomtype, roomnumber, checkin, checkout, accompany, status, guestimage, reservation_status, amount, numchild, arrival_time, departure_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        foreach ($rooms as $room) {
                            $stmt->bind_param("ssssssissssssiiss", $fullname, $email, $address, $contactnum, $numguest, $roomtype, $room['room_number'], $room['check_in'], $room['check_out'], $accompany, $status, $photo, $reservation_status, $amount, $numchild, $arrival_time, $departure_time);
                            $stmt->execute();
                        }

                        // Updated SweetAlert for booking success
                        echo "
                            <script>
                                Swal.fire({
                                    title: 'Success',
                                    text: 'Booking successfull',
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    window.location.href = 'reservation_room.php';
                                            });
                            </script>";

                        $stmt->close();
                        $conn->close();
                    }
                    ?>
                    <script>
                        function addRoom() {
                            const container = document.getElementById("additional-rooms");
                            const roomHTML = `
                                <div class="guest-info-title" style = "margin-top: 20px;">
                                    <h3>Additional Room</h3>
                                </div>
                                    <label for="room_number">Room Number:</label>
                                    <select style = "padding: 5px 5px; border-radius: 5px; font-size: 12px; margin-right: 8px; cursor: pointer;" name="additional_rooms[room_number][]" required>
                                     <?php foreach ($roomnumbers as $roomnumber): ?>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <option value="<?php echo htmlspecialchars($roomnumber); ?>">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <?php echo htmlspecialchars($roomnumber); ?>                                                                                                                                                                                                                                                    </option>
                                    <?php endforeach; ?>
                                </select><br><br>
                            `;
                            container.insertAdjacentHTML('beforeend', roomHTML);
                        }
                    </script>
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
            const arrivalDate = new Date(document.getElementById('check_in').value);
            const departureDate = new Date(document.getElementById('check_out').value);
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
        function calculateDays() {
            const checkin = new Date(document.getElementById('check_in').value);
            const checkout = new Date(document.getElementById('check_out').value);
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

    .form-group label {
        margin-bottom: 5px;
        font-size: 15px;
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