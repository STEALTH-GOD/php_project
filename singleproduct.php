
<?php 
include('server/connection.php');

if(isset($_GET['product_id'])){
    $product_id = $_GET['product_id']; 
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();

    $product = $stmt->get_result();

    // Check product exists
    if($product->num_rows == 0){
        header('location: index.php'); // Redirect if no product is found
        exit();
    }

} else { // If product id is nhot set, redirect to index.php
    header('location: index.php');
    exit();
}
?>

<?php include 'includes/navbar.php'; ?>

<!-- Single Product Section -->
<section class="container single-product my-5 pt-5">
    <div class="row mt-5">

        <?php while($row= $product->fetch_assoc()){ ?>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <img src="assets/images/<?php echo $row['product_image'] ?>" alt="product" class="img-fluid w-100 pb-1" id="mainImg">

                
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12">
                <h3 class="py-4"><?php echo $row ['product_name'] ?></h3>
                <h2><span>$</span><?php echo $row['product_price'] ?></h2>
                <p><?php echo $row['product_description']; ?></p>

                <form method="POST" action="cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                    <input type="hidden" name="product_image" value="<?php echo $row['product_image']; ?>">
                    <input type="hidden" name="product_name" value="<?php echo $row['product_name']; ?>">
                    <input type="hidden" name="product_price" value="<?php echo $row['product_price']; ?>">
                    <input type="number" name="product_quantity" value="1"/>
                    <button class="buy-btn" type="submit" name="add_to_cart" >Add to Cart</button>
                </form>
            
        <?php } ?>
    </div>
</section>




</script>

<?php include 'includes/footer.php'; ?>