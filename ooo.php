<?php
session_start();
include '../php/connection.php';

$arrival_date = isset($_GET['arrival_date']) ? $_GET['arrival_date'] : '';
$departure_date = isset($_GET['departure_date']) ? $_GET['departure_date'] : '';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT fullname, email, phone FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($fullname, $email, $phone);
$stmt->fetch();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['firstname'] . ' ' . $_POST['middlename'] . ' ' . $_POST['lastname']);
    $email = $_POST['email'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $arrival_date = $_POST['arrival_date'];
    $departure_date = $_POST['departure_date'];
    $roomType = $_POST['roomtype'];
    $room_number = $_POST['room_number'];
    $quantity = $_POST['quantity']; // Get quantity

    echo "<script>window.location.href='terms_condition.php?arrival_date=" . urlencode($arrival_date) . "&departure_date=" . urlencode($departure_date) . "&fullname=" . urlencode($fullname) . "&email=" . urlencode($email) . "&contact=" . urlencode($contact) . "&address=" . urlencode($address) . "&roomtype=" . urlencode($roomType) . "&roomnumber=" . urlencode($room_number) . "&quantity=" . urlencode($quantity) . "'</script>";
    exit();
}

$fullname_parts = explode(' ', $fullname);
$firstname = isset($fullname_parts[0]) ? $fullname_parts[0] : '';
$middlename = isset($fullname_parts[1]) ? $fullname_parts[1] : '';
$lastname = isset($fullname_parts[2]) ? $fullname_parts[2] : '';

$roomnumbers = [];
$sql = "SELECT roomnumber FROM add_room_management";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $roomnumbers[] = $row["roomnumber"];
    }
}

if (isset($_GET['roomtype'])) {
    $roomType = $_GET['roomtype'];

    $stmt = $conn->prepare("SELECT roomnumber FROM add_room_management WHERE roomtype = ?");
    $stmt->bind_param("s", $roomType);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<option value='' disabled selected>Select Room Number</option>";
        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . htmlspecialchars($row['roomnumber']) . "'>Room " . htmlspecialchars($row['roomnumber']) . "</option>";
        }
    } else {
        echo "<option value=''>No rooms found for the selected type.</option>";
    }

    $stmt->close();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Availability</title>
    <style>
        .step-circles {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            position: relative;
            gap: 90px;
        }

        .step-circle-wrapper {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .step-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #1c2531;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 17px;
            transition: background-color 0.3s;
            z-index: 1;
        }

        .step-line {
            position: absolute;
            width: 100%;
            height: 3px;
            background-color: #ccc;
            top: 50%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 0;
        }

        .step-circle.active {
            background-color: #4CAF50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th {
            background-color: #afaeae61;
            color: #000000;
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
        }

        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            color: black;
            font-family: 'Times New Roman', Times, serif;
            font-size: 15px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        #personal-info-form {
            width: 100%;
        }

        .mod label {
            font-family: 'Times New Roman', Times, serif;
            color: black;
        }

        .input-field {
            margin: 10px 0;
        }

        .input-field label {
            font-size: 17px;
        }

        .input-field input {
            width: 90%;
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 0px;
            font-size: 13px;
            margin-top: 5px;
        }

        button {
            background-color: #1c2531;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #fdbe00d3;
        }

        .btn-mod {
            display: flex;
            align-items: center;
            justify-content: end;
            gap: 10px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div style="display: flex; flex-direction: column; justify-content: center; align-items: center;">
        <div style="border: 1px solid #ccc; padding: 20px; width: 80%; max-width: 800px; margin-bottom: 10px;">
            <div class="step-circles">
                <div class="step-circle-wrapper">
                    <div class="step-circle" id="circle-1" style="background-color:#ffc000">1</div>
                </div>
                <div class="step-line"></div>
                <div class="step-circle-wrapper">
                    <div class="step-circle" id="circle-2" style="background-color:#ffc000">2</div>
                </div>
                <div class="step-line"></div>
                <div class="step-circle-wrapper">
                    <div class="step-circle" id="circle-3" style="background-color:#ffc000">3</div>
                </div>
                <div class="step-line"></div>
                <div class="step-circle-wrapper">
                    <div class="step-circle" id="circle-4">4</div>
                </div>
                <div class="step-line"></div>
                <div class="step-circle-wrapper">
                    <div class="step-circle" id="circle-5">5</div>
                </div>
            </div>
        </div>
        <div style="border: 1px solid #ccc; padding: 20px; width: 80%; max-width: 800px;">
            <div class="step-title"
                style="display: flex; justify-content: center; align-items: center; font-size: 24px; font-weight: bold;">
                <span style="font-family:'Times New Roman', Times, serif; color: black;"> Step 3: Room Booking</span>
            </div>
            <form method="POST">
                <div class="main-column" style="display: flex; gap: 20px;">
                    <div class="column" style="flex: 1;">
                        <div class="input-field">
                            <label for="fullname">First Name:</label>
                            <input type="text" id="fullname" name="firstname"
                                value="<?php echo htmlspecialchars($firstname); ?>" required>
                        </div>
                        <div class="input-field">
                            <label for="fullname">Middle Name:</label>
                            <input type="text" id="fullname" name="middlename"
                                value="<?php echo htmlspecialchars($middlename); ?>" required>
                        </div>
                        <div class="input-field">
                            <label for="fullname">Last Name:</label>
                            <input type="text" id="fullname" name="lastname"
                                value="<?php echo htmlspecialchars($lastname); ?>" required>
                        </div>
                    </div>
                    <div class="column" style="flex: 1;">
                        <div class="input-field">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
                                readonly>
                        </div>
                        <div class="input-field">
                            <label for="address">Address:</label>
                            <input type="text" id="address" name="address" required>
                        </div>
                        <div class="input-field">
                            <label for="contact">Contact Number:</label>
                            <input type="tel" id="contact" name="contact"
                                value="<?php echo htmlspecialchars($phone); ?>" required>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="main-column" style="display: flex; gap: 20px;">
                    <div class="column" style="flex: 1;">
                        <div class="input-field">
                            <label>Room Type<span style="color:red"> *</span></label> <br>
                            <select name="roomtype" id="room-type" onchange="filterRooms()" required
                                style="background: #454545; width: 100%; padding: 8px 11px; border: 1px solid #ddd; border-radius: 0px; font-size: 13px; color: white;">
                                <option value="" disabled selected>Select Room type</option>
                                <?php
                                $sql_room_types = "SELECT DISTINCT roomtype FROM add_room_management";
                                $result_room_types = $conn->query($sql_room_types);
                                while ($row = $result_room_types->fetch_assoc()): ?>
                                    <option value="<?php echo htmlspecialchars($row['roomtype']); ?>">
                                        <?php echo htmlspecialchars($row['roomtype']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="column" style="flex: 1;">
                        <div class="input-field">
                            <label>Quantity of Rooms:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" required>
                        </div>
                    </div>
                </div>
                <div class="main-column" style="display: flex; gap: 20px;">
                    <div class="column" style="flex: 1;">
                        <div class="input-field">
                            <label>Room Number<span style="color:red"> *</span></label>
                            <select name="room_number" id="room-number"
                                style="background: #454545; width: 100%; padding: 8px 11px; border: 1px solid #ddd; border-radius: 0px; font-size: 13px; color: white;"
                                required>
                                <option value="" disabled selected>Select a room number</option>
                                <?php foreach ($roomnumbers as $roomnumber): ?>
                                    <option value="<?php echo htmlspecialchars($roomnumber); ?>">Room
                                        <?php echo htmlspecialchars($roomnumber); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="main-column" style="display: flex; gap: 20px;">
                    <div class="column" style="flex: 1;">
                        <div class="input-field">
                            <label for="number">Arrival Date:</label>
                            <input type="date" id="arrival_date" name="arrival_date"
                                value="<?php echo $arrival_date; ?>">
                        </div>
                    </div>
                    <div class="column" style="flex: 1;">
                        <div class="input-field">
                            <label for="number">Departure Date:</label>
                            <input type="date" id="departure_date" name="departure_date"
                                value="<?php echo $departure_date; ?>">
                        </div>
                    </div>
                </div>
                <div class="main-column" style="display: flex; gap: 20px;">
                    <div class="column" style="flex: 1;">
                        <div class="input-field" id="payment-info" style="display: none;">
                            <label>Total Room Price: </label>
                            <span id="total_payment"
                                style="border: 1px solid #ccc; padding: 5px; display: inline-block; border-radius: 5px; background-color: #f9f9f9;">0.00</span>
                        </div>
                        <input type="hidden" id="hidden_total_payment" name="total_payment" value="0.00">
                    </div>
                </div>
                <hr>
                <div id="room-entries"></div>
                <div class="btn-mod">
                    <button type="button" onclick="addRoomEntry()">Add Another Room</button>
                    <button type="button" onclick="calculateTotalPayment()">Calculate Total</button>
                    <button type="submit">Next</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let roomCount = 1;

        function addRoomEntry() {
            const roomEntries = document.getElementById('room-entries');
            const newRoomEntry = document.createElement('div');
            newRoomEntry.classList.add('room-entry');
            newRoomEntry.innerHTML = `
                <div class="main-column" style="display: flex; gap: 20px;">
                    <div class="column" style="flex: 1;">
                        <div class="input-field">
                            <label>Room Type<span style="color:red"> *</span></label> <br>
                            <select name="rooms[${roomCount}][roomtype]" onchange="filterRoomsEntry(this)" required
                                style="background: #454545; width: 100%; padding: 8px 11px; border: 1px solid #ddd; border-radius: 0px; font-size: 13px; color: white;">
                                <option value="" disabled selected>Select Room type</option>
                                <?php
                                $sql_room_types = "SELECT DISTINCT roomtype FROM add_room_management";
                                $result_room_types = $conn->query($sql_room_types);
                                while ($row = $result_room_types->fetch_assoc()): ?>
                                                                <option value="<?php echo htmlspecialchars($row['roomtype']); ?>">
                                                                    <?php echo htmlspecialchars($row['roomtype']); ?>
                                                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="column" style="flex: 1;">
                        <div class="input-field">
                            <label>Quantity of Rooms:</label>
                            <input type="number" name="rooms[${roomCount}][quantity]" value="1" min="1" required>
                        </div>
                    </div>
                </div>
                <div class="main-column" style="display: flex; gap: 20px;">
                    <div class="column" style="flex: 1;">
                        <div class="input-field">
                            <label>Room Number<span style="color:red"> *</span></label>
                            <select name="rooms[${roomCount}][room_number]" required
                                style="background: #454545; width: 100%; padding: 8px 11px; border: 1px solid #ddd; border-radius: 0px; font-size: 13px; color: white;">
                                <option value="" disabled selected>Select a room number</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="input-field">
                    <label>Total Room Price: </label>
                    <span id="second_total_payment_${roomCount}" style="border: 1px solid #ccc; padding: 5px; display: inline-block; border-radius: 5px; background-color: #f9f9f9;">0.00</span>
                </div>
                <input type="hidden" id="hidden_second_total_payment_${roomCount}" name="rooms[${roomCount}][second_total_payment]" value="0.00">
                <hr>
            `;
            roomEntries.appendChild(newRoomEntry);
            roomCount++;

            // Add event listener for the new room number select
            newRoomEntry.querySelector('select[name*="[room_number]"]').addEventListener('change', function () {
                const roomNumber = this.value;
                const roomType = newRoomEntry.querySelector('select[name*="[roomtype]"]').value;
                const quantity = newRoomEntry.querySelector('input[name*="[quantity]"]').value;

                if (roomNumber && roomType) {
                    fetch(`get_price.php?roomtype=${roomType}&roomnumber=${roomNumber}`)
                        .then(response => response.json())
                        .then(data => {
                            const roomPrice = data.price ? data.price : 0; // Set price in span
                            const totalPayment = roomPrice * quantity; // Calculate total payment for this entry
                            document.getElementById(`second_total_payment_${roomCount - 1}`).textContent = totalPayment.toFixed(2); // Display total payment
                            document.getElementById(`hidden_second_total_payment_${roomCount - 1}`).value = totalPayment.toFixed(2); // Set hidden input value
                            calculateTotalPayment(); // Recalculate total payment for all rooms
                        });
                }
            });
        }

        function filterRooms() {
            const roomType = document.getElementById('room-type').value;

            if (roomType === '') {
                document.getElementById('room-number').innerHTML = "<option value=''>Select a room type first</option>";
                return;
            }

            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'room_availability.php?roomtype=' + roomType, true);

            xhr.onload = function () {
                if (xhr.status === 200) {
                    document.getElementById('room-number').innerHTML = xhr.responseText;
                } else {
                    alert('Error fetching data');
                }
            };

            xhr.send();
        }

        function filterRoomsEntry(selectElement) {
            const roomType = selectElement.value;
            const roomEntry = selectElement.closest('.room-entry');

            if (roomType === '') {
                roomEntry.querySelector('select[name*="[room_number]"]').innerHTML = "<option value=''>Select a room type first</option>";
                return;
            }

            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'room_availability.php?roomtype=' + roomType, true);

            xhr.onload = function () {
                if (xhr.status === 200) {
                    const roomNumberSelect = roomEntry.querySelector('select[name*="[room_number]"]');
                    roomNumberSelect.innerHTML = xhr.responseText; // Populate room numbers
                } else {
                    alert('Error fetching data');
                }
            };

            xhr.send();
        }

        document.querySelector('button[type="button"][onclick="calculateTotalPayment()"]').addEventListener('click', function () {
            document.getElementById('payment-info').style.display = 'block'; // Show total payment
            document.getElementById('down-payment-info').style.display = 'block'; // Show down payment
            calculateTotalPayment(); // Call the function to calculate payment
        });

        function calculateTotalPayment() {
            const arrivalDate = new Date(document.getElementById('arrival_date').value);
            const departureDate = new Date(document.getElementById('departure_date').value);
            const quantity = parseInt(document.getElementById('quantity').value) || 1; // Get quantity
            let totalPayment = 0;

            if (arrivalDate && departureDate && arrivalDate < departureDate) {
                const timeDifference = departureDate - arrivalDate;
                const numberOfDays = timeDifference / (1000 * 3600 * 24); // Convert milliseconds to days

                // Calculate total payment for each room entry
                const roomEntries = document.querySelectorAll('.room-entry');
                roomEntries.forEach(entry => {
                    const roomPrice = parseFloat(entry.querySelector('span[id^="second_total_payment_"]').textContent) || 0;
                    totalPayment += roomPrice; // Add to total payment
                });

                document.getElementById('total_payment').textContent = (totalPayment * numberOfDays).toFixed(2); // Display total payment
                document.getElementById('hidden_total_payment').value = (totalPayment * numberOfDays).toFixed(2); // Set hidden input value
            } else {
                document.getElementById('total_payment').textContent = '0.00'; // Reset if dates are invalid
            }
        }

        // Add event listeners to trigger the calculation when relevant inputs change
        document.getElementById('arrival_date').addEventListener('change', calculateTotalPayment);
        document.getElementById('departure_date').addEventListener('change', calculateTotalPayment);
        document.getElementById('quantity').addEventListener('change', calculateTotalPayment);
    </script>

    <span id="room_price" style="display:none;"></span>
</body>

</html>