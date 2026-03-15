<?php
require 'db.php';

$query = isset($_GET['q']) ? $_GET['q'] : '';

$sql = "SELECT p.product_id, p.product_name, p.description, p.unit_price, i.image_path 
        FROM products p
        JOIN images i ON p.image_id = i.image_id
        WHERE p.product_name LIKE ?"; 

$stmt = mysqli_prepare($conn, $sql);
$searchTerm = "%$query%";
mysqli_stmt_bind_param($stmt, "s", $searchTerm);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='card'>";
        echo "<img src='" . $row['image_path'] . "' alt='" . $row['product_name'] . "' />";
        echo "<h3>" . $row['product_name'] . "</h3>";
        echo "<div class='description'>" . htmlspecialchars_decode($row['description']) . "</div>";
        echo "<p>Price: ₹" . $row['unit_price'] . "</p>";
        echo "<button class='add-to-cart' data-product-id='" . $row['product_id'] . "'>Add to Cart</button>";
        echo "</div>";
    }
}
else {
    echo "<p>No products found.</p>";
}

mysqli_close($conn);
?>
