<table id="bookingTable" class="table" style="width: 100%; table-layout: fixed; margin-top:10px;">
    <!-- Added table-layout: fixed; -->
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Permission</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT * FROM user_tbl 
        WHERE status = 1 
        AND permission IN ('Admin', 'House_Keeping', 'User') 
        ORDER BY user_id DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) { // Fetch each row
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['permission']); ?></td>
                    <td>
                        <a href="userregister.php?delid=<?php echo ($row['user_id']); ?>" title="click for block" onclick="event.preventDefault(); 
                            Swal.fire({
                                title: 'Are you sure?',
                                text: 'You will block this user!',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Yes, block it!',
                                cancelButtonText: 'No, cancel!'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'userregister.php?delid=<?php echo ($row['user_id']); ?>';
                                }
                            });">Block</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='4'>No accounts found.</td></tr>";
        }
        ?>
    </tbody>
</table>