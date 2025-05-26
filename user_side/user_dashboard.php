<?php
session_start();
include('../session/sessioncheck.php');
include '../php/connection.php';


$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT profile FROM user_tbl WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_picture);
$stmt->fetch();
$stmt->close();
?>

<?php include 'user-include/user_head.php'; ?>
<title> User Dashboard | Hostel Management </title>

<body>
    <?php include 'user-include/user_sidebar.php'; ?>
    <?php include 'user-include/user_header.php'; ?>
    <main>
        <div class="four-box-container">
            <div class="box-container-title">
                <span style="font-size: 24px; font-weight: bold;">User Dashboard</span>
            </div>
        </div>
        <div class="box-info-container">
            <div class="calendar-box-info">
                <div class="calendar-box">
                    <div class="calendar">
                        <div class="calendar-head">
                            <h4>Calendar</h4>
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
                            <?php include 'user_calendar.php'; ?>
                        </div>
                        <div id="reservation-modal">
                            <div id="modal-content">
                                <span class="close-button">&times;</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- MAIN -->
    <!-- CONTENT -->


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js"
        integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw=="
        crossorigin="anonymous"></script>
    <script src="../assets/js/experiment.js"></script>
    <script src="../assets/js/roombooking.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        console.log('Chart.js loaded:', Chart); // Check if Chart.js is loaded
    </script>


    <!----Start of room statistic----->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
<style>
    html,
    body {
        overflow-x: hidden;
        width: 100%;
        position: relative;
        margin: 0;
        padding: 0;
    }

    table {
        width: 100%;
        height: 400px;
        border-collapse: collapse;
        flex-grow: 1;
    }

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

    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgb(0, 0, 0);
        background-color: rgba(0, 0, 0, 0.4);
        padding-top: 60px;
    }

    .modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    .room-availability {
        margin-top: 20px;
    }

    .room-availability .room {
        margin: 5px 0;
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
        margin-bottom: 25px;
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
        z-index: 999;
        display: flex;
        align-items: center;
        transition: 0.3s;
    }

    .calendar-header button:hover {
        background-color: #eaeaea;
        border-radius: 20px;
    }

    .calendar-header h3 {
        margin: 0;
        white-space: nowrap;
    }

    th,
    td {
        text-align: center;
        padding: 10px 5px;
        border: 1px solid #ddd;
    }

    th {
        background-color: #f2f2f2;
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
        padding: 23px 20px 87px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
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
        padding: 23px 20px 300px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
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
        font-size: 24px;
    }

    .box-info p {
        margin: 5px 0 0;
        color: #888;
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

    #calendar .legend {
        margin-bottom: 40px;
        gap: 15px;
        display: flex;
        justify-content: center;
    }

    #calendar .blue-con {
        font-size: 12px;
        color: gray;
        white-space: nowrap;
    }

    #calendar .red-con {
        font-size: 13px;
        color: gray;
        white-space: nowrap;
    }

    #calendar .blue-con span {
        background-color: #BBDEFB;
        border-radius: 30px;
        font-size: 14px;
        color: black;
        font-weight: 500;
        padding: 15px;
    }

    #calendar .red-con span {
        background-color: #FFCDD2;
        font-size: 14px;
        color: black;
        font-weight: 500;
        border-radius: 30px;
        padding: 15px;
    }

    @media (max-width: 425px) {
        main {
            position: relative;
            width: 106%;
            transition: all 0.3s ease;
            padding: 30px 30px;
            left: -3%;
        }

        table {
            width: 100%;
            height: 100%;
            border-collapse: collapse;
            flex-grow: 1;
        }

        #calendar {
            font-family: Arial, sans-serif;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .calendar-head {
            display: flex;
            flex-direction: column;
            padding: 15px;
            gap: 15px;
        }

        .calendar-head h4 {
            font-size: 18px;
            margin: 0;
            text-align: center;
        }

        .filter {
            width: 100%;
        }

        .filter label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .category {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
        }

        .category select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            background-color: #fff;
        }

        #monthSelect,
        #yearSelect {
            width: 100%;
            height: 40px;
        }

        #todayButton {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            height: 40px;
        }

        #todayButton:active {
            background-color: #0056b3;
        }

        .filter {
            display: flex;
            flex-direction: column;
        }

        .calendar-box-info {
            padding: 23px 20px 375px 20px;
        }

        #modal-content {
            position: relative;
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 85%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border-radius: 8px;
            height: 400px;
            overflow-y: auto;
        }

        .calendar-box-info h3 {
            margin: 0;
            font-size: 16px;
        }

        #calendar .legend {
            margin-bottom: 30px;
            gap: 26px;
            display: flex;
            justify-content: center;
            flex-direction: column;
            text-align: center;
        }

        .legend-container {
            padding: 12px;
            margin: 8px 0;
        }

        .legend {
            gap: 12px;
        }

        .legend-item {
            padding: 8px;
            background: #f8f9fa;
            border-radius: 6px;
        }

        .legend-badge {
            width: 25px;
            height: 25px;
        }

        .legend-badge i {
            font-size: 12px;
        }

        .legend-text h4 {
            font-size: 13px;
        }

        .legend-text p {
            font-size: 11px;
        }

        #calendar .blue-con span {
            background-color: #BBDEFB;
            border-radius: 30px;
            font-size: 12px;
            color: black;
            font-weight: 500;
            padding: 8px 10px;
        }

        #calendar .red-con span {
            background-color: #FFCDD2;
            font-size: 12px;
            color: black;
            font-weight: 500;
            border-radius: 30px;
            padding: 8px 10px;
        }

    }
</style>

</html>