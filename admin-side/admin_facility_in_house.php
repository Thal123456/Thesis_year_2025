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

$facility_name = ''; // Initialize the variable

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $facility_id = isset($_GET['facility_id']) ? htmlspecialchars($_GET['facility_id']) : '';

    $stmt = $conn->prepare("SELECT * FROM facility_reservation WHERE facility_id = ?");
    $stmt->bind_param("i", $facility_id);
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
        $numguest = $row['numguest'];
        $phonenumber = $row['phonenumber'];
        $category = $row['guest_category'];
        $event = $row['event'];
        $facility_type = $row['facility_type'];
        $checkin = $row['checkin']; // Ensure this is correctly fetched
        $checkout = $row['checkout'];
        $facility_name = $row['facilityname']; // Make sure this matches your database column name
        $amount = $row['amount'];
    } else {
        echo "No record found for facility_id: " . $facility_id; // Updated message
        exit;
    }
    $stmt->close();
}


?>

<?php include 'admin-includes/admin_head.php'; ?>
<title> Facility Reservation Management | Hostel Management </title> <!-- Updated title -->

<body>
    <?php include 'admin-includes/admin_sidebar.php'; ?>
    <div id="main-content">
        <?php include 'admin-includes/admin_header.php'; ?>

        <main>
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Facility Reservation Management</span>
                <!-- Updated title -->
            </div>
            <div class="four-box-container"
                style="cursor: default; color: #8b8b8b; font-weight: 500; font-size: 14.5px;">
                Information
                about the Guest

            </div>
            <div class="tab-container">
                <a href="admin_reservation_room.php">
                    <div class="tab" id="roomInfoTab">
                        Add Room Reservation
                    </div>
                </a>
                <a href="admin_reservation_facility.php">
                    <div class="tab active" id="facilityInfoTab"> <!-- Updated active class -->
                        Add Facility Reservation
                    </div>
                </a>
                <div class="breadcrumb" style="font-size: 14.5px;">
                    <a class="active" href="#" style="color: #0175FE">Booking Management</a>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Reservation</span>
                    <i class='bx bx-chevron-right'></i>
                    <span style="cursor: default; color: #5C5C5C">Add Facility Reservation</span> <!-- Updated text -->
                </div>
            </div>
            <div class="horizontal-box" style="width: 100%; margin-top: -15px;">
                <div class="guest-details">
                    <form method="POST" action="admin_facility_in_house.php"> <!-- Updated action -->
                        <input type="hidden" name="updateFacilityId"
                            value="<?php echo htmlspecialchars($facility_id); ?>"> <!-- Updated hidden input -->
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
                                <label>Guests Category<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="guest_category"
                                    value="<?php echo htmlspecialchars($category); ?>" required>
                                <!-- Updated variable -->
                            </div>
                            <div class="form-group" style="width: 24.4%;">
                                <label>Event<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="event"
                                    value="<?php echo htmlspecialchars($event); ?>" required>
                                <!-- Updated variable -->
                            </div>
                        </div>
                        <div class="guest-info-row">
                            <div class="form-group" style="width: 24.4%;">
                                <label>Number of Guests<span style="color:red"> *</span></label>
                                <input class="form-control" type="number" name="numguest"
                                    value="<?php echo htmlspecialchars($numguest); ?>" required>
                                <!-- Updated variable -->
                            </div>
                        </div>
                        <div class="guest-info-title" style="margin-top: 20px;">
                            <h2>Facility Details</h2> <!-- Updated title -->
                        </div>
                        <p><?php echo htmlspecialchars($facility_name); ?></p>
                        <div class="guest-info-row">
                        <div class="form-group">
                                <label>Facility Name<span style="color:red"> *</span></label>
                                <Select class="form-control" name="facility_name" required>
                                    <option value="">Select Facility Name</option>
                                    <?php foreach ($facilitynames as $facilityname): ?>
                                        <option value="<?php echo htmlspecialchars($facility_name); ?>">
                                            <?php echo htmlspecialchars($facility_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Facility Type<span style="color:red"> *</span></label>
                                <input class="form-control" type="text" name="facility_type"
                                    value="<?php echo htmlspecialchars($facility_type); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Arrival Date<span style="color:red"> *</span></label>
                                <input class="form-control" type="date" name="check_in"
                                    value="<?php echo htmlspecialchars($checkin); ?>" required>
                                <!-- Ensure this displays the data -->
                            </div>
                            <div class="form-group">
                                <label>Departure Date<span style="color:red"> *</span></label>
                                <input class="form-control" type="date" name="check_out"
                                    value="<?php echo htmlspecialchars($checkout); ?>" required>
                            </div>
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
                        <div id="additional-rooms"></div><br>
                        <div class="card-footer">
                            <button type="submit" name="submit">Submit</button>
                        </div>
                    </form>
                    <?php
                    include 'php/connection.php';

                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $facility_id = isset($_POST['updateFacilityId']) ? htmlspecialchars($_POST['updateFacilityId']) : ''; // Updated variable name
                        $firstname = isset($_POST['firstname']) ? htmlspecialchars($_POST['firstname']) : '';
                        $middlename = isset($_POST['middlename']) ? htmlspecialchars($_POST['middlename']) : '';
                        $lastname = isset($_POST['lastname']) ? htmlspecialchars($_POST['lastname']) : '';
                        $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
                        $address = isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '';
                        $phonenumber = isset($_POST['contactnum']) ? htmlspecialchars($_POST['contactnum']) : '';
                        $category = isset($_POST['guest_category']) ? htmlspecialchars($_POST['guest_category']) : '';
                        $event = isset($_POST['event']) ? htmlspecialchars($_POST['event']) : ''; // Corrected variable name
                        $totalguest = isset($_POST['numguest']) ? htmlspecialchars($_POST['numguest']) : '';
                        $facility_name = isset($_POST['facility_name']) ? htmlspecialchars($_POST['facility_name']) : ''; // Updated variable name
                        $facility_type = isset($_POST['facility_type']) ? htmlspecialchars($_POST['facility_type']) : ''; // Corrected variable name
                        $checkin = isset($_POST['check_in']) ? htmlspecialchars($_POST['check_in']) : ''; // Ensure this is correctly set
                        $checkout = isset($_POST['check_out']) ? htmlspecialchars($_POST['check_out']) : '';
                        $amount = isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : '';
                        $reservation_status = 1; // Example status value
                    
                        $fullname = trim($firstname . ' ' . $middlename . ' ' . $lastname);

                        $stmt = $conn->prepare("UPDATE facility_reservation SET fullname=?, email=?, address=?, phonenumber=?, guest_category=?, event=?, numguest=?, amount=?, facilityname=?, facility_type=?,  checkin=?, checkout=?, reservation_status=? WHERE facility_id=?"); // Updated table name and variable
                    
                        $stmt->bind_param("sssssssisssssi", $fullname, $email, $address, $phonenumber, $category, $event, $totalguest, $amount, $facility_name, $facility_type, $checkin, $checkout, $reservation_status, $facility_id); // Updated variable
                    
                        if ($stmt->execute()) {
                            echo "<script>
                                    Swal.fire({
                                        title: 'Update successful!',
                                        text: 'Your changes have been saved.',
                                        icon: 'success',
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        window.location.href='admin_facilitybooking.php';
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

    .form-group label {
        margin-bottom: 5px;
        font-size: 15px;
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