<table id="bookingTable" class="table" style="width: 100%; table-layout: fixed; margin-top:10px;">
    <!-- Added table-layout: fixed; -->
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Permission</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT user_id, fullname, email, permission FROM user_tbl WHERE status='1' AND permission='Admin'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) { // Fetch each row
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['permission']); ?></td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='3'>No accounts found.</td></tr>";
        }
        ?>
    </tbody>
</table>