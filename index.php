<?php include 'includes/navbar.php'; ?>

<!-- home -->
<section id="home">
  <div class="container">
    <div class="htext">
      <h3>KITCHEN ESSENTIALS</h3>
      <h1><span>Best Prices</span> This Season</h1>
      <h5>Get the best deals on our products</h5>
      <a href="shop.php"><button>Shop Now</button></a> 
    </div>
  </div>
</section>

<!-- brands  -->
<section id="brands">
  <div class="container">
    <div class="row" >
      <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/images/brand1.png" alt="brand1">
      <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/images/brand2.webp" alt="brand2">
      <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/images/brand3.webp" alt="brand3">
      <img class="img-fluid col-lg-3 col-md-6 col-sm-12" src="assets/images/brand4.png" alt="brand4">
    </div>
  </div>
</section>


<section id="featured" class="my-5 pb-5">
  <div class="container text-center mt-5 py-5">
    <h3>Featured Products</h3>
    <hr>
    <p>Check out our featured products</p>
  </div>

  <div class="row mx-auto container-fluid" >

    <?php include('server/get_products_featured.php'); ?>

    <?php while($row=$featured_products->fetch_assoc()){ ?>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid" src="assets/images/<?php echo $row['product_image']; ?>" alt="featured">
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5> 
        <h4 class="p-price">$ <?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "singleproduct.php?product_id=". $row['product_id']; ?>"> <button class="buy-btn">SHOP NOW</button></a>
      </div>
    <?php } ?>
  </div>
</section>

<section id="banner" class="my-5 py-5">
  <div class="container">
    <h1>MID SEASON OFFER</h1>
    <h4>Get 50% off on selected items</h4>
    <a href="shop.php"><button>Shop Now</button></a> 
  </div>
</section>

<!-- another featured -->
<section id="featured" class="my-5 pb-5">
  <div class="container text-center mt-5 py-5">
    <h3>Featured Products</h3>
    <hr>
    <p>Check out our featured products</p>
  </div>

  <div class="row mx-auto container-fluid" >

    <?php include('server/get_rice_cooker.php'); ?>
    <?php while($row=$featured_rice_cooker->fetch_assoc()){ ?>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid" src="assets/images/<?php echo $row['product_image']; ?>" alt="featured">
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price"><?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "singleproduct.php?product_id=". $row['product_id']; ?>"><button class="buy-btn">SHOP NOW</button></a>
      </div>
    <?php } ?>
  </div>
</section>

<!--footer  -->
<?php include 'includes/footer.php'; ?>