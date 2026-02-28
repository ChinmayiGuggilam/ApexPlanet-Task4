<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$result=$conn->query("SELECT * FROM products WHERE stock > 0");
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
<h3 class="mb-4">Available Products</h3>

<div class="row g-4">

<?php if($result->num_rows > 0){ ?>
<?php while($row=$result->fetch_assoc()){ ?>
<div class="col-md-4">
<div class="card p-4 text-center">
<h5><?= $row['name'] ?></h5>
<p>₹ <?= $row['price'] ?></p>
<p>Stock: <?= $row['stock'] ?></p>

<form action="billing.php" method="POST">
<input type="hidden" name="product_id" value="<?= $row['id'] ?>">
<input type="number" name="quantity" value="1" min="1" max="<?= $row['stock'] ?>" class="form-control mb-2">
<button class="btn btn-custom w-100">Buy Now</button>
</form>

</div>
</div>
<?php } ?>
<?php } else { ?>
<p>No Products Available</p>
<?php } ?>

</div>
</div>

</body>
</html>