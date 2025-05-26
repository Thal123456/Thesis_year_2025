<?php
include 'php/connection.php';
if (isset($_GET['month_date'])) {
    $today = $_GET['month_date'];
    $year = date('Y', strtotime($today)); // Get the year from the provided date

    // Fetching monthly room statistics for the year
    $roomStatsQuery = "SELECT 
            MONTH(checkin) as month,
            SUM(Totalguest) as total_guests
        FROM room_reservation
        WHERE YEAR(checkin) = '$year'
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY MONTH(checkin)
        ORDER BY MONTH(checkin)";

    $roomStatsResult = $conn->query($roomStatsQuery);
    $monthlyRoomStats = array_fill(0, 12, 0); // Initialize array for 12 months

    while ($row = $roomStatsResult->fetch_assoc()) {
        $monthlyRoomStats[$row['month'] - 1] = $row['total_guests'];
    }

    // Fetching monthly occupied rooms for the year
    $occupiedRoomsQuery = "SELECT 
            MONTH(checkin) as month,
            COUNT(*) as occupied_rooms
        FROM room_reservation
        WHERE YEAR(checkin) = '$year'
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY MONTH(checkin)
        ORDER BY MONTH(checkin)";

    $occupiedRoomsResult = $conn->query($occupiedRoomsQuery);
    $monthlyOccupiedRooms = array_fill(0, 12, 0); // Initialize array for 12 months

    while ($row = $occupiedRoomsResult->fetch_assoc()) {
        $monthlyOccupiedRooms[$row['month'] - 1] = $row['occupied_rooms'];
    }

    // Prepare the response
    echo json_encode([
        'labels' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        'data' => $monthlyRoomStats,
        'occupied_rooms' => $monthlyOccupiedRooms // Added monthly occupied rooms data
    ]);
    exit; // Stop further execution
}
?>

<canvas id="roomStatsMonthChart" style="width: 100%; height: 400px;"></canvas>
<div class="month-navigation">
    <button id="prevYear" class="btn"><i class="fa-solid fa-caret-left fa-2xs"
            style="color: #ffffff; font-size: 15px;"></i>Previous Month</button>
    <button id="nextYear" class="next-btn">Next Month<i class="fa-solid fa-caret-right fa-2xs"
            style="color: #ffffff; font-size: 15px; margin-left: 10px;"></i></button>
</div>
<script>
    let currentDate = new Date(); // Start with the current date

    function fetchRoomStatsMonth() {
        const url = `room_month.php?month_date=${currentDate.toISOString().split('T')[0]}`; // Ensure the URL is correct

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(newData => {
                const roomCtx = document.getElementById('roomStatsMonthChart').getContext('2d');
                // Clear previous chart if it exists
                if (window.myChart) {
                    window.myChart.destroy();
                }
                window.myChart = new Chart(roomCtx, {
                    type: 'bar',
                    data: {
                        labels: newData.labels, // Monthly labels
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
                                    text: 'Month'
                                }
                            }
                        },
                        plugins: {
                            title: {
                                display: true,
                                text: `Room Statistics per Month - ${currentDate.getFullYear()}`
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    }

    document.getElementById('prevYear').addEventListener('click', function () {
        currentDate.setFullYear(currentDate.getFullYear() - 1); // Move to the previous year
        fetchRoomStatsMonth(); // Corrected function name
    });

    document.getElementById('nextYear').addEventListener('click', function () {
        currentDate.setFullYear(currentDate.getFullYear() + 1); // Move to the next year
        fetchRoomStatsMonth(); // Corrected function name
    });


    // Initial fetch
    fetchRoomStatsMonth();
</script>