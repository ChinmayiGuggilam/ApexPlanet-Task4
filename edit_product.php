<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, stock=? WHERE id=?");
    $stmt->bind_param("sdii",$name,$price,$stock,$id);
    $stmt->execute();

    header("Location: manage_products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar fixed-top">
<div class="container">
<a class="navbar-brand" href="manage_products.php">SmartShop Admin</a>
<a href="logout.php" class="btn btn-light btn-sm">Logout</a>
</div>
</nav>

<div class="main-content">

<div class="product-form-container">
<div class="product-form-card">

<h3 class="text-center">Edit Product</h3>

<form method="POST">

<div class="mb-3">
<label class="form-label">Product Name</label>
<input type="text" name="name" class="form-control"
value="<?= htmlspecialchars($product['name']) ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Price (₹)</label>
<input type="number" step="0.01" name="price" class="form-control"
value="<?= $product['price'] ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Stock Quantity</label>
<input type="number" name="stock" class="form-control"
value="<?= $product['stock'] ?>" required>
</div>

<button type="submit" name="update" class="btn btn-save w-100">
Update Product
</button>

</form>

<div class="text-center mt-3">
<a href="manage_products.php">← Back to Products</a>
</div>

</div>
</div>

</div>

<footer>© 2026  </footer>

</body>
</html>