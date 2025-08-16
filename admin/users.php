<?php
include('header.php');

// Fetch users from the database
$stmt = $conn->prepare("SELECT user_id, user_name, user_email FROM users");
$stmt->execute();
$users = $stmt->get_result();
?>

<!-- Main content -->
<h1 class="text-center">Users</h1>
<hr class="mx-auto" style="color: black; width: 10%;">

<!-- Customers Table -->
<div class="tables">
    <div class="recent-customers">
        <h2>Customer List</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>Name</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($users->num_rows > 0): ?>
                    <?php while ($user = $users->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $user['user_id']; ?></td>
                            <td><?php echo $user['user_name']; ?></td>
                            <td><?php echo $user['user_email']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include ('footer.php'); ?>
