<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_POST['product_id'])){
    header("Location: products.php");
    exit();
}

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i",$product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if(!$product){
    die("Product not found");
}

$total = $product['price'] * $quantity;

if(isset($_POST['confirm'])){

    $stmt = $conn->prepare("INSERT INTO orders(user_id,total_amount,billing_name,billing_address,billing_phone) VALUES(?,?,?,?,?)");
    $stmt->bind_param("idsss",
        $_SESSION['user_id'],
        $total,
        $_POST['billing_name'],
        $_POST['billing_address'],
        $_POST['billing_phone']
    );
    $stmt->execute();

    // Update stock
    $newStock = $product['stock'] - $quantity;
    $update = $conn->prepare("UPDATE products SET stock=? WHERE id=?");
    $update->bind_param("ii",$newStock,$product_id);
    $update->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Billing</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar fixed-top">
<div class="container">
<a class="navbar-brand text-white" href="products.php">SmartShop</a>
</div>
</nav>

<div class="main-content container mt-5">
<div class="card p-4 col-md-6 mx-auto">

<h4>Billing Details</h4>
<hr>

<p><strong>Product:</strong> <?= $product['name'] ?></p>
<p><strong>Price:</strong> ₹ <?= $product['price'] ?></p>
<p><strong>Quantity:</strong> <?= $quantity ?></p>
<p><strong>Total:</strong> ₹ <?= $total ?></p>

<form method="POST">

<input type="hidden" name="product_id" value="<?= $product_id ?>">
<input type="hidden" name="quantity" value="<?= $quantity ?>">

<input name="billing_name" class="form-control mb-2" placeholder="Full Name" required>
<textarea name="billing_address" class="form-control mb-2" placeholder="Address" required></textarea>
<input name="billing_phone" class="form-control mb-3" placeholder="Phone Number" required>

<button name="confirm" class="btn btn-custom w-100">Confirm Order</button>

</form>

</div>
</div>

<footer>© 2026</footer>

</body>
</html>