<?php
include "config.php";

if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];

$stmt=$conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$result=$stmt->get_result();

if($user=$result->fetch_assoc()){
if(password_verify($password,$user['password'])){
$_SESSION['user_id']=$user['id'];
$_SESSION['role']=$user['role'];
header("Location: dashboard.php");
exit();
}
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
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

<h3 class="text-center">Login</h3>

<form method="POST">
<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<button name="login" class="btn btn-custom w-100">Login</button>
</form>

<p class="text-center mt-3">
Don't have an account? <a href="register.php">Register here</a>
</p>

</div>
</div>

<footer>© 2026 </footer>

</body>
</html>