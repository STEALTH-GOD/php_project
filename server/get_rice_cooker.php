<?php
include('connection.php');



$stmt = $conn->prepare("SELECT * FROM products WHERE product_category = ? LIMIT 4");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$category = 'rice cooker';
$stmt->bind_param('s', $category);
$stmt->execute();
$featured_rice_cooker = $stmt->get_result();
?>
