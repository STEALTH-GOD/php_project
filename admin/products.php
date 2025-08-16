<?php include 'header.php'; ?>

<?php 
 
    // Pagination variables
    $limit = 10; // Number of products per page
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Current page number
    $offset = ($page - 1) * $limit; // Offset for the SQL query

    // Fetch total number of products for pagination
    $stmt_total = $conn->prepare("SELECT COUNT(*) as total FROM products");
    $stmt_total->execute();
    $total_products = $stmt_total->get_result()->fetch_assoc()['total'];
    $total_pages = ceil($total_products / $limit); // Total number of pages

    // Fetch products for the current page
    $stmt = $conn->prepare("SELECT * FROM products LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $products = $stmt->get_result();

    // Display success or error messages
    if (isset($_SESSION['success_message'])) {
        echo "<div class='alert alert-success'>" . $_SESSION['success_message'] . "</div>";
        unset($_SESSION['success_message']);
}
    if (isset($_SESSION['error_message'])) {
        echo "<div class='alert alert-danger'>" . $_SESSION['error_message'] . "</div>";
        unset($_SESSION['error_message']);
}
?>

<!-- Main content -->
<h1 class="text-center">Products</h1>
<hr class="mx-auto" style="color: black; width: 10%;">


<!-- Tables -->
<div class="tables">
    <div class="recent-products">
        <h2>Recent products</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Color</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $product){?>
                <tr>
                    <td><?php echo $product['product_id']; ?> </td>
                    <td><img src="<?php echo "../assets/images/". $product['product_image']; ?>" style="width: 70px; height: 70px";/> </td>
                    <td><?php echo $product['product_name']; ?> </td>
                    <td>$ <?php echo $product['product_price']; ?></td>
                    <td><p style="text-transform: capitalize;"><?php echo $product['product_category'];?> </p> </td>
                    <td><p style="text-transform: capitalize;"><?php echo $product['product_color'];?> </p> </td>
                    <td><a href="edit_product.php?product_id=<?php echo $product['product_id']; ?>" class="btn edit btn-warning">Edit</a></td>
                    <td>    <a href="javascript:void(0);" onclick="confirmDelete(<?php echo $product['product_id']; ?>)" class="btn delete btn-danger">Delete</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>



        <!-- Pagination Controls -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="btn btn-primary">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="btn <?php echo ($page == $i) ? 'btn-primary active' : 'btn-secondary'; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="btn btn-primary">Next</a>
            <?php endif; ?>
        </div>
    </div>
</div>



<script>
function confirmDelete(product_id) {
    if (confirm("Are you sure you want to delete this product?")) {
        window.location.href = "delete_product.php?product_id=" + product_id;
    }
}
</script>
<?php include ('footer.php'); ?>
