<?php
include('../server/connection.php');

$query = "SELECT product_name FROM products";
$result = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <h1>Product List</h1>

    <ul>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<li>" . htmlspecialchars($row['product_name']) . "</li>";
            }
        } else {
            echo "<p>No products found.</p>";
        }
        ?>
    </ul>

</body>
</html>
