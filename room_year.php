<?php
include 'php/connection.php';

if (isset($_GET['year_group'])) {
    $yearGroup = (int) $_GET['year_group']; // Get the year group from the request
    $startYear = 2024 + ($yearGroup * 7); // Calculate start year (2024, 2031, etc.)
    $endYear = $startYear + 6; // Calculate end year (2030, 2037, etc.)

    // Fetching yearly room statistics for the specified range
    $roomStatsQuery = "SELECT 
            YEAR(checkin) as year,
            SUM(Totalguest) as total_guests
        FROM room_reservation
        WHERE YEAR(checkin) BETWEEN '$startYear' AND '$endYear'
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY YEAR(checkin)
        ORDER BY YEAR(checkin)";

    $roomStatsResult = $conn->query($roomStatsQuery);
    $yearlyRoomStats = array_fill($startYear, 7, 0); // Initialize array for years

    while ($row = $roomStatsResult->fetch_assoc()) {
        $yearlyRoomStats[$row['year']] = $row['total_guests'];
    }

    // Fetching yearly occupied rooms for the specified range
    $occupiedRoomsQuery = "SELECT 
            YEAR(checkin) as year,
            COUNT(*) as occupied_rooms
        FROM room_reservation
        WHERE YEAR(checkin) BETWEEN '$startYear' AND '$endYear'
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY YEAR(checkin)
        ORDER BY YEAR(checkin)";

    $occupiedRoomsResult = $conn->query($occupiedRoomsQuery);
    $yearlyOccupiedRooms = array_fill($startYear, 7, 0); // Initialize array for years

    while ($row = $occupiedRoomsResult->fetch_assoc()) {
        $yearlyOccupiedRooms[$row['year']] = $row['occupied_rooms'];
    }

    // Prepare the response
    echo json_encode([
        'years' => range($startYear, $endYear), // Array of years in the group
        'data' => array_values($yearlyRoomStats), // Yearly total guests data
        'occupied_rooms' => array_values($yearlyOccupiedRooms) // Yearly occupied rooms data
    ]);
    exit; // Stop further execution
}
?>


<canvas id="roomStatsYearChart" style="width: 100%; height: 400px;"></canvas>
<div class="year-navigation">
    <button id="prevYear" class="btn" onclick="changeYearGroup(-1)"><i class="fa-solid fa-caret-left fa-2xs"
            style="color: #ffffff; font-size: 15px;"></i>Previous Group</button>
    <button id="nextYear" class="next-btn" onclick="changeYearGroup(1)">Next Group<i class="fa-solid fa-caret-right fa-2xs"
            style="color: #ffffff; font-size: 15px; margin-left: 10px;"></i></button>
</div>
<script>
    let currentGroup = 0; // Start with the first group (2024-2030)

    function fetchRoomStatsYear() {
        const url = `room_year.php?year_group=${currentGroup}`; // Update URL to point to the yearly data

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(newData => {
                const roomCtx = document.getElementById('roomStatsYearChart').getContext('2d');
                // Clear previous chart if it exists
                if (window.myChart) {
                    window.myChart.destroy();
                }
                window.myChart = new Chart(roomCtx, {
                    type: 'bar',
                    data: {
                        labels: newData.years, // Yearly labels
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
                                    text: 'Year'
                                }
                            }
                        },
                        plugins: {
                            title: {
                                display: true,
                                text: `Room Statistics - ${2024 + (currentGroup * 7)} to ${2030 + (currentGroup * 7)}`
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    }

    function changeYearGroup(direction) {
        currentGroup += direction;
        if (currentGroup < 0) {
            currentGroup = 0; // Prevent going back before the first group
        }
        if (currentGroup > 7) {
            currentGroup = 7; // Limit to the maximum group (2081-2087)
        }
        fetchRoomStatsYear(); // Fetch data for the new group
    }

    // Initial fetch
    fetchRoomStatsYear();
</script>
