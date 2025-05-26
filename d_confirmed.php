<?php
include 'php/connection.php';
?>

<style>
    #bookingTable {
        width: 100%;
        border-collapse: collapse;
    }

    #bookingTable td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
        font-size: 14px;
    }

    #bookingTable th {
        background-color: #f2f2f2;
    }

    .del-mes {
        color: red;
    }
</style>

<table id="bookingTable">
    <thead>
        <tr>
            <th style="text-align: center;">Guest Name</th>
            <th style="text-align: center;">Booking Details</th>
            <th style="text-align: center;">Date</th>
            <th style="text-align: center;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT room_id, roomnumber, fullname, email, roomtype, checkin FROM room_reservation WHERE reservation_status='1'";
        $result = $conn->query($sql);
        $status = "• Confirmed";
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                echo "<td>" . htmlspecialchars($row['roomtype']) . "</td>";
                echo "<td>" . htmlspecialchars($row['checkin']) . "</td>";
                echo "<td style = 'color: #03A200; font-weight: bold;'>" . htmlspecialchars($status) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr class='del-mes'><td colspan='6'>No bookings found</td></tr>";
        }
        ?>
    </tbody>

    <tbody>
        <?php
        $sql = "SELECT facility_id, fullname, email, facilityname, checkin FROM facility_reservation WHERE reservation_status='1'";
        $result = $conn->query($sql);
        $status = "• Confirmed";
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                echo "<td>" . htmlspecialchars($row['facilityname']) . "</td>";
                echo "<td>" . htmlspecialchars($row['checkin']) . "</td>";
                echo "<td style = 'color: #03A200; font-weight: bold;'>" . htmlspecialchars($status) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr class='del-mes'><td colspan='6'>No bookings found</td></tr>";
        }
        ?>
    </tbody>
</table>