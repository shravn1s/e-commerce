<?php
require 'db.php';  
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-com Site</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="header">
    <h1 class="left">Products</h1>
    <input type="text" id="searchInput" class="search-bar" placeholder="Search by Product Name">
  </div>
  
  <div id="productGrid" class="grid"></div>
  <p><a href="inventory.php">Manage Inventory</a></p>

  <script>
    window.onload = function () {
      loadProducts("");
    };
    
    document.getElementById("searchInput").addEventListener("keyup", function () {
      loadProducts(this.value);
    });

    function loadProducts(query) {
      const xhr = new XMLHttpRequest();
      xhr.open("GET", "search.php?q=" + encodeURIComponent(query), true);
      xhr.onload = function () {
        document.getElementById("productGrid").innerHTML = this.responseText;
      };
      xhr.send();
    }
  </script>
</body>
</html>

