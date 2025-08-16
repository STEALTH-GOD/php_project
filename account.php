<?php
session_start();
include('server/connection.php');

// Redirect to login page if the user is not logged in
if (!isset($_SESSION['logged_in'])) {
    header('location: login.php');
    exit;
}

// logout
if (isset($_GET['logout'])) {
    if (isset($_SESSION['logged_in'])) {
        unset($_SESSION['logged_in']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_email']);
        header('location: login.php');
        exit;
    }
}

//  password change
if (isset($_POST['change_password'])) {
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $user_email = $_SESSION['user_email'];

    // Check if passwords match
    if ($password !== $confirmPassword) {
        header('location: account.php?error=Passwords do not match');
        exit();
    }

    // Check if password is at least 8 characters long
    if (strlen($password) < 8) {
        header('location: account.php?error=Password must be at least 8 characters long');
        exit();
    }

    // Hash the new password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Update the password in the database
    $stmt = $conn->prepare("UPDATE users SET user_password = ? WHERE user_email = ?");
    if ($stmt) {
        $stmt->bind_param('ss', $hashed_password, $user_email);
        if ($stmt->execute()) {
            header('location: account.php?message=Password changed successfully');
            exit();
        } else {
            header('location: account.php?error=Failed to change password');
            exit();
        }
    } else {
        header('location: account.php?error=Database error. Please try again later.');
        exit();
    }
}

// Get orders with product and order quantity details using JOIN
$stmt = $conn->prepare("
    SELECT orders.order_id, 
      orders.order_cost, 
      orders.order_status, 
      orders.order_date, 
      order_items.product_name, 
      order_items.product_quantity, 
      products.product_price
    FROM orders
    INNER JOIN order_items ON orders.order_id = order_items.order_id
    INNER JOIN products ON order_items.product_id = products.product_id
    WHERE orders.user_id = ?
");

if ($stmt === false) {
    die('MySQL prepare error: ' . $conn->error); 
}

$stmt->bind_param("i", $_SESSION['user_id']);
if (!$stmt->execute()) {
    die('Execute error: ' . $stmt->error);
}

$orders = $stmt->get_result();

?>

<?php include 'includes/navbar.php'; ?>

<!-- account -->
<section class="my-5 py-2">
    <div class="row container mx-auto">
        <div class="text-center col-lg-6 col-md-6 col-sm-12 mt-4 pt-5">
            <h3 class="font-weight-bold">Account</h3>
            <hr class="mx-auto">
            <div class="account-info">
                <p>Name: <span><?php if (isset($_SESSION['user_name'])) { echo $_SESSION['user_name']; } ?></span></p>
                <p>Email: <span><?php if (isset($_SESSION['user_email'])) { echo $_SESSION['user_email']; } ?></span></p>
                <p><a href="" id="orders-btn">Your orders</a> </p>
                <p><a href="account.php?logout=1" id="logout-btn">Logout</a> </p>
            </div>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-12 pt-5">
            <form id="account-form" method="POST" action="account.php">
                <p class="text-center" style="color:red"><?php if (isset($_GET['error'])) { echo $_GET['error']; } ?></p>
                <p class="text-center" style="color:green"><?php if (isset($_GET['message'])) { echo $_GET['message']; } ?></p>
                <h3>Change Password</h3>
                <hr class="mx-auto">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-control" id="account-password" name="password" placeholder="Enter your password" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" class="form-control" id="account-password-confirm" name="confirmPassword" placeholder="Enter your password" required>
                </div>

                <div class="form-group">
                    <input type="submit" class="btn" name="change_password" id="change-pass-btn" value="Change Password">
                </div>
            </form>
        </div>
    </div>
</section>

<!-- orders -->
<section class="orders container my-5 py-5">
  <div class="container mt-5">
      <h2>Your Orders</h2>
      <hr class="mx-auto">
  </div>

  <table class="mt-5 pt-5">
    <tr>
      <th>Order Id</th>
      <th>Product Name</th>
      <th>Quantity</th>
      <th>Cost</th>
      <th>Status</th>
      <th>Date</th>
      <th>Details</th>
    </tr>
    
    <?php while ($row = $orders->fetch_assoc()) { ?>
      <tr>
        <td><?php echo $row['order_id']; ?></td>
        <td><?php echo $row['product_name']; ?></td>
        <td><?php echo $row['product_quantity']; ?></td>
        <td><?php echo $row['order_cost']; ?></td>
        <td><?php echo $row['order_status']; ?></td>
        <td><?php echo $row['order_date']; ?></td>
        <td>
          <form method="POST" action="order_details.php">
            <input type="hidden" name="order_status" value="<?php echo $row['order_status']; ?>" />
            <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>" />
            <input class="btn order-details-btn" type="submit" name="order_details_btn" value="Details" />
          </form>
        </td>
      </tr>
    <?php } ?>
  </table>
</section>

<?php include 'includes/footer.php'; ?>
