<?php include 'header.php'; ?>

<?php 


    // Pagination variables
    $limit = 10; // Number of orders per page
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Current page number
    $offset = ($page - 1) * $limit; // Offset for the SQL query

    // Fetch total number of orders for pagination
    $stmt_total = $conn->prepare("SELECT COUNT(*) as total FROM orders");
    $stmt_total->execute();
    $total_orders = $stmt_total->get_result()->fetch_assoc()['total'];
    $total_pages = ceil($total_orders / $limit); // Total number of pages

    // Fetch orders for the current page
    $stmt = $conn->prepare("SELECT * FROM orders LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $orders = $stmt->get_result();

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
<h1 class="text-center">Orders</h1>
<hr class="mx-auto" style="color: black; width: 10%;">


<!-- Tables -->
<div class="tables">
    <div class="recent-orders">
        <h2>Recent orders</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Price</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order){?>
                <tr>
                    <td><?php echo $order['order_id']; ?> </td>
                    <td>$ <?php echo $order['order_cost']; ?></td>
                    <td><?php echo $order['order_date']; ?></td>
                    <td><?php echo $order['order_status']; ?></td>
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

<?php include ('footer.php'); ?>
