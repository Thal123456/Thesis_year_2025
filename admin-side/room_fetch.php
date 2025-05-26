<?php
session_start();
include('../session/sessioncheck.php');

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

<?php include 'admin-includes/admin_head.php'; ?>
<title> Room Reservation Management | Hostel Management </title>

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Room Reservation Management</span>
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                Information
                about the Guest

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
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="#" style="color: #0175FE">Booking Management</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Reservation</span>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Add Room Reservation</span>
                </div>
            </div>
            <div class="horizontal-box" style="width: 100%; margin-top: -15px;">
                <div class="guest-details">
                    <form action="process_booking.php" method="POST" enctype="multipart/form-data">
                        <div class="guest-info-title">
                            <h2>Guest Details</h2>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>First Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="firstname" required><br><br>
                            </div>
                            <div class="form-group">
                                <label>Middle Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="middlename" required><br><br>
                            </div>
                            <div class="form-group">
                                <label>Last Name<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="lastname" required><br><br>
                            </div>

                            <div class="form-group">
                                <label>Email<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="email" required><br><br>
                            </div>
                        </div>

                        <div class="guest-info-row" style="margin-top:-3%;">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Address<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="address" required><br><br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Contact Number<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="contactnum" required><br><br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Number of Guests<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="numguest" required><br><br>
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Upload Valid ID<span style="color:red"> *</span></label>
                                <input type="file" name="photo" id="photo" ccept="image/*" required><br><br>
                            </div>
                        </div>
                        <div class="guest-info-title">
                            <h2>Room Details</h2>
                        </div>

                        <?php
                            $roomNumber = isset($_GET['roomnumber']) ? htmlspecialchars($_GET['roomnumber']) : '';
                            $roomType = isset($_GET['roomtype']) ? htmlspecialchars($_GET['roomtype']) : '';
                            ?>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <label>Room Type<span style="color:red"> *</span></label>
                                <input class="form-control" name="roomtype" id="room-type" value="<?php echo $roomType; ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label>Room Number<span style="color:red"> *</span></label>
                                <input class="form-control" name="room_number" id="room-number" value="<?php echo $roomNumber; ?>" readonly>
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

                                    xhr.onload = function() {
                                        if (xhr.status === 200) {
                                            document.getElementById('room-number').innerHTML = xhr.responseText;
                                        } else {
                                            alert('Error fetching data');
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
                                <input class="form-control" type="number" name="amount" required>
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
                        
                        <div class="add-btn">
                            <button type="button" onclick="addRoom()"><i class="fa-solid fa-plus fa-2xs"
                                    style="color: #ffffff; font-size: 12px; margin-right: 5px;"></i>Add Another
                                Room</button>
                        </div>
                        <div id="additional-rooms"></div><br>
                        <div class="guest-info-row">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Accompany By:<span style="color:red"> *</span></label>
                            </div>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group">
                                <input class="form-control" type="text" name="accompany" required>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" name="submit">Submit</button>
                        </div>
                    </form>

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
    </div>
    </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>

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
        padding: 8px;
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