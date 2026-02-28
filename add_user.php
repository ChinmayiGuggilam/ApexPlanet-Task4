<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

if(isset($_POST['add'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role_id = $_POST['role_id'];

    $stmt = $conn->prepare("INSERT INTO users(name,email,password,role_id) VALUES(?,?,?,?)");
    $stmt->bind_param("sssi",$name,$email,$password,$role_id);
    $stmt->execute();

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand text-white fw-bold" href="dashboard.php">Dashboard</a>
<a href="logout.php" class="btn btn-light btn-sm">Logout</a>
</div>
</nav>

<div class="main-content">

<div class="container mt-5">
<div class="row justify-content-center align-items-center" style="min-height:70vh;">
<div class="col-12 col-md-6 col-lg-5">

<div class="card p-4">
<h3 class="text-center mb-4">Add New User</h3>

<form method="POST">

<div class="mb-3">
<label class="form-label">Full Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Role</label>
<select name="role_id" class="form-select" required>
<option value="1">Admin</option>
<option value="2" selected>User</option>
</select>
</div>

<button type="submit" name="add" class="btn btn-custom w-100">
<i class="bi bi-person-plus"></i> Add User
</button>

</form>

<div class="text-center mt-3">
<a href="dashboard.php">← Back to Dashboard</a>
</div>

</div>

</div>
</div>
</div>

</div>

<footer>© 2026</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>