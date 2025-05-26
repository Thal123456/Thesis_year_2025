<?php
include 'php/connection.php';

if (isset($_GET['blockid'])) {
    $blockedid = intval($_GET['blockid']);
    $sql = "UPDATE user_tbl SET status='1' WHERE user_id=:blockedid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':blockedid', $blockedid, PDO::PARAM_INT);
    $query->execute();
    echo "<script>
        Swal.fire({
            title: 'Success!',
            text: 'User restored successfully',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'userregister.php';
            }
        });
    </script>";
}
?>

<table class="table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Permission</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $blocked_query = "SELECT user_id, fullname, email, permission FROM user_tbl WHERE status = '0' AND permission IN ('User', 'House_Keeping') ORDER BY user_id DESC";
        $blocked_result = $dbh->query($blocked_query);

        if ($blocked_result->rowCount() > 0) {
            while ($blocked_row = $blocked_result->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($blocked_row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($blocked_row['email']); ?></td>
                    <td><?php echo htmlspecialchars($blocked_row['permission']); ?></td>
                    <td>
                        <a href="block_user.php?blockid=<?php echo ($blocked_row['user_id']); ?>" title="click for unblock"
                            onclick="event.preventDefault(); 
                            Swal.fire({
                                title: 'Are you sure?',
                                text: 'You will unblock this user!',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Yes, unblock it!',
                                cancelButtonText: 'No, cancel!'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'userregister.php?blockid=<?php echo ($blocked_row['user_id']); ?>';
                                }
                            });">Unblock</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="4" class="text-center">No blocked users found</td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>