<?php
include "config.php";

if(isset($_POST['register'])){
$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$stmt=$conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
$stmt->bind_param("sss",$name,$email,$password);
$stmt->execute();

header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar fixed-top">
<div class="container">
<a class="navbar-brand text-white" href="index.php">SmartShop</a>
</div>
</nav>

<div class="main-content container mt-5">
<div class="card p-4 col-md-5 mx-auto">

<h3 class="text-center">Create Account</h3>

<form method="POST">
<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<button name="register" class="btn btn-custom w-100">Register</button>
</form>

<p class="text-center mt-3">
Already have an account? <a href="login.php">Login here</a>
</p>

</div>
</div>

<footer>© 2026 </footer>

</body>
</html>