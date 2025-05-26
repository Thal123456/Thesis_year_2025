<?php
session_start();
include('session/sessioncheck.php');
include 'php/connection.php';

// Set default value
$view = 'room_week.php';

// Check if a selection has been made
if (isset($_POST['time-filter'])) {
    $room_filter = $_POST['time-filter'];

    if ($room_filter == 'room_monthly') {
        $view = 'room_month.php';
    } elseif ($room_filter == 'room_yearly') {
        $view = 'room_year.php';
    }
}

$facilityview = 'facility_week.php'; // Default view

// Check if a selection has been made
if (isset($_POST['time-filter-facility'])) {
    $filter = $_POST['time-filter-facility'];

    if ($filter == 'monthly') {
        $facilityview = 'facility_month.php';
    } elseif ($filter == 'yearly') {
        $facilityview = 'facility_year.php';
    }
}

$availabilityview = 'room_availability.php'; // Default view

if (isset($_POST['availability-filter'])) {
    $filter = $_POST['availability-filter'];

    if ($filter == 'Facilityavailability') {
        $availabilityview = 'facility_availability.php';
    }
}

$summaryview = 'd_pending.php'; // Default view

if (isset($_POST['summary-filter'])) {
    $filter = $_POST['summary-filter'];

    if ($filter == 'pending') {
        $summaryview = 'd_pending.php';
    } elseif ($filter == 'confirmed') {
        $summaryview = 'd_confirmed.php';
    }
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_picture);
$stmt->fetch();
$stmt->close();
?>

<?php include 'includes/head.php'; ?>
<title> Super Admin Dashboard | Hostel Management </title>

<body>
    <?php include 'includes/sidebar.php'; ?>
    <?php include 'includes/header.php'; ?>
    <main>
        <div class="four-box-container">
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">Dashboard</span>
            </div>
        </div>
        <div class="four-box-container"
            style="cursor: default; color: #8b8b8b; margin-top: 7px; font-weight: 500; font-size: 14.5px;">
            Provides a comprehensive overview with key metrics, including room and facility occupancy, upcoming
            reservations, guest arrivals/departures, and financial summaries.
        </div>
        <div class="top-box-container">
            <div class="top-box-info">
                <i class='bx bxs-calendar-check'></i>
                <span class="text">
                    <?php
                    $today_date = date('Y-m-d');

                    $totalGuestsQuery1 = "SELECT SUM(Totalguest) as room_arrival_total_guests FROM room_reservation WHERE status IN ('Reserved', 'checkin') AND checkin = '$today_date' AND reservation_status IN (0, 1)";
                    $totalGuestsResult1 = $conn->query($totalGuestsQuery1);
                    $totalGuestsRow1 = $totalGuestsResult1->fetch_assoc();
                    $totalGuests1 = $totalGuestsRow1['room_arrival_total_guests'] ?? 0;

                    $totalGuestsQuery2 = "SELECT SUM(numguest) as facility_arrival_total_guests FROM facility_reservation WHERE status IN ('Reserved', 'checkin') AND checkin = '$today_date' AND reservation_status IN (0, 1)";
                    $totalGuestsResult2 = $conn->query($totalGuestsQuery2);
                    $totalGuestsRow2 = $totalGuestsResult2->fetch_assoc();
                    $totalGuests2 = $totalGuestsRow2['facility_arrival_total_guests'] ?? 0;

                    $totalGuests = $totalGuests1 + $totalGuests2;
                    ?>
                    <h3><?php echo $totalGuests; ?></h3>
                    <p>Arrival</p>
                </span>
            </div>
            <div class="top-box-info">
                <i class='bx bxs-dollar-circle'></i>
                <span class="text">
                    <?php
                    $today_date = date('Y-m-d');

                    $totalGuestsQuery3 = "SELECT SUM(Totalguest) as room_departure_total_guests FROM room_reservation WHERE status = 'checkout' AND checkout = '$today_date' AND reservation_status IN (0, 1)";
                    $totalGuestsResult3 = $conn->query($totalGuestsQuery3);
                    $totalGuestsRow3 = $totalGuestsResult3->fetch_assoc();
                    $totalGuests3 = $totalGuestsRow3['room_departure_total_guests'] ?? 0;

                    $totalGuestsQuery4 = "SELECT SUM(numguest) as facility_departure_total_guests FROM facility_reservation WHERE status = 'checkout' AND checkout = '$today_date' AND reservation_status IN (0, 1)";
                    $totalGuestsResult4 = $conn->query($totalGuestsQuery4);
                    $totalGuestsRow4 = $totalGuestsResult4->fetch_assoc();
                    $totalGuests4 = $totalGuestsRow4['facility_departure_total_guests'] ?? 0;

                    $departure = $totalGuests3 + $totalGuests4;
                    ?>
                    <h3><?php echo $departure; ?></h3>
                    <p>Departure</p>
                </span>
            </div>
            <div class="top-box-info">
                <i class='bx bxs-group'></i>
                <span class="text">
                    <?php
                    $today_date = date('Y-m-d');
                    $occupied_room_query = "SELECT * FROM room_reservation WHERE status IN ('Reserved', 'checkin', 'checkout') AND checkin = '$today_date' AND reservation_status IN (0, 1)";
                    $result = mysqli_query($conn, $occupied_room_query);

                    if ($result) {
                        $occupied_rooms_today = mysqli_num_rows($result);
                    } else {
                        $occupied_rooms_today = 0;
                    }
                    ?>
                    <h3><?php echo htmlspecialchars($occupied_rooms_today); ?></h3>
                    <p>Occupied Room</p>
                </span>
            </div>
            <div class="top-box-info">
                <i class='bx bxs-dollar-circle'></i>
                <span class="text">
                    <?php
                    $today_date = date('Y-m-d');
                    $occupied_facility_query = "SELECT * FROM facility_reservation WHERE status IN ('Reserved', 'checkin', 'checkout') AND checkin = '$today_date' AND reservation_status IN (0, 1)";
                    $result2 = mysqli_query($conn, $occupied_facility_query);

                    if ($result2) {
                        $occupied_facility_today = mysqli_num_rows($result2);
                    } else {
                        $occupied_facility_today = 0;
                    }
                    ?>
                    <h3><?php echo htmlspecialchars($occupied_facility_today); ?></h3>
                    <p>Occupied facilities</p>
                </span>
            </div>
        </div>


        <div class="box-info-container">
            <div class="room-box-info">
                <div class="room_statistics">
                    <div class="head">
                        <h4>Room Statistics</h4>
                        <form method="POST">
                            <label for="time-filter">Filter by:</label>
                            <select id="time-filter" name="time-filter" onchange="this.form.submit()">
                                <option value="weekly" <?php if ($view == 'room_weekly.php')
                                    echo 'selected'; ?>>Weekly
                                </option>
                                <option value="room_monthly" <?php if ($view == 'room_month.php')
                                    echo 'selected'; ?>>
                                    Monthly</option>
                                <option value="room_yearly" <?php if ($view == 'room_year.php')
                                    echo 'selected'; ?>>Yearly
                                </option>
                            </select>
                        </form>
                    </div>
                    <?php include($view); ?>
                </div>
            </div>

            <div class="facility-box-info">
                <div class="facility_statistics">
                    <div class="head">
                        <h4>Availability</h4>
                        <form id="availability-form" method="POST">
                            <label for="availability-filter">Filter by:</label>
                            <select id="availability-filter" name="availability-filter" onchange="this.form.submit()">
                                <option value="Roomavailability" <?php if ($availabilityview == 'room_availability.php')
                                    echo 'selected'; ?>>Room</option>
                                <option value="Facilityavailability" <?php if ($availabilityview == 'facility_availability.php')
                                    echo 'selected'; ?>>Facility
                                </option>
                            </select>
                        </form>
                    </div>
                    <div id="availability-content">
                        <?php include($availabilityview); ?>
                    </div>
                </div>
            </div>

        </div>

        <div class="box-info-container">
            <div class="facility-box-info">
                <div class="facility_statistics">
                    <div class="head" style="margin-bottom: 30px;">
                        <h4>Facility Statistics</h4>
                        <form method="POST">
                            <label for="time-filter-facility">Filter by:</label>
                            <select id="time-filter-facility" name="time-filter-facility" onchange="this.form.submit()">
                                <option value="weekly" <?php if ($facilityview == 'facility_week.php')
                                    echo 'selected'; ?>>Weekly</option>
                                <option value="monthly" <?php if ($facilityview == 'facility_month.php')
                                    echo 'selected'; ?>>Monthly</option>
                                <option value="yearly" <?php if ($facilityview == 'facility_year.php')
                                    echo 'selected'; ?>>Yearly</option>
                            </select>
                        </form>
                    </div>
                    <?php include($facilityview); ?>
                </div>
            </div>
            <div class="facility-box-info">
                <div class="facility_statistics">
                    <div class="head" style="margin-bottom: 20px;">
                        <h4>Transaction Summary</h4>
                        <form method="POST">
                            <label for="summary-filter">Filter by:</label>
                            <select id="summary-filter" name="summary-filter" onchange="this.form.submit()">
                                <option value="pending" <?php if ($summaryview == 'd_pending.php')
                                    echo 'selected'; ?>>Pending</option>
                                <option value="confirmed" <?php if ($summaryview == 'd_confirmed.php')
                                    echo 'selected'; ?>>Confirmed</option>
                            </select>
                        </form>
                    </div>
                    <div id="summary-view" style="overflow: auto; max-height: 320px;">
                        <?php include($summaryview); ?>
                    </div>
                </div>
            </div>

        </div>

        <div class="box-info-container">
            <div class="facility-box-info">
                <div style=" flex: 1; min-width: 300px; background: #ffffff; border-radius: 8px;
                    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);">
                    <?php
                    $today_date = date('Y-m-d');
                    $totalGuestsQuery1 = "SELECT fullname, accompany FROM room_reservation WHERE status IN ('Reserved', 'checkin') AND checkin = '$today_date' AND reservation_status IN (0, 1)";
                    $totalGuestsResult1 = $conn->query($totalGuestsQuery1);
                    $totalGuestsRow1 = $totalGuestsResult1->fetch_all(MYSQLI_ASSOC);
                    $totalGuestsQuery2 = "SELECT fullname FROM facility_reservation WHERE status IN ('Reserved', 'checkin') AND checkin = '$today_date' AND reservation_status IN (0, 1)";
                    $totalGuestsResult2 = $conn->query($totalGuestsQuery2);
                    $totalGuestsRow2 = $totalGuestsResult2->fetch_all(MYSQLI_ASSOC);
                    $totalGuests = array_merge($totalGuestsRow1, $totalGuestsRow2);
                    ?>
                    <span class="text" style="display: block;">
                        <h4
                            style="color: #2c3e50; font-size: 19px;  padding-bottom: 5px; border-bottom: 3px solid #3498db; display: inline-block;">
                            Arrival</h4>
                        <?php if (empty($totalGuests)): ?>
                            <p style="color: #7f8c8d; font-style: italic; text-align: center; padding: 20px;">No
                                Arrival</p>
                        <?php else: ?>
                            <table
                                style="width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 15px; background: #ffffff; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                <thead>
                                    <tr>
                                        <th
                                            style="background: #2c3e50; color: #ffffff; padding: 15px; text-align: center; font-weight: 500; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #34495e;">
                                            Full Name</th>
                                        <th
                                            style="background: #2c3e50; color: #ffffff; padding: 15px; text-align: center; font-weight: 500; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #34495e;">
                                            Accompany</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($totalGuests as $guest): ?>
                                        <tr style="transition: background-color 0.2s ease;">
                                            <td
                                                style="padding: 12px 15px; border-bottom: 1px solid #eee; font-size: 14px; color: #555;">
                                                <?php echo htmlspecialchars($guest['fullname'] ?? $guest['fullname']); ?>
                                            </td>
                                            <td
                                                style="padding: 12px 15px; border-bottom: 1px solid #eee; font-size: 14px; color: #555;">
                                                <?php echo htmlspecialchars($guest['accompany'] ?? 'guests'); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
            <div class="facility-box-info">
                <div
                    style="flex: 1; min-width: 300px; background: #ffffff; border-radius: 8px; box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);">
                    <?php
                    $today_date = date('Y-m-d');
                    $totalGuestsQuery1 = "SELECT Fullname, accompany FROM room_reservation WHERE status = 'checkout' AND checkout = '$today_date' AND reservation_status IN (0, 1)";
                    $totalGuestsResult1 = $conn->query($totalGuestsQuery1);
                    $totalGuestsRow1 = $totalGuestsResult1->fetch_all(MYSQLI_ASSOC);
                    $totalGuestsQuery2 = "SELECT fullname FROM facility_reservation WHERE status = 'checkout' AND checkout = '$today_date' AND reservation_status IN (0, 1)";
                    $totalGuestsResult2 = $conn->query($totalGuestsQuery2);
                    $totalGuestsRow2 = $totalGuestsResult2->fetch_all(MYSQLI_ASSOC);
                    $totalGuests = array_merge($totalGuestsRow1, $totalGuestsRow2);
                    ?>
                    <span class="text" style="display: block;">
                        <h4
                            style="color: #2c3e50; font-size: 19px; margin-bottom: 20px; padding-bottom: 5px; border-bottom: 3px solid  #e74c3c; display: inline-block;">
                            Departure</h4>
                        <?php if (empty($totalGuests)): ?>
                            <p style="color: #7f8c8d; font-style: italic; text-align: center; padding: 20px;">No
                                departure</p>
                        <?php else: ?>
                            <table
                                style="width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 15px; background: #ffffff; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                <thead>
                                    <tr>
                                        <th
                                            style="background: #2c3e50; color: #ffffff; padding: 15px; text-align: center; font-weight: 500; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #34495e;">
                                            Full Name</th>
                                        <th
                                            style="background: #2c3e50; color: #ffffff; padding: 15px; text-align: center; font-weight: 500; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #34495e;">
                                            Accompany</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($totalGuests as $guest): ?>
                                        <tr style="transition: background-color 0.2s ease;">
                                            <td
                                                style="padding: 12px 15px; border-bottom: 1px solid #eee; font-size: 14px; color: #555;">
                                                <?php echo htmlspecialchars($guest['Fullname'] ?? $guest['fullname']); ?>
                                            </td>
                                            <td
                                                style="padding: 12px 15px; border-bottom: 1px solid #eee; font-size: 14px; color: #555;">
                                                <?php echo htmlspecialchars($guest['accompany'] ?? 'guests'); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>
        <div class="box-info-container">
            <div class="calendar-box-info">
                <div class="calendar-box">
                    <div class="calendar-head">
                        <h4 style="font-size: 19px;">Calendar</h4>
                        <div class="filter">
                            <label for="time-filter">Filter by:</label>
                            <div class="category">
                                <select id="monthSelect"></select>
                                <select id="yearSelect"></select>
                                <button id="todayButton">Today</button>
                            </div>
                        </div>
                    </div>
                    <div id="calendar">
                        <?php include 'calendar.php'; ?>
                    </div>
                    <div id="reservation-modal">
                        <div id="modal-content">
                            <span class="close-button">&times;</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('reservation-modal');
            const closeButton = document.querySelector('.close-button');

            closeButton.addEventListener('click', function () {
                modal.style.display = 'none';
            });

            // Optional: Close modal when clicking outside of it
            window.onclick = function (event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            };
        });
    </script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="assets/js/experiment.js"></script>
    <script src="assets/js/roombooking.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        console.log('Chart.js loaded:', Chart); // Check if Chart.js is loaded
    </script>


    <!----Start of room statistic----->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
<style>
    #reservation-modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4);
        padding-top: 60px;
    }

    #modal-content {
        position: relative;
        /* Position relative to place the close button */
        background-color: #fefefe;
        margin: 5% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 30%;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        border-radius: 8px;
        height: 400px;
    overflow-y: auto;
    }

    .close-button {
        position: absolute;
        top: 10px;
        right: 15px;
        color: #aaa;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .close-button:hover,
    .close-button:focus {
        color: #000;
        text-decoration: none;
    }

    #modal-content>* {
        flex: 1;
        /* Grow to fill space equally */
        min-width: 45%;
        /* Minimum width for each column */
        box-sizing: border-box;
        /* Include padding and border in element's total width and height */
    }

    .close-button {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close-button:hover,
    .close-button:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    #modal-content>div {
        border-bottom: 1px solid #ccc;
        padding: 15px;
        margin-bottom: 10px;
        background-color: #f9f9f9;
        /* Light background for contrast */
        border-radius: 5px;
        /* Rounded corners */
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        /* Subtle shadow for depth */
        transition: background-color 0.3s ease;
        /* Smooth transition for hover effect */
    }

    #modal-content>div:hover {
        background-color: #e9e9e9;
        /* Slightly darker background on hover */
    }

    #modal-content p {
        margin: 5px 0;
        font-size: 14px;
        color: #333;
        /* Darker text color for readability */
    }

    #modal-content p:first-child {
        font-weight: bold;
        /* Emphasize the guest name */
        font-size: 16px;
    }

    #availability-content {
        padding-bottom: 20px;
    }

    @import url(https://fonts.googleapis.com/css?family=Inter:100,200,300,regular,500,600,700,800,900);

    #bookingTable td {
        font-size: 14px;
        white-space: nowrap;
    }

    #bookingTable td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
        font-size: 14px;
        padding: 20px;
    }

    th {
        text-align: center;
        background-color: #dddddd;
        padding: 17px;
        background: #2c3e50;
        color: white;
        font-weight: 500;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* ----------------------------------------DASHBOARD------------------------------------------*/
    main {
        position: relative;
        left: 265px;
        width: 82%;
        transition: all 0.3s ease;
        padding: 30px 30px;
    }

    .calendar {
        display: flex;
        flex-direction: column;
        height: 100%;
        width: 100%;
    }

    #facilityStatsChart {
        width: 370px;
        height: 280px;
        display: block;
        margin-bottom: 30px;
        box-sizing: border-box;
    }

    .calendar-head {
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .filter {
        display: flex;
        align-items: center;
    }

    .filter label {
        font-size: 14px;
        margin-right: 10px;
    }

    .filter select {
        padding: 5px 5px;
        border-radius: 5px;
        font-size: 12px;
        margin-right: 8px;
        cursor: pointer;
    }

    .head {
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .head h4 {
        font-size: 19px;
    }

    .head label {
        font-size: 14px;
        margin-right: 5px;
    }

    .head select {
        padding: 5px 5px;
        border-radius: 5px;
        font-size: 12px;
        cursor: pointer;
    }

    #calendar {
        font-family: Arial, sans-serif;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }



    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .filter button {
        padding: 7px 10px;
        text-decoration: none;
        color: #fff;
        background-color: #1c2531;
        border-radius: 5px;
        border: none;
        transition: 0.3s ease;
        font-size: 12px;
        cursor: pointer;
    }

    .filter button:hover {
        background-color: #0175FE;
    }

    .calendar-header button {
        background: none;
        border: none;
        font-size: 18px;
        cursor: pointer;
        padding: 5px 10px;
        z-index: 777;
        display: flex;
        align-items: center;
        transition: 0.3s;
    }


    #bookingTable th {
        background-color: #f2f2f2;
        text-align: center;
        padding: 8px;
        border: 1px solid #ddd;
    }


    .calendar-header button:hover {
        background-color: #eaeaea;
        border-radius: 20px;
    }

    .calendar-header h3 {
        margin: 0;
        white-space: nowrap;
    }


    table {
        width: 100%;
        border-collapse: collapse;
        flex-grow: 1;
    }

    .has-reservation {
        background-color: #ffeb3b;
        font-weight: bold;
    }

    @media (max-width: 600px) {

        th,
        td {
            padding: 5px 2px;
            font-size: 0.9em;
        }
    }

    /***Room/facility statistic */
    .room_statistics,
    .facility_statistics,
    .calendar-box {
        width: 100%;
        height: 300px;
        /* Adjust as needed */
    }

    #roomStatsChart,
    #facilityStatsChart {
        width: 100%;
        height: 100%;
    }

    #calender td {
        padding: 17px;
        font-size: 14px;
    }

    .box-info-container {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        margin: 25px 0;
    }

    .top-box-container {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 15px;
    }

    .top-box-info {
        flex: 1;
        min-width: 200px;
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
    }

    .top-box-info i {
        font-size: 32px;
        margin-right: 15px;
    }

    .top-box-info .text {
        flex-grow: 1;
    }

    .top-box-info h3 {
        margin: 0;
        font-size: 24px;
    }

    .top-box-info p {
        margin: 5px 0 0;
        color: #888;
    }

    .room-box-info {
        flex: 1;
        min-width: 200px;
        background-color: #fff;
        padding: 5px 20px 70px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
    }

    .room-box-info i {
        font-size: 32px;
        margin-right: 15px;
    }

    .room-box-info .text {
        flex-grow: 1;
    }

    .room-box-info h3 {
        margin: 0;
        font-size: 24px;
    }

    .room-box-info p {
        margin: 5px 0 0;
        color: #888;
    }

    .facility-box-info {
        flex: 1;
        min-width: 200px;
        background-color: #fff;
        padding: 23px 20px 95px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        overflow-y: auto;
    }

    .facility-box-info i {
        font-size: 32px;
        margin-right: 15px;
    }

    .facility-box-info .text {
        flex-grow: 1;
    }

    .facility-box-info h3 {
        margin: 0;
        font-size: 24px;
    }

    .facility-box-info p {
        margin: 5px 0 0;
        color: #888;
    }

    .calendar-box-info {
        flex: 1;
        min-width: 200px;
        background-color: #fff;
        padding: 23px 20px 220px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
    }

    #bookingTable th {
        text-align: center;
        padding: 17px;
        border: 1px solid #ddd;
        text-align: center;
        padding: 17px;
        background: #2c3e50;
        color: white;
        font-weight: 500;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .calendar-box-info i {
        font-size: 32px;
        margin-right: 15px;
    }

    .calendar-box-info .text {
        flex-grow: 1;
    }

    .calendar-box-info h3 {
        margin: 0;
        font-size: 20px;
    }

    .box-info p {
        margin: 5px 0 0;
        color: #888;
    }

    @media (max-width: 768px) {
        .box-info {
            min-width: calc(50% - 10px);
        }
    }

    @media (max-width: 480px) {
        .box-info {
            min-width: 100%;
        }
    }

    .week-navigation {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .month-navigation {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .year-navigation {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .btn {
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

    .next-btn {
        display: flex;
        align-items: center;
        padding: 5px 0 5px 10px;
        text-decoration: none;
        color: #fff;
        background-color: #1c2531;
        border-radius: 5px;
        border: none;
        justify-content: center;
        margin-left: 10px;
        transition: 0.3s;
        font-size: 12px;
        cursor: pointer;
    }

    .next-btn:hover {
        background-color: #0175FE;
    }

    .btn:hover {
        background-color: #0175FE;
    }
</style>

</html>