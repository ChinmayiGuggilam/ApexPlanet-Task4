<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Fetch statistics
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")
                   ->fetch_assoc()['total'];

$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")
                      ->fetch_assoc()['total'];

$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders")
                    ->fetch_assoc()['total'];

$totalRevenue = $conn->query("
SELECT IFNULL(SUM(total_amount),0) as total 
FROM orders
")->fetch_assoc()['total'];

$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard - SmartShop</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand" href="index.php">SmartShop</a>

<div class="ms-auto">
<a href="products.php" class="btn btn-light btn-sm me-2">
<i class="bi bi-shop"></i> Shop
</a>

<a href="view_orders.php" class="btn btn-warning btn-sm me-2">
<i class="bi bi-receipt"></i> My Orders
</a>

<a href="logout.php" class="btn btn-danger btn-sm">
Logout
</a>
</div>
</div>
</nav>

<div class="main-content container mt-5">

<h2 class="text-center mb-4">Dashboard Overview</h2>

<!-- STATISTICS -->
<div class="row g-4">

<div class="col-md-3">
<div class="card p-4 text-center">
<i class="bi bi-people-fill fs-2 text-primary"></i>
<h5 class="mt-2">Total Users</h5>
<h3><?= $totalUsers ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-center">
<i class="bi bi-box-seam fs-2 text-success"></i>
<h5 class="mt-2">Total Products</h5>
<h3><?= $totalProducts ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-center">
<i class="bi bi-cart-fill fs-2 text-warning"></i>
<h5 class="mt-2">Total Orders</h5>
<h3><?= $totalOrders ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-center">
<i class="bi bi-currency-rupee fs-2 text-danger"></i>
<h5 class="mt-2">Total Revenue</h5>
<h3>₹ <?= number_format($totalRevenue,2) ?></h3>
</div>
</div>

</div>

<hr class="my-4">

<!-- ADMIN CONTROLS -->
<?php if($role == 'admin'){ ?>

<h4 class="mb-3">Admin Controls</h4>

<div class="d-flex flex-wrap gap-2">

<a href="manage_products.php" class="btn btn-custom">
<i class="bi bi-box"></i> Manage Products
</a>

<a href="add_product.php" class="btn btn-success">
<i class="bi bi-plus-circle"></i> Add Product
</a>

<a href="manage_orders.php" class="btn btn-warning">
<i class="bi bi-cart"></i> Manage Orders
</a>

<a href="manage_users.php" class="btn btn-info">
<i class="bi bi-people"></i> Manage Users
</a>

</div>

<hr class="my-4">

<?php } ?>

<!-- USER FEATURES -->
<h4 class="mb-3">User Features</h4>

<div class="d-flex flex-wrap gap-2">

<a href="products.php" class="btn btn-primary">
<i class="bi bi-shop"></i> Shop Products
</a>

<a href="view_orders.php" class="btn btn-secondary">
<i class="bi bi-clock-history"></i> Order History
</a>

</div>

</div>



<footer>© 2026 </footer>

</body>
</html>