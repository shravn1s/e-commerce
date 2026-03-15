<?php require 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Inventory Management</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Inventory Management</h1>

  <!-- Add Product Form -->
  <h2>Add New Product</h2>
  <form id="addProductForm" enctype="multipart/form-data">
    <input type="text" name="product_name" placeholder="Product Name" required><br>
    <textarea name="description" placeholder="Description" required></textarea><br>
    <input type="number" step="0.01" name="unit_price" placeholder="Unit Price" required><br>
    <input type="number" name="quantity" placeholder="Quantity Available" required><br>
    <input type="file" name="image"><br>
    <button type="submit">Add Product</button>
  </form>

  <h2>Current Inventory</h2>
  <div id="inventoryTable"></div>

  <p><a href="index.php">Back to Home</a></p>

  <script>
    function loadInventory() {
      const xhr = new XMLHttpRequest();
      xhr.open("GET", "load_inventory.php", true);
      xhr.onload = function () {
        document.getElementById("inventoryTable").innerHTML = this.responseText;
      };
      xhr.send();
    }

    document.getElementById("addProductForm").addEventListener("submit", function (e) {
      e.preventDefault();
      const formData = new FormData(this);

      const xhr = new XMLHttpRequest();
      xhr.open("POST", "add_product.php", true);
      xhr.onload = function () {
        alert(this.responseText);
        loadInventory();
        document.getElementById("addProductForm").reset();
      };
      xhr.send(formData);
    });

    // Load initial table
    window.onload = loadInventory;
  </script>
</body>
</html>
