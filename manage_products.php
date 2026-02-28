<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Products</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand" href="dashboard.php">SmartShop Admin</a>
<div class="ms-auto">
<a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>
</div>
</nav>

<div class="main-content container mt-5">

<h3 class="mb-4">Manage Products</h3>

<a href="add_product.php" class="btn btn-custom mb-3">+ Add Product</a>

<div class="table-container">

<table class="table table-bordered table-hover align-middle text-center">

<thead>
<tr>
<th>ID</th>
<th>Product Name</th>
<th>Price (₹)</th>
<th>Stock</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php if($result->num_rows > 0){ ?>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td>₹ <?= $row['price'] ?></td>
<td><?= $row['stock'] ?></td>
<td>
<a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete_product.php?id=<?= $row['id'] ?>" 
   onclick="return confirm('Are you sure you want to delete this product?')" 
   class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
<td colspan="5">No Products Found</td>
</tr>
<?php } ?>

</tbody>

</table>

</div>

</div>

<footer>© 2026</footer>

</body>
</html>