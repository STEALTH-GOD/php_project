<?php
include('header.php');
include('../server/connection.php'); 


// Fetch admin details from the database
$admin_id = $_SESSION['admin_id']; // Assuming admin_id is stored in the session
$stmt = $conn->prepare("SELECT admin_id, admin_name, admin_email FROM admins WHERE admin_id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($admin_id, $admin_name, $admin_email);
$stmt->fetch();
$stmt->close();
?>

<!-- Display Success or Error Messages -->
<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['success_message']; ?></div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error_message']; ?></div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<!-- Account Details -->
<div class="account form-container">
    <form method="POST" action="update_admin.php"> <!-- Form to update admin details -->
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($admin_name); ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($admin_email); ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Change Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password">
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>

<?php include ('footer.php'); ?>
