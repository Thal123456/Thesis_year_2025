<?php
include '../php/connection.php';

if (isset($_GET['year_group'])) {
    $yearGroup = (int) $_GET['year_group']; // Get the year group from the request
    $startYear = $yearGroup * 7 + 2024; // Calculate start year (2024, 2031, etc.)
    $endYear = $startYear + 6; // Calculate end year (2030, 2037, etc.)

    // Fetching facility statistics for the specified year group
    $facilityStatsQuery = "SELECT 
            YEAR(checkin) as year,
            SUM(numguest) as total_guests
        FROM facility_reservation
        WHERE YEAR(checkin) BETWEEN $startYear AND $endYear
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY YEAR(checkin)
        ORDER BY YEAR(checkin)";

    $facilityStatsResult = $conn->query($facilityStatsQuery);
    $yearlyStats = array_fill($startYear, 7, 0); // Initialize array for years in the group

    while ($row = $facilityStatsResult->fetch_assoc()) {
        $yearlyStats[$row['year']] = $row['total_guests'];
    }

    // Fetching occupied facilities for the specified year group
    $occupiedFacilitiesQuery = "SELECT 
            YEAR(checkin) as year,
            COUNT(*) as occupied_facilities
        FROM facility_reservation
        WHERE YEAR(checkin) BETWEEN $startYear AND $endYear
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY YEAR(checkin)
        ORDER BY YEAR(checkin)";

    $occupiedFacilitiesResult = $conn->query($occupiedFacilitiesQuery);
    $yearlyOccupied = array_fill($startYear, 7, 0); // Initialize array for years in the group

    while ($row = $occupiedFacilitiesResult->fetch_assoc()) {
        $yearlyOccupied[$row['year']] = $row['occupied_facilities'];
    }

    // Prepare the response
    echo json_encode([
        'labels' => array_keys($yearlyStats),
        'data' => array_values($yearlyStats),
        'occupied_facilities' => array_values($yearlyOccupied)
    ]);
    exit; // Stop further execution
}
?>

<canvas id="facilityStatsChart" style="width: 100%; height: 400px;"></canvas>
<div class="year-navigation">
    <button id="prevFacilityYear" class="btn" onclick="changeYearGroup(-1)"><i class="fa-solid fa-caret-left fa-2xs"
            style="color: #ffffff; font-size: 15px;"></i>Previous Group</button>
    <button id="nextFacilityYear" class="next-btn" onclick="changeYearGroup(1)">Next Group<i class="fa-solid fa-caret-right fa-2xs"
            style="color: #ffffff; font-size: 15px; margin-left: 10px;"></i></button>
</div>
<script>
    let currentGroup = 0; // Start with the first group (2024-2030)

    function fetchFacilityStats() {
        const url = `facility_year.php?year_group=${currentGroup}`; // Ensure the URL is correct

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
                        labels: newData.labels, // Years in the group
                        datasets: [{
                            label: 'Total Guests',
                            data: newData.data,
                            backgroundColor: 'rgba(75, 192, 192, 0.6)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Occupied Facilities',
                            data: newData.occupied_facilities,
                            backgroundColor: 'rgba(255, 99, 132, 0.6)',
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
                                text: `Facility Statistics - ${2024 + (currentGroup * 7)} to ${2030 + (currentGroup * 7)}`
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
        fetchFacilityStats(); // Fetch data for the new group
    }

    // Initial fetch
    fetchFacilityStats();
</script>
