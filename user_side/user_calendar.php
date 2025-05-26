<?php
include 'php/connection.php';

// Fetch total number of rooms from add_room_management
$roomQuery = "SELECT COUNT(*) as total_rooms FROM add_room_management";
$roomResult = $conn->query($roomQuery);
$totalRooms = $roomResult->fetch_assoc()['total_rooms'];

// Fetch total number of facilities from add_facility_management
$facilityQuery = "SELECT COUNT(*) as total_facilities FROM add_facility_management";
$facilityResult = $conn->query($facilityQuery);
$totalFacilities = $facilityResult->fetch_assoc()['total_facilities'];

// Get reservations
$reservationQuery = "
    SELECT checkin, checkout, fullname, 'Room' AS reservation_type 
    FROM room_reservation 
    WHERE reservation_status IN (0,1)
    UNION
    SELECT checkin, checkout, fullname, 'Facility' AS reservation_type 
    FROM facility_reservation 
    WHERE reservation_status IN (0,1)
";

$reservationResult = $conn->query($reservationQuery);
$reservationData = [];

function generateDateRange($startDate, $endDate)
{
    $dates = [];
    $currentDate = strtotime($startDate);
    $endDate = strtotime($endDate);

    while ($currentDate <= $endDate) {
        $dates[] = date('Y-m-d', $currentDate);
        $currentDate = strtotime('+1 day', $currentDate);
    }
    return $dates;
}

// Process reservations
while ($row = $reservationResult->fetch_assoc()) {
    $checkin = $row['checkin'];
    $checkout = $row['checkout'];
    $fullname = $row['fullname'];
    $reservationType = $row['reservation_type'];

    $dates = generateDateRange($checkin, $checkout);
    foreach ($dates as $date) {
        if (!isset($reservationData[$date])) {
            $reservationData[$date] = [
                'rooms' => [],
                'facilities' => [],
                'available_rooms' => $totalRooms,     // Initialize with total rooms
                'available_facilities' => $totalFacilities  // Initialize with total facilities
            ];
        }

        // Track occupancy based on reservation type
        if ($reservationType == 'Room') {
            $reservationData[$date]['rooms'][] = $fullname;
            $reservationData[$date]['available_rooms']--;
        } else {
            $reservationData[$date]['facilities'][] = $fullname;
            $reservationData[$date]['available_facilities']--;
        }
    }
}

// Pass the data to JavaScript
?>

<script>
    const reservationData = <?php echo json_encode($reservationData); ?>;
    const totalRooms = <?php echo $totalRooms; ?>;
    const totalFacilities = <?php echo $totalFacilities; ?>;

    // Update the modal content to show detailed availability
    function showReservationInfo(date) {
        const modalContent = document.getElementById('modal-content');

        if (reservationData[date]) {
            const roomsOccupied = totalRooms - reservationData[date].available_rooms;
            const facilitiesOccupied = totalFacilities - reservationData[date].available_facilities;

            const content = `
            <div style="padding: 20px; font-family: Arial, sans-serif; max-width: 600px; border: 1px solid #e0e0e0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <h3>Availability for ${date}</h3>
    
    <div style="margin-top: 20px;">
        <h4 style="color: #2c3e50; font-size: 18px; margin-bottom: 15px;">Rooms:</h4>
        <p style="margin: 8px 0; color: #34495e; font-size: 16px;">Total Rooms: ${totalRooms}</p>
        <p style="margin: 8px 0; color: #34495e; font-size: 16px;">Occupied: ${roomsOccupied}</p>
        <p style="margin: 8px 0; color: #34495e; font-size: 16px;">Available: ${reservationData[date].available_rooms}</p>
        
        <h4 style="color: #2c3e50; font-size: 18px; margin: 20px 0 15px 0;">Facilities:</h4>
        <p style="margin: 8px 0; color: #34495e; font-size: 16px;">Total Facilities: ${totalFacilities}</p>
        <p style="margin: 8px 0; color: #34495e; font-size: 16px;">Occupied: ${facilitiesOccupied}</p>
        <p style="margin: 8px 0; color: #34495e; font-size: 16px;">Available: ${reservationData[date].available_facilities}</p>
    </div>
</div>
        `;
            modalContent.innerHTML = content;
        } else {
            modalContent.innerHTML = `
            <div style="padding: 20px;">
                <h3>Availability for ${date}</h3>
                <p>All rooms and facilities are available</p>
                <p>Total Rooms: ${totalRooms}</p>
                <p>Total Facilities: ${totalFacilities}</p>
            </div>
        `;
        }

        document.getElementById('reservation-modal').style.display = 'block';
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendar = document.getElementById('calendar');
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');
        const todayButton = document.getElementById('todayButton');
        const currentDate = new Date();

        // Populate month and year dropdowns
        for (let m = 0; m < 12; m++) {
            monthSelect.options[m] = new Option(new Date(0, m).toLocaleString('default', { month: 'long' }), m);
        }

        const startYear = currentDate.getFullYear() - 5; // Example: last 5 years
        const endYear = currentDate.getFullYear() + 5; // Example: next 5 years
        for (let y = startYear; y <= endYear; y++) {
            yearSelect.options[yearSelect.options.length] = new Option(y, y);
        }

        // Set default month and year to current
        monthSelect.value = currentDate.getMonth();
        yearSelect.value = currentDate.getFullYear();

        function generateCalendar(month, year) {
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            const daysInMonth = lastDay.getDate();
            const startingDay = firstDay.getDay();

            let calendarHTML = `
            <div class="calendar-header">
                <button onclick="changeMonth(-1)">&lt;</button>
                <h3>${new Date(year, month).toLocaleString('default', { month: 'long' })} ${year}</h3>
                <button onclick="changeMonth(1)">&gt;</button>
            </div>
            <div class="legend">
                <div class = "blue-con"><span>Available</span> - Available rooms or facilities</div>
                <div class = "red-con"><span>Reserved</span> - All rooms and facilities are reserved</div>
            </div>
            <table class = "tbl">
                <tr>
                    <th>Sun</th>
                    <th>Mon</th>
                    <th>Tue</th>
                    <th>Wed</th>
                    <th>Thu</th>
                    <th>Fri</th>
                    <th>Sat</th>
                </tr>
                <tr>
            `;
            let day = 1;

            for (let i = 0; i < 6; i++) {
                for (let j = 0; j < 7; j++) {
                    if (i === 0 && j < startingDay) {
                        calendarHTML += '<td></td>';
                    } else if (day > daysInMonth) {
                        break;
                    } else {
                        const date = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                        const hasReservation = reservationData[date] ? 'has-reservation' : '';
                        let color = '';

                        if (reservationData[date]) {
                            const availableRooms = reservationData[date].available_rooms;
                            const availableFacilities = reservationData[date].available_facilities;
                            color = (availableRooms > 0 || availableFacilities > 0) ? '#BBDEFB' : '#FFCDD2';  // Available - blue, Reserved - red
                        }

                        calendarHTML += `
                    <td style="padding: 13px; font-size: 13px; background-color: ${color};" class="${hasReservation}" data-date="${date}">
                        ${day}
                    </td>`;
                        day++;
                    }
                }
                if (day > daysInMonth) {
                    break;
                }
                calendarHTML += '</tr><tr>';
            }

            calendarHTML += '</tr></table>';
            calendar.innerHTML = calendarHTML;

            // Add click event listener to each date cell
            const dateCells = calendar.querySelectorAll('td.has-reservation');
            dateCells.forEach(cell => {
                cell.addEventListener('click', function () {
                    const selectedDate = this.getAttribute('data-date');
                    // Fetch and display reservation information for the selected date
                    showReservationInfo(selectedDate);
                });
            });
        }

        // Initial render
        generateCalendar(currentDate.getMonth(), currentDate.getFullYear());

        window.changeMonth = function (delta) {
            currentDate.setMonth(currentDate.getMonth() + delta);
            monthSelect.value = currentDate.getMonth();
            yearSelect.value = currentDate.getFullYear();
            generateCalendar(currentDate.getMonth(), currentDate.getFullYear());
        };

        function updateCalendar() {
            const selectedMonth = parseInt(monthSelect.value);
            const selectedYear = parseInt(yearSelect.value);
            generateCalendar(selectedMonth, selectedYear);
        }

        monthSelect.addEventListener('change', updateCalendar);
        yearSelect.addEventListener('change', updateCalendar);

        todayButton.addEventListener('click', function () {
            currentDate.setFullYear(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
            monthSelect.value = currentDate.getMonth();
            yearSelect.value = currentDate.getFullYear();
            generateCalendar(currentDate.getMonth(), currentDate.getFullYear());
        });

        // Close modal when clicking outside of it
        window.onclick = function (event) {
            const modal = document.getElementById('reservation-modal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    });
</script>

<style>
    h3 {
        margin: 0;
        color: #2c3e50;
        font-size: 24px;
        border-bottom: 2px solid #3498db;
        padding-bottom: 10px;
    }

    .calendar-cell {
        position: relative;
        min-height: 60px;
    }

    .occupancy-info {
        font-size: 10px;
        margin-top: 4px;
    }

    .room-count {
        color: #e57373;
    }

    .facility-count {
        color: #64b5f6;
    }

    #modal-content {
        max-height: 80vh;
        overflow-y: auto;
    }

    table {
        width: 100%;
        height: 400px;
        border-collapse: collapse;
        flex-grow: 1;
    }

    table td {
        padding: 17px;
    }

    td {
        font-size: 13px;
    }

    #reservation-modal {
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

    #modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
    }

    .legend {
        margin: 10px 0;
        font-size: 14px;
        color: #34495e;
    }

    .legend div {
        margin-bottom: 5px;
    }

    .legend span {
        display: inline-block;
        width: 12px;
        height: 12px;
        margin-right: 10px;
        border-radius: 50%;
    }
</style>

<div id="reservation-modal">
    <div id="modal-content"></div>
</div>