<?php
include('server/connection.php');

// Initialize search parameters
$category = isset($_POST['category']) ? $_POST['category'] : (isset($_GET['category']) ? $_GET['category'] : null);
$minPrice = isset($_POST['minPrice']) ? (int)$_POST['minPrice'] : (isset($_GET['minPrice']) ? (int)$_GET['minPrice'] : null);
$maxPrice = isset($_POST['maxPrice']) ? (int)$_POST['maxPrice'] : (isset($_GET['maxPrice']) ? (int)$_GET['maxPrice'] : null);

// Build SQL dynamically
$sql = "SELECT * FROM products WHERE 1=1";
$types = "";
$params = [];

// Add category filter (if provided)
if ($category) {
    $sql .= " AND product_category = ?";
    $types .= "s";
    $params[] = $category;
}

// Add price filter ONLY if BOTH min and max are valid numbers
if ($minPrice !== null && $maxPrice !== null && $minPrice > 0 && $maxPrice > 0) {
    $sql .= " AND product_price BETWEEN ? AND ?";
    $types .= "ii";
    $params[] = $minPrice;
    $params[] = $maxPrice;
}

// Pagination logic
if (isset($_GET['page_no']) && $_GET['page_no'] != "") {
    // Get page number from URL
    $page_no = $_GET['page_no'];
} else {
    // Default page number
    $page_no = 1;
}

// Number of records per page
$total_records_per_page = 8;
$offset = ($page_no - 1) * $total_records_per_page;

// Get total number of records
$count_sql = "SELECT COUNT(*) FROM products WHERE 1=1";
if ($category) {
    $count_sql .= " AND product_category = ?";
}
if ($minPrice !== null && $maxPrice !== null && $minPrice > 0 && $maxPrice > 0) {
    $count_sql .= " AND product_price BETWEEN ? AND ?";
}

$stmt1 = $conn->prepare($count_sql);
if ($stmt1 === false) {
    die("SQL Error: " . $conn->error);
}

// Bind parameters for count query
if (!empty($params)) {
    $stmt1->bind_param($types, ...$params);
}

$stmt1->execute();
$stmt1->bind_result($total_records);
$stmt1->fetch();
$stmt1->close();

// Calculate total number of pages
$total_no_of_pages = ceil($total_records / $total_records_per_page);

// Fetch products for the current page
$pagination_sql = $sql . " LIMIT ?, ?";
$stmt2 = $conn->prepare($pagination_sql);
if ($stmt2 === false) {
    die("SQL Error: " . $conn->error);
}

// Create a new array for pagination parameters
$paginationParams = $params; // Copy existing parameters
$paginationParams[] = $offset; // Add offset
$paginationParams[] = $total_records_per_page; // Add limit

// Create a new types string for pagination
$paginationTypes = $types . "ii"; // Append 'ii' for LIMIT and OFFSET

if (!empty($paginationParams)) {
    $stmt2->bind_param($paginationTypes, ...$paginationParams);
}

$stmt2->execute();
$products = $stmt2->get_result();
?>

<!-- Include navbar -->
<?php include 'includes/navbar.php'; ?>

<!-- Styles -->
<style>
    .product img {
        width: 100%;
        height: auto;
        box-sizing: border-box;
        object-fit: cover;
    }

    .pagination a {
        color: black;
    }

    .pagination li.active a {
        background-color: #ff8e3c;
        color: #fff;
    }

    .pagination li:hover a {
        background-color: darkcyan;
        color: #fff;
    }

    #featured hr {
        width: 15%;
        height: 3px;
        opacity: 0.5;
        background-color: #ff0000;
    }

    .buy-btn {
        display: inline-block;
        padding: 8px 16px;
        background-color: #ff8e3c;
        color: white;
        text-decoration: none;
        border: none;
        border-radius: 4px;
    }

    .buy-btn:hover {
        background-color: darkcyan;
    }

    .no-products {
        text-align: center;
        margin-top: 20px;
        font-size: 1.5em;
        color: #ff0000;
    }

    .search-btn{
        background-color: #ff8e3c;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 5px;
    }

    .search-btn:hover{
        background-color: darkcyan;
    }

    
</style>

<!-- Sidebar -->
<section id="contain">
    <section id="search" class="my-5 py-5 ms-2">
        <div class="container mt-5 py-5">
            <h3>Filter</h3>
            <form action="shop.php" method="POST">
                <div class="row mx-auto container">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <h4>Category</h4>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="category_one" name="category" value="fry pan" <?php if ($category == "fry pan") echo "checked"; ?>>
                            <label class="form-check-label" for="category_one">Fry Pan</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="category_two" name="category" value="rice cooker" <?php if ($category == "rice cooker") echo "checked"; ?>>
                            <label class="form-check-label" for="category_two">Rice Cooker</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="category_three" name="category" value="oven" <?php if ($category == "oven") echo "checked"; ?>>
                            <label class="form-check-label" for="category_three">Oven</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="category_four" name="category" value="pressure cooker" <?php if ($category == "pressure cooker") echo "checked"; ?>>
                            <label class="form-check-label" for="category_four">Pressure Cooker</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="category_five" name="category" value="sauce pan" <?php if ($category == "sauce pan") echo "checked"; ?>>
                            <label class="form-check-label" for="category_five">Sauce Pan</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="category_six" name="category" value="heater" <?php if ($category == "heater") echo "checked"; ?>>
                            <label class="form-check-label" for="category_six">Heater</label>
                        </div>
                    </div>
                </div>

                <div class="row mx-auto container mt-5">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <h4>Price</h4>
                        <div class="price-input">
                            <label for="minPrice">Min Price:</label>
                            <input type="number" id="minPrice" name="minPrice" min="1" max="1000" placeholder="$1" value="<?php echo $minPrice; ?>">
                            <label for="maxPrice">Max Price:</label>
                            <input type="number" id="maxPrice" name="maxPrice" min="1" max="1000" placeholder="$1000" value="<?php echo $maxPrice; ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group my-3 mx-3">
                    <input type="submit" name="search" value="Search" class="search-btn" >
                </div>
            </form>
        </div>
    </section>

    <!-- Shop -->
    <section id="shop" class="my-5 py-5">
        <div class="container mt-5 py-5">
            <h3>Our Products</h3>
            <hr>
        </div>

        <div class="row mx-auto container">
            <?php if ($products->num_rows > 0): ?>
                <?php while ($row = $products->fetch_assoc()) : ?>
                    <div class="product text-center col-lg-3 col-md-4 col-sm-12" data-product-id="<?php echo $row['product_id']; ?>">
                        <img class="img-fluid" src="assets/images/<?php echo $row['product_image']; ?>" alt="<?php echo $row['product_name']; ?>">
                        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                        <h4 class="p-price">$<?php echo $row['product_price']; ?></h4>
                        <a href="singleproduct.php?product_id=<?php echo $row['product_id']; ?>" class="buy-btn">SHOP NOW</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-products">No products found matching your criteria.</div>
            <?php endif; ?>

            <!-- Pagination -->
            <nav aria-label="Page navigation example">
                <ul class="pagination mt-5">
                    <!-- Previous Button -->
                    <?php if ($page_no > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page_no=<?php echo ($page_no - 1); ?>&category=<?php echo urlencode($category); ?>&minPrice=<?php echo $minPrice; ?>&maxPrice=<?php echo $maxPrice; ?>">Previous</a>
                        </li>
                    <?php endif; ?>

                    <!-- Page Numbers -->
                    <?php for ($i = 1; $i <= $total_no_of_pages; $i++): ?>
                        <li class="page-item <?php if ($page_no == $i) echo 'active'; ?>">
                            <a class="page-link" href="?page_no=<?php echo $i; ?>&category=<?php echo urlencode($category); ?>&minPrice=<?php echo $minPrice; ?>&maxPrice=<?php echo $maxPrice; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <!-- Next Button -->
                    <?php if ($page_no < $total_no_of_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page_no=<?php echo ($page_no + 1); ?>&category=<?php echo urlencode($category); ?>&minPrice=<?php echo $minPrice; ?>&maxPrice=<?php echo $maxPrice; ?>">Next</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </section>
</section>

<!-- Include footer -->
<?php include 'includes/footer.php'; ?>