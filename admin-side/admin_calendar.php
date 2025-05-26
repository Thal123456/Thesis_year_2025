<?php
include 'php/connection.php';

// Query to get all reservations with check-in and check-out dates
$reservationQuery = "
    SELECT checkin, checkout, fullname, 'Room' AS reservation_type FROM room_reservation WHERE reservation_status IN (0,1)
    UNION
    SELECT checkin, checkout, fullname, 'Facility' AS reservation_type FROM facility_reservation WHERE reservation_status IN (0,1)
";

$reservationResult = $conn->query($reservationQuery);
$reservationData = [];

// Function to generate date range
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

// Populate reservation data with all dates between check-in and check-out
while ($row = $reservationResult->fetch_assoc()) {
    $checkin = $row['checkin'];
    $checkout = $row['checkout'];
    $fullname = $row['fullname'];
    $reservationType = $row['reservation_type'];

    $dates = generateDateRange($checkin, $checkout);
    foreach ($dates as $date) {
        if (!isset($reservationData[$date])) {
            $reservationData[$date] = [];
        }
        // Add the full name and reservation type only on the check-in date
        if ($date == $checkin) {
            $reservationData[$date][] = [
                'name' => $fullname,
                'checkin' => true,
                'checkinDate' => $checkin,
                'checkoutDate' => $checkout,
                'type' => $reservationType
            ];
        } else {
            $reservationData[$date][] = [
                'name' => $fullname,
                'checkin' => false,
                'checkinDate' => $checkin,
                'checkoutDate' => $checkout,
                'type' => $reservationType
            ];
        }
    }
}
?>

<script>
    const reservationData = <?php echo json_encode($reservationData); ?>;
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendar = document.getElementById('calendar');
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');
        const todayButton = document.getElementById('todayButton');
        const currentDate = new Date();

        // Define a color palette
        const colorPalette = ['#FFCDD2', '#F8BBD0', '#E1BEE7', '#D1C4E9', '#C5CAE9', '#BBDEFB', '#B3E5FC', '#B2EBF2', '#B2DFDB', '#C8E6C9', '#DCEDC8', '#F0F4C3'];

        // Map to store reservation names and their assigned colors
        const reservationColors = {};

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
        <table style = "height: 400px;">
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
                        let fullName = '';
                        let color = '';

                        if (reservationData[date]) {
                            for (const reservation of reservationData[date]) {
                                const name = reservation.name;
                                if (!reservationColors[name]) {
                                    // Assign a color to the reservation if not already assigned
                                    reservationColors[name] = colorPalette[Object.keys(reservationColors).length % colorPalette.length];
                                }
                                if (reservation.checkin) {
                                    fullName = name;
                                }
                                color = reservationColors[name];
                                break;
                            }
                        }

                        calendarHTML += `<td style="padding: 13px; font-size: 13px; background-color: ${color};" class="${hasReservation}" data-date="${date}">${day}<br><span>${fullName}</span></td>`;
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

        function showReservationInfo(date) {
            console.log('Showing reservation info for date:', date);
            if (reservationData[date]) {
                const reservationDetails = reservationData[date].map(res => `
                <div style="border-bottom: 1px solid #ccc; padding: 10px;">
                    <p>Guest name: ${res.name}</p>
                    <p>Type: ${res.type}</p>
                    <p>Check-in: ${res.checkinDate}</p>
                    <p>Check-out: ${res.checkoutDate}</p>
                </div>
        `).join('');
                document.getElementById('modal-content').innerHTML = reservationDetails;
                document.getElementById('reservation-modal').style.display = 'block';
            } else {
                alert(`No reservations for ${date}`);
            }
        }

        // Initial render
        generateCalendar(currentDate.getMonth(), currentDate.getFullYear());

        window.changeMonth = function (delta) {
            // Update currentDate based on delta
            currentDate.setMonth(currentDate.getMonth() + delta);

            // Update the dropdowns to match currentDate
            monthSelect.value = currentDate.getMonth();
            yearSelect.value = currentDate.getFullYear();

            // Render the updated calendar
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
</style>

<div id="reservation-modal">
    <div id="modal-content"></div>
</div>