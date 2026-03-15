<?php
require 'db.php';

$product_name = $_POST['product_name'];
$description = $_POST['description'];
$unit_price = $_POST['unit_price'];
$quantity = $_POST['quantity'];

// Handle image upload if present
$image_path = "";
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
  $upload_dir = "images/";
  $filename = basename($_FILES["image"]["name"]);
  $target_file = $upload_dir . time() . "_" . $filename;

  if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
    // Save image path
    $stmt = $conn->prepare("INSERT INTO images (image_path) VALUES (?)");
    $stmt->bind_param("s", $target_file);
    $stmt->execute();
    $image_id = $stmt->insert_id;
    $stmt->close();
  } else {
    echo "Image upload failed.";
    exit;
  }
} else {
  $image_id = null;
}

// Insert into products
$stmt = $conn->prepare("INSERT INTO products (product_name, description, unit_price, image_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssdi", $product_name, $description, $unit_price, $image_id);
$stmt->execute();
$product_id = $stmt->insert_id;
$stmt->close();

// Insert into inventory
$stmt = $conn->prepare("INSERT INTO inventory (product_id, quantity_available) VALUES (?, ?)");
$stmt->bind_param("ii", $product_id, $quantity);
$stmt->execute();
$stmt->close();

echo "Product added successfully!";
?>
