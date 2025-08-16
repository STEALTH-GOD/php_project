<?php
include('../server/connection.php');
include('header.php');



// Fetch product details based on product_id
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
} else {
    header('location: products.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_category = $_POST['product_category'];
    $product_color = $_POST['product_color'];
    $product_image = $_FILES['product_image']['name'];

    // If a new image is uploaded, update the image
    if ($product_image != "") {
        $target_dir = "../assets/images/";
        $target_file = $target_dir . basename($_FILES['product_image']['name']);
        move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file);
    } else {
        // Keep the existing image if no new image is uploaded
        $product_image = $product['product_image'];
    }

    // Update product in the database
    $stmt = $conn->prepare("UPDATE products SET product_name = ?, product_price = ?, product_category = ?, product_color = ?, product_image = ? WHERE product_id = ?");
    $stmt->bind_param("sdsssi", $product_name, $product_price, $product_category, $product_color, $product_image, $product_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Product updated successfully!";
        header('location: products.php');
    } else {
        $_SESSION['error_message'] = "Failed to update product.";
        header('location: products.php');
    }
}
?>

<!-- Main content -->
<h1 class="text-center">Edit Products</h1>
<hr class="mx-auto" style="color: black; width: 15%;">

<div class="container mt-5">
    <h2>Edit Product</h2>
    <form action="edit_product.php?product_id=<?php echo $product_id; ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="product_name" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="product_name" name="product_name" value="<?php echo $product['product_name']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="product_price" class="form-label">Product Price</label>
            <input type="number" step="0.01" class="form-control" id="product_price" name="product_price" value="<?php echo $product['product_price']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="product_category" class="form-label">Product Category</label>
            <input type="text" class="form-control" id="product_category" name="product_category" value="<?php echo $product['product_category']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="product_color" class="form-label">Product Color</label>
            <input type="text" class="form-control" id="product_color" name="product_color" value="<?php echo $product['product_color']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="product_image" class="form-label">Product Image</label>
            <input type="file" class="form-control" id="product_image" name="product_image">
            <small>Current Image: <?php echo $product['product_image']; ?></small>
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>    
</body>
</html>