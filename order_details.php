<?php
include('server/connection.php');

if (isset($_POST['order_details_btn']) && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];

    // Fetch order items
    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $order_details = $stmt->get_result();

    $order_total_price=calculateTotalOrderDetail($order_details);

} else {
    header('location: account.php');
    exit();
}

function calculateTotalOrderDetail($order_details){
    $total = 0;

    foreach ($order_details as $row) {
        $product_price= $row['product_price'];
        $product_quantity= $row['product_quantity'];
        $total += $product_quantity*$product_price;
    }
        return $total;
}
?>

<?php include 'includes/navbar.php'; ?>

<!-- Order Details -->
<section class="orders container my-5 py-5">
    <div class="container mt-5">
        <h2>Order Details</h2>
        <hr class="mx-auto">
    </div>

    <!-- Order Items Table -->
    <?php if ($order_details->num_rows > 0) { ?>
        <table class="mt-3 pt-5">
            <tr>
                <th>Product</th>
                <th>Cost</th>
                <th>Quantity</th>
            </tr>
            <?php foreach ($order_details as $row) { ?>
                <tr>
                    <td>
                        <div class="product-info">
                            <img src="assets/images/<?php echo $row['product_image']; ?>" />
                            <div class="product-name pt-4">
                                <p><?php echo $row['product_name']; ?></p>
                            </div>
                        </div>
                    </td>
                    <td>$ <?php echo $row['product_price']; ?></td>
                    <td><?php echo $row['product_quantity']; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p>No order details found.</p>
    <?php } ?>

    <!-- Pay Now Button -->
    <?php if ($order_status == "not paid") { ?>
        <form style="float: right;" action="payment.php" method="POST">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>" />
            <input type="hidden" name="order_total_price" value="<?php echo $order_total_price; ?>" />
            <input type="hidden" name="order_status" value="<?php echo $order_status; ?>" />
            <input type="submit" name="order_pay_btn" class="btn btn-primary" value="Pay Now"/>
        </form>
    <?php } ?>

    <!-- Back Button -->
    <div class="text-center mt-4">
        <a href="account.php" class="btn btn-secondary">Back to Account</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>