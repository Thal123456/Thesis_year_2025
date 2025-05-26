<?php
include 'php/connection.php';
?>
<table id="bookingTable">
    <thead>
        <tr>
            <th style="text-align: center;">Guest Name</th>
            <th style="text-align: center;">Total Payment</th>
            <th style="text-align: center;">Down Payment</th>
            <th style="text-align: center;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT room_id, roomnumber, roomtype, checkin, checkout, fullname, email, amount, address, Totalguest, phonenumber, accompany, downpayment FROM room_reservation WHERE reservation_status='2' ";
        $result = $conn->query($sql);
        $status = "• Pending";
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                echo "<td>" . htmlspecialchars($row['amount']) . "</td>";
                echo "<td>" . htmlspecialchars($row['downpayment']) . "</td>";
                echo "<td style = 'color: #C89002; font-weight: bold;'>" . htmlspecialchars($status) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr class='del-mes'><td colspan='6' style ='color: red;'>No room pending found</td></tr>";
        }
        ?>
    </tbody>

    <tbody>
        <?php
        $sql = "SELECT facility_id, fullname, email, amount, downpayment FROM facility_reservation WHERE reservation_status='2'";
        $result = $conn->query($sql);
        $status = "• Pending";
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                echo "<td>" . htmlspecialchars($row['amount']) . "</td>";
                echo "<td>" . htmlspecialchars($row['downpayment']) . "</td>";
                echo "<td style = 'color: #C89002; font-weight: bold;'>" . htmlspecialchars($status) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr class='del-mes'><td colspan='6' style ='color: red;' >No facility pending found</td></tr>";
        }
        ?>
    </tbody>
</table>

<style>
    #bookingTable td {
        font-size: 14px;

    }

    #bookingTable {
        max-width: 550px;
    }
</style>