<?php
include "config.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
die("Access Denied");
}

if(isset($_POST['add'])){
$name=$_POST['name'];
$price=$_POST['price'];
$stock=$_POST['stock'];

$stmt=$conn->prepare("INSERT INTO products(name,price,stock) VALUES(?,?,?)");
$stmt->bind_param("sdi",$name,$price,$stock);
$stmt->execute();

header("Location: manage_products.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
<div class="card p-4 col-md-6 mx-auto">
<h3 class="text-center">Add Product</h3>

<form method="POST">
<input name="name" class="form-control mb-3" placeholder="Product Name" required>
<input name="price" class="form-control mb-3" placeholder="Price" required>
<input name="stock" class="form-control mb-3" placeholder="Stock" required>
<button name="add" class="btn btn-custom w-100">Add Product</button>
</form>

</div>
</div>

</body>
</html>