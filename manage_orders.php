<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$result = $conn->query("
SELECT orders.id, orders.total_amount, orders.order_date, users.name 
FROM orders 
JOIN users ON orders.user_id = users.id
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Orders</title>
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

<h3 class="mb-4">Manage Orders</h3>

<div class="table-container">

<table class="table table-bordered table-hover align-middle text-center">

<thead>
<tr>
<th>Order ID</th>
<th>Customer Name</th>
<th>Total Amount (₹)</th>
<th>Order Date</th>
</tr>
</thead>

<tbody>

<?php if($result->num_rows > 0){ ?>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td>₹ <?= $row['total_amount'] ?></td>
<td><?= $row['order_date'] ?></td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
<td colspan="4">No Orders Found</td>
</tr>
<?php } ?>

</tbody>

</table>

</div>

</div>

<footer>© 2026 </footer>

</body>
</html>