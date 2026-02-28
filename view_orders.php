<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("
SELECT * FROM orders 
WHERE user_id = $user_id 
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar fixed-top">
<div class="container">
<a class="navbar-brand" href="products.php">Shop More</a>
</div>
</nav>

<div class="main-content container mt-5">

<h3 class="mb-4">My Orders</h3>

<div class="table-container">

<table class="table table-bordered text-center">
<thead>
<tr>
<th>Order ID</th>
<th>Total Amount</th>
<th>Date</th>
</tr>
</thead>

<tbody>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td>₹ <?= $row['total_amount'] ?></td>
<td><?= $row['order_date'] ?></td>
</tr>
<?php } ?>
</tbody>

</table>

</div>

</div>

<footer>© 2026</footer>
</body>
</html>