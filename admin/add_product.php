<?php
include('header.php');
include('../server/connection.php'); // Include your database connection file

// Initialize variables for messages
$success_message = "";
$error_message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'];
    $product_description = $_POST['product_description'];
    $product_price = $_POST['product_price'];
    $product_image = $_FILES['product_image']['name']; // Get the file name
    $product_category = $_POST['product_category'];
    $product_color= $_POST['product_color'];
    $target_dir = "../assets/images/"; // Directory to store uploaded images
    $target_file = $target_dir . basename($_FILES['product_image']['name']); // Full path to the file

    // Validate and move the uploaded file
    if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
        // Insert product into the database
        $stmt = $conn->prepare("INSERT INTO products (product_name, product_description, product_price, product_image, product_category, product_color) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsss", $product_name, $product_description, $product_price, $product_image, $product_category, $product_color);

        if ($stmt->execute()) {
            $success_message = "Product added successfully!";
        } else {
            $error_message = "Failed to add product. Please try again.";
        }
    } else {
        $error_message = "Failed to upload image. Please try again.";
    }
}
?>

<!-- Main content -->
<h1 class="text-center">Add Products</h1>
<hr class="mx-auto" style="color: black; width: 15%;">

<!-- Display Success or Error Messages -->
<?php if (!empty($success_message)): ?>
    <div class="alert alert-success text-center"><?php echo $success_message; ?></div>
<?php endif; ?>

<?php if (!empty($error_message)): ?>
    <div class="alert alert-danger text-center"><?php echo $error_message; ?></div>
<?php endif; ?>

<!-- Add Product Form -->
<div class="form-container">
    <form method="POST" action="add_product.php" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="productName" class="form-label">Product Name</label>
            <input type="text" class="form-control" id="productName" name="product_name" required>
        </div>
        <div class="mb-3">
            <label for="productDescription" class="form-label">Description</label>
            <textarea class="form-control" id="productDescription" name="product_description" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="productPrice" class="form-label">Price</label>
            <input type="number" class="form-control" id="productPrice" name="product_price" step="0.01" required>
        </div>
        <div class="mb-3">
            <label for="productCategory" class="form-label">Category</label>
            <input type="text" class="form-control" id="productCategorye" name="product_category" required>
        </div>
        <div class="mb-3">
            <label for="productColor" class="form-label">Color</label>
            <input type="text" class="form-control" id="productColor" name="product_color" required>
        </div>
        <div class="mb-3">
            <label for="productImage" class="form-label">Image Upload</label>
            <input type="file" class="form-control" id="productImage" name="product_image" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>
</div>

<?php include ('footer.php'); ?>
