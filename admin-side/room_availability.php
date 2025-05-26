<?php
include '../php/connection.php';

// Get the current date or the date selected by the user
if (isset($_GET['selected_date'])) {
    $selected_date = $_GET['selected_date'];
} else {
    // If no date is selected, use the current date
    $selected_date = date('Y-m-d');
}

// Handle the "Previous Day" and "Next Day" buttons
if (isset($_GET['action']) && $_GET['action'] == 'previous') {
    $selected_date = date('Y-m-d', strtotime($selected_date . ' -1 day'));
} elseif (isset($_GET['action']) && $_GET['action'] == 'next') {
    $selected_date = date('Y-m-d', strtotime($selected_date . ' +1 day'));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Availability</title>
</head>

<body>

    <form method="GET">
        <div class="select-container"
            style="display:flex; align-items: center; justify-content: end; margin-bottom: 20px;">
            <label for="date" style="font-size: 14px; margin-right: 5px;">Select Date: </label>
            <input type="date" style="padding: 5px 5px; border-radius: 5px; font-size: 12px; cursor: pointer;" id="date"
                name="selected_date" value="<?php echo $selected_date; ?>" onchange="this.form.submit()">
        </div>
    </form>

    <!-- Display the selected date -->

    <table id="avail">
        <thead>
            <tr>
                <th>Room Type</th>
                <th>Available</th>
                <th>Occupied</th>
                <th>Total Rooms</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch distinct room types from the database
            $room_types_result = $conn->query("SELECT DISTINCT roomtype FROM add_room_management");

            while ($room_type_row = $room_types_result->fetch_assoc()) {
                $room_type = $room_type_row['roomtype'];

                // Get the total room count for the current room type
                $total_result = $conn->query("SELECT COUNT(*) AS total_count FROM add_room_management WHERE roomtype = '$room_type'");
                $total_row = $total_result->fetch_assoc();
                $total_count = $total_row['total_count'];

                // Get the occupied count based on the selected date
                $occupied_query = "
                SELECT COUNT(*) AS occupied_count 
                FROM add_room_management rm
                JOIN room_reservation rr ON rm.roomnumber = rr.roomnumber 
                WHERE rm.roomtype = '$room_type' 
                AND rr.status IN ('checkin', 'Reserved')
                AND rr.checkin <= '$selected_date' 
                AND (rr.checkout >= '$selected_date' OR rr.checkout IS NULL)
                ";
                $occupied_result = $conn->query($occupied_query);
                $occupied_row = $occupied_result->fetch_assoc();
                $occupied_count = $occupied_row['occupied_count'];

                // Debugging: Output the query and result
                echo "<!-- SQL Query: $occupied_query -->";
                echo "<!-- Occupied Count: $occupied_count -->";

                // Calculate available rooms
                $available_count = $total_count - $occupied_count;
                ?>
                <tr>
                    <td><?php echo $room_type; ?></td>
                    <td><?php echo $available_count; ?></td>
                    <td><?php echo $occupied_count; ?></td>
                    <td><?php echo $total_count; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <div class="avail-container" style="display:flex; align-items: center; justify-content: center; margin: 17px 0;">
        <p style="font-size: 14px; ">Showing availability for: <?php echo $selected_date; ?></p>
    </div>

    <form method="GET">
        <div class="navigation" style="display:flex; align-items: center; justify-content: space-between; ">
            <input type="hidden" name="selected_date" value="<?php echo $selected_date; ?>">
            <button type="submit" class="btn" name="action" value="previous"><i class="fa-solid fa-caret-left fa-2xs"
                    style="color: #ffffff; font-size: 15px;"></i>Previous Day</button>
            <button type="submit" name="action" value="next" class="next-btn">Next Day<i
                    class="fa-solid fa-caret-right fa-2xs"
                    style="color: #ffffff; font-size: 15px; margin-left: 10px;"></i></button>
        </div>
    </form>

</body>
<style>
    #avail td {
        padding: 17px;
        font-size: 14px;
    }
</style>

</html>