<?php
session_start();

if (isset($_POST['add_to_cart'])) {
    $product_id = htmlspecialchars($_POST['product_id']);
    $product_image = htmlspecialchars($_POST['product_image']);
    $product_name = htmlspecialchars($_POST['product_name']);
    $product_price = floatval($_POST['product_price']);
    $product_quantity = intval($_POST['product_quantity']);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['product_quantity'] += $product_quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'product_id' => $product_id,
            'product_image' => $product_image,
            'product_name' => $product_name,
            'product_price' => $product_price,
            'product_quantity' => $product_quantity
        ];
    }
    calculateTotalCart();
    
} elseif (isset($_POST['remove_product'])) {
    $product_id = htmlspecialchars($_POST['product_id']);
    unset($_SESSION['cart'][$product_id]);
    calculateTotalCart();
} elseif (isset($_POST['edit_quantity'])) {
    $product_id = htmlspecialchars($_POST['product_id']);
    $product_quantity = intval($_POST['product_quantity']);
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['product_quantity'] = $product_quantity;
    }
    calculateTotalCart();
}


function calculateTotalCart() {
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $value) {
            $total += $value['product_quantity'] * $value['product_price'];
        }
    }
    $_SESSION['total'] = $total;
}
?>

<?php include 'includes/navbar.php'; ?>
<section class="cart container my-5 py-5">
    <div class="container mt-5">
        <h2>Your Cart</h2>
        <hr class="mx-auto">
    </div>
    <?php if (!empty($_SESSION['cart'])): ?>
    <table class="mt-5 pt-5">
        <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>
        <?php foreach ($_SESSION['cart'] as $value): ?>
        <tr>
            <td>
                <div class="product-info">
                    <img src="assets/images/<?php echo $value['product_image']; ?>" alt="product" class="product-image">
                    <div class="product-details">
                        <p><?php echo $value['product_name']; ?></p>
                        <small><span>$</span><?php echo $value['product_price']; ?></small>
                        <br>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>"/>
                            <input type="submit" name="remove_product" class="remove-btn" value="Remove"/>
                        </form>
                    </div>
                </div>
            </td>
            <td>
                <form method="POST" action="cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>"/>
                    <input type="number" name="product_quantity" value="<?php echo $value['product_quantity']; ?>" min="1" required>
                    <input type="submit" name="edit_quantity" class="edit-btn" value="Edit"/>
                </form>
            </td>
            <td>
                <span>$</span>
                <span class="product-price"><?php echo $value['product_quantity'] * $value['product_price']; ?></span>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <div class="cart-total">
        <table>
            <tr>
                <td>Total</td>
                <td>$ <?php echo $_SESSION['total']; ?></td>
            </tr>
        </table>
    </div>
    <div class="checkout-container">
        
        <form method="POST" action="checkout.php">
            <input type="submit" name="checkout" class="checkout-btn" value="Checkout"/>
        </form>
    </div>
    <?php else: ?>
        <p style= "font-weight:600; text-align:center; color: maroon; font-size: 2rem" >Your cart is empty</p>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
