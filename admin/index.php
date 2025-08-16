<?php include 'header.php'; ?>

<?php 

    // Fetch total number of orders
    $stmt_orders = $conn->prepare("SELECT COUNT(*) as total_orders FROM orders");
    $stmt_orders->execute();
    $total_orders = $stmt_orders->get_result()->fetch_assoc()['total_orders'];

    // Fetch total revenue
    $stmt_revenue = $conn->prepare("SELECT SUM(order_cost) as total_revenue FROM orders");
    $stmt_revenue->execute();
    $total_revenue = $stmt_revenue->get_result()->fetch_assoc()['total_revenue'];

    // Fetch total number of products
    $stmt_products = $conn->prepare("SELECT COUNT(*) as total_products FROM products");
    $stmt_products->execute();
    $total_products = $stmt_products->get_result()->fetch_assoc()['total_products'];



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
?>

<!-- Main content -->

<h1 class="text-center">Dashboard</h1>
<hr class="mx-auto" style="color: black; width: 15%;">


<!-- Cards -->
<div class="cards">
    <div class="card">
        <h3>Total Orders</h3>
        <p><?php echo $total_orders; ?></p>
    </div>
    <div class="card">
        <h3>Total Revenue</h3>
        <p>$<?php echo number_format($total_revenue, 2); ?></p>
    </div>
    <div class="card">
        <h3>Total Products</h3>
        <p><?php echo $total_products; ?></p>
    </div>
</div>

<!-- Tables -->
<div class="tables">
    <div class="recent-orders">
        <h2>Recent Orders</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer ID</th>
                    <th>Total</th>
                    <th>Address</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order){?>
                <tr>
                    <td><?php echo $order['order_id']; ?> </td>
                    <td><?php echo $order['user_id']; ?></td>
                    <td>$ <?php echo $order['order_cost']; ?></td>
                    <td><?php echo $order['user_address']; ?></td>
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