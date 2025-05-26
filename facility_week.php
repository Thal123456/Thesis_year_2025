<?php
include 'php/connection.php';


if (isset($_GET['facility_date'])) {
    $today = $_GET['facility_date'];
    $weekAgo = date('Y-m-d', strtotime($today . ' -6 days'));

    // Fetching facility statistics for the specified week
    $facilityStatsQuery = "SELECT 
            DAYNAME(checkin) as day_of_week,
            SUM(numguest) as total_guests
        FROM facility_reservation
        WHERE checkin BETWEEN '$weekAgo' AND '$today'
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY DAYNAME(checkin)
        ORDER BY FIELD(DAYNAME(checkin), 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')";

    $facilityStatsResult = $conn->query($facilityStatsQuery);

    $allDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $facilityStats = array_fill_keys($allDays, 0);

    while ($row = $facilityStatsResult->fetch_assoc()) {
        $facilityStats[$row['day_of_week']] = $row['total_guests'];
    }

    // Fetching occupied facilities for the specified week
    $occupiedFacilitiesQuery = "SELECT 
            DAYNAME(checkin) as day_of_week,
            COUNT(*) as occupied_facilities
        FROM facility_reservation
        WHERE checkin BETWEEN '$weekAgo' AND '$today'
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY DAYNAME(checkin)
        ORDER BY FIELD(DAYNAME(checkin), 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')";

    $occupiedFacilitiesResult = $conn->query($occupiedFacilitiesQuery);
    $occupiedFacilities = array_fill_keys($allDays, 0);

    while ($row = $occupiedFacilitiesResult->fetch_assoc()) {
        $occupiedFacilities[$row['day_of_week']] = $row['occupied_facilities'];
    }

    // Prepare the response
    echo json_encode([
        'labels' => array_keys($facilityStats),
        'data' => array_values($facilityStats),
        'occupied_facilities' => array_values($occupiedFacilities) // Added occupied facilities data
    ]);
    exit; // Stop further execution
}
?>


<canvas id="facilityStatsChart" style="width: 100%; height: 400px;"></canvas>
<div class="week-navigation">
    <button id="prevFacilityWeek" class="btn"><i class="fa-solid fa-caret-left fa-2xs"
            style="color: #ffffff; font-size: 15px;"></i>Previous Week</button>
    <button id="nextFacilityWeek" class="next-btn">Next Week<i class="fa-solid fa-caret-right fa-2xs"
            style="color: #ffffff; font-size: 15px; margin-left: 10px;"></i></button>
</div>
<script>
    let currentFacilityDate = new Date(); // Start with the current date for facilities

    function fetchFacilityStats() {
        const weekAgo = new Date(currentFacilityDate);
        weekAgo.setDate(currentFacilityDate.getDate() - 6);
        const url = `facility_week.php?facility_date=${currentFacilityDate.toISOString().split('T')[0]}`; // Ensure the URL is correct

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(newData => {
                const facilityCtx = document.getElementById('facilityStatsChart').getContext('2d');
                // Clear previous chart if it exists
                if (window.myFacilityChart) {
                    window.myFacilityChart.destroy();
                }
                window.myFacilityChart = new Chart(facilityCtx, {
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
                            label: 'Occupied Facilities', // Added dataset for occupied facilities
                            data: newData.occupied_facilities, // Use the new occupied facilities data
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
                                text: `Facility Statistics - Week of ${weekAgo.toISOString().split('T')[0]} to ${currentFacilityDate.toISOString().split('T')[0]}`
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    }

    document.getElementById('prevFacilityWeek').addEventListener('click', function () {
        currentFacilityDate.setDate(currentFacilityDate.getDate() - 7);
        fetchFacilityStats();
    });

    document.getElementById('nextFacilityWeek').addEventListener('click', function () {
        currentFacilityDate.setDate(currentFacilityDate.getDate() + 7);
        fetchFacilityStats();
    });

    // Initial fetch
    fetchFacilityStats();
</script>