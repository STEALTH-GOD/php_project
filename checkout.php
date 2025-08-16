<?php
session_start();

if (empty($_SESSION['cart'])) {
    header('location: index.php'); // Redirect to homepage if the cart is empty
    exit;
}

$isLoggedIn = isset($_SESSION['logged_in']);
?>

<?php include 'includes/navbar.php'; ?>

<!-- checkout -->
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Checkout</h2>
        <hr class="mx-auto">
    </div>

    <div class="mx-auto container">
        <?php if (!$isLoggedIn): ?>
            <!-- Show login prompt if user is not logged in -->
            <p class="text-center text-danger">
                Please log in to proceed with the checkout.
            </p>
            <div class="text-center">
                <a href="login.php" class="btn btn-primary">Login</a>
            </div>
        <?php else: ?>
            <form id="checkout-form" action="server/place_order.php" method="POST">
                <p class="text-center" style="color:red;">
                    <?php if (isset($_GET['message'])) { echo $_GET['message']; } ?>
                </p>
                                    
                <div class="form-group checkout-small-element">
                    <label>Name</label>
                    <input type="name" class="form-control" id="checkout-name" name="name" placeholder="Name" required>
                </div>

                <div class="form-group checkout-small-element">
                    <label>Email</label>
                    <input type="email" class="form-control" id="checkout-email" name="email" placeholder="Email" required>
                </div>

                <div class="form-group checkout-small-element">
                    <label>Phone</label>
                    <input type="tel" class="form-control" id="checkout-phone" name="phone" placeholder="Phone" required>
                </div>

                <div class="form-group checkout-small-element">
                    <label>City</label>
                    <input type="text" class="form-control" id="checkout-city" name="city" placeholder="City" required>
                </div>

                <div class="form-group checkout-big-element">
                    <label>Address</label>
                    <input type="text" class="form-control" id="checkout-address" name="address" placeholder="Address" required>
                </div>

                <div class="form-group checkout-btn-container">
                    <p>Total: $<?php echo $_SESSION['total']; ?></p>
                    <input type="submit" class="btn" id="checkout-btn" name="place_order" value="Place Order">
                </div>
            </form>
        <?php endif; ?>
    </div>
</section>

<!--footer-->
<?php include 'includes/footer.php'; ?>
