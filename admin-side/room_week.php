<?php
include 'php/connection.php';

if (isset($_GET['date'])) {
    $today = $_GET['date'];
    $weekAgo = date('Y-m-d', strtotime($today . ' -6 days'));

    // Fetching room statistics for the specified week
    $roomStatsQuery = "SELECT 
            DAYNAME(checkin) as day_of_week,
            SUM(Totalguest) as total_guests
        FROM room_reservation
        WHERE checkin BETWEEN '$weekAgo' AND '$today'
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY DAYNAME(checkin)
        ORDER BY FIELD(DAYNAME(checkin), 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')";

    $roomStatsResult = $conn->query($roomStatsQuery);

    $allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $roomStats = array_fill_keys($allDays, 0);

    while ($row = $roomStatsResult->fetch_assoc()) {
        $roomStats[$row['day_of_week']] = $row['total_guests'];
    }

    // Fetching occupied rooms for the specified week
    $occupiedRoomsQuery = "SELECT 
            DAYNAME(checkin) as day_of_week,
            COUNT(*) as occupied_rooms
        FROM room_reservation
        WHERE checkin BETWEEN '$weekAgo' AND '$today'
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY DAYNAME(checkin)
        ORDER BY FIELD(DAYNAME(checkin), 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')";

    $occupiedRoomsResult = $conn->query($occupiedRoomsQuery);
    $occupiedRooms = array_fill_keys($allDays, 0);

    while ($row = $occupiedRoomsResult->fetch_assoc()) {
        $occupiedRooms[$row['day_of_week']] = $row['occupied_rooms'];
    }

    // Prepare the response
    echo json_encode([
        'labels' => array_keys($roomStats),
        'data' => array_values($roomStats),
        'occupied_rooms' => array_values($occupiedRooms) // Added occupied rooms data
    ]);
    exit; // Stop further execution
}

?>


<canvas id="roomStatsChart" style="width: 100%; height: 400px;"></canvas>
<div class="week-navigation">
    <button id="prevWeek" class="btn"><i class="fa-solid fa-caret-left fa-2xs"
            style="color: #ffffff; font-size: 15px;"></i>Previous
        Week</button>
    <button id="nextWeek" class="next-btn">Next Week<i class="fa-solid fa-caret-right fa-2xs"
            style="color: #ffffff; font-size: 15px; margin-left: 10px;"></i></button>
</div>
<script>
    let currentDate = new Date(); // Start with the current date

    function fetchRoomStats() {
        const weekAgo = new Date(currentDate);
        weekAgo.setDate(currentDate.getDate() - 6);
        const url = `room_week.php?date=${currentDate.toISOString().split('T')[0]}`; // Ensure the URL is correct

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(newData => {
                const roomCtx = document.getElementById('roomStatsChart').getContext('2d');
                // Clear previous chart if it exists
                if (window.myChart) {
                    window.myChart.destroy();
                }
                window.myChart = new Chart(roomCtx, {
                    type: 'bar',
                    data: {
                        labels: newData.labels,
                        datasets: [{
                            label: 'Total Guests',
                            data: newData.data,
                            backgroundColor: 'rgba(75, 192, 192, 0.6)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Occupied Rooms', // Added dataset for occupied rooms
                            data: newData.occupied_rooms, // Use the new occupied rooms data
                            backgroundColor: 'rgba(255, 99, 132, 0.6)', // Different color for distinction
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Number of Guests'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Day of Week'
                                }
                            }
                        },
                        plugins: {
                            title: {
                                display: true,
                                text: `Room Statistics - Week of ${weekAgo.toISOString().split('T')[0]} to ${currentDate.toISOString().split('T')[0]}`
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    }

    document.getElementById('prevWeek').addEventListener('click', function () {
        currentDate.setDate(currentDate.getDate() - 7);
        fetchRoomStats();
    });

    document.getElementById('nextWeek').addEventListener('click', function () {
        currentDate.setDate(currentDate.getDate() + 7);
        fetchRoomStats();
    });

    // Initial fetch
    fetchRoomStats();
</script>