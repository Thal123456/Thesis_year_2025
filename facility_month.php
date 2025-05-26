<?php
include 'php/connection.php';

if (isset($_GET['month_date'])) {
    $today = $_GET['month_date'];
    $year = date('Y', strtotime($today)); // Extract the year

    // Fetching facility statistics for the specified year
    $facilityStatsQuery = "SELECT 
            MONTH(checkin) as month,
            SUM(numguest) as total_guests
        FROM facility_reservation
        WHERE YEAR(checkin) = '$year'
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY MONTH(checkin)
        ORDER BY MONTH(checkin)";

    $facilityStatsResult = $conn->query($facilityStatsQuery);
    $monthlyStats = array_fill(1, 12, 0); // Initialize array for 12 months

    while ($row = $facilityStatsResult->fetch_assoc()) {
        $monthlyStats[$row['month']] = $row['total_guests'];
    }

    // Fetching occupied facilities for the specified year
    $occupiedFacilitiesQuery = "SELECT 
            MONTH(checkin) as month,
            COUNT(*) as occupied_facilities
        FROM facility_reservation
        WHERE YEAR(checkin) = '$year'
        AND status IN ('Reserved', 'checkin', 'checkout')
        GROUP BY MONTH(checkin)
        ORDER BY MONTH(checkin)";

    $occupiedFacilitiesResult = $conn->query($occupiedFacilitiesQuery);
    $monthlyOccupied = array_fill(1, 12, 0); // Initialize array for 12 months

    while ($row = $occupiedFacilitiesResult->fetch_assoc()) {
        $monthlyOccupied[$row['month']] = $row['occupied_facilities'];
    }

    // Prepare the response
    echo json_encode([
        'labels' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        'data' => array_values($monthlyStats),
        'occupied_facilities' => array_values($monthlyOccupied) // Added occupied facilities data
    ]);
    exit; // Stop further execution
}
?>


<canvas id="facilityStatsChart" style="width: 100%; height: 400px;"></canvas>
<div class="month-navigation">
    <button id="prevFacilityMonth" class="btn"><i class="fa-solid fa-caret-left fa-2xs"
            style="color: #ffffff; font-size: 15px;"></i>Previous Month</button>
    <button id="nextFacilityMonth" class="next-btn">Next Month<i class="fa-solid fa-caret-right fa-2xs"
            style="color: #ffffff; font-size: 15px; margin-left: 10px;"></i></button>
</div>
<script>
    let currentFacilityDate = new Date(); // Start with the current date for facilities

    function fetchFacilityStats() {
        const url = `facility_month.php?month_date=${currentFacilityDate.toISOString().split('T')[0]}`; // Ensure the URL is correct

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
                                    text: 'Month'
                                }
                            }
                        },
                        plugins: {
                            title: {
                                display: true,
                                text: `Facility Statistics - Year ${currentFacilityDate.getFullYear()}`
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    }

    document.getElementById('prevFacilityMonth').addEventListener('click', function () {
        currentFacilityDate.setFullYear(currentFacilityDate.getFullYear() - 1); // Move to the previous year
        fetchFacilityStats();
    });

    document.getElementById('nextFacilityMonth').addEventListener('click', function () {
        currentFacilityDate.setFullYear(currentFacilityDate.getFullYear() + 1); // Move to the next year
        fetchFacilityStats();
    });

    // Initial fetch
    fetchFacilityStats();
</script>