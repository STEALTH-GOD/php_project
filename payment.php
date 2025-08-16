<?php
session_start();

if (isset($_POST['order_pay_btn'])) {
    $order_status = $_POST['order_status']; // Use $_POST instead of $_GET
    $order_total_price = $_POST['order_total_price'];
}
?>

<?php include 'includes/navbar.php'; ?>

<!-- Payment -->
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Payment</h2>
        <hr class="mx-auto"> 
    </div>
    <div class="mx-auto container text-center">

        <?php
        if (isset($_POST['order_status']) && $_POST['order_status'] == "not paid") {
            $amount = strval($_POST['order_total_price']);
            $order_id = $_POST['order_id'];
            echo "<p>Total Amount: $" . $_POST['order_total_price'] . "</p>";
        } elseif (isset($_SESSION['total']) && $_SESSION['total'] != 0) {
            $amount = strval($_SESSION['total']);
            $order_id = $_SESSION['order_id'];
            echo "<p>Total Amount: $" . $_SESSION['total'] . "</p>";
        } else {
            echo "<p>No order placed.</p>";
        }
        ?>

        <div class="d-flex justify-content-center">
            <div id="paypal-button-container"></div>
        </div>
    </div>
</section>

<!-- Initialize the JS-SDK -->
<script
    src="https://www.paypal.com/sdk/js?client-id=AZw_fUkXHFVA3pchRg16SZfxPbn8kgZpcYgL-7ptTBUe2ZpZJnOavhD1EVVVwGuc3o69zAIaSGaYVfu3&buyer-country=US&currency=USD&components=buttons&enable-funding=venmo,paylater,card"
    data-sdk-integration-source="developer-studio"
></script>

<script>
    paypal.Buttons({
        createOrder: function(data, actions)  {
            const amount = <?php echo json_encode($amount); ?>;
            console.log("Amount being passed to PayPal:", amount); // Debugging

            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: amount
                    }
                }]
            });
        },
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(orderData) {
                console.log('Capture result', orderData, JSON.stringify(orderData, null, 2));
                const transaction = orderData.purchase_units[0].payments.captures[0];
                alert('Transaction ' + transaction.status + ': ' + transaction.id);
                window.location.href = "server/sucessful_payment.php?transaction_id=" + transaction.id + "&order_id=" + <?php echo json_encode($order_id); ?>;
            });
        }
    }).render('#paypal-button-container');
</script>

<?php include 'includes/footer.php'; ?>