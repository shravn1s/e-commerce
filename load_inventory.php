<?php
require 'db.php';

$sql = "SELECT p.product_id, p.product_name, p.description, p.unit_price, i.image_path, inv.quantity_available
        FROM products p
        LEFT JOIN images i ON p.image_id = i.image_id
        LEFT JOIN inventory inv ON p.product_id = inv.product_id";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<table border='1' cellpadding='10'>
        <tr><th>ID</th><th>Image</th><th>Name</th><th>Price</th><th>Quantity</th><th>Description</th></tr>";
  while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['product_id'] . "</td>";
    echo "<td>";
    if ($row['image_path']) {
      echo "<img src='" . $row['image_path'] . "' width='60'>";
    }
    echo "</td>";
    echo "<td>" . $row['product_name'] . "</td>";
    echo "<td>₹" . $row['unit_price'] . "</td>";
    echo "<td>" . $row['quantity_available'] . "</td>";
    echo htmlspecialchars_decode($row['description']);
    echo "</tr>";
  }
  echo "</table>";
} else {
  echo "No products found.";
}
?>
