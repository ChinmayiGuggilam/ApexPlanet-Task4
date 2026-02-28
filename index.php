<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>SmartShop - Home</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand" href="#">SmartShop</a>

<div class="ms-auto">

<?php if(isset($_SESSION['user_id'])){ ?>
<a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
<?php } else { ?>
<a href="login.php" class="btn btn-light btn-sm me-2">Login</a>
<a href="register.php" class="btn btn-warning btn-sm">Register</a>
<?php } ?>

</div>
</div>
</nav>

<div class="main-content">

<!-- HERO -->
<section class="hero">
<div class="container text-center">
<h1>Welcome to SmartShop</h1>
<p class="mt-3">A Complete Real-World E-Commerce Admin Panel System</p>

<?php if(!isset($_SESSION['user_id'])){ ?>
<a href="register.php" class="btn btn-custom mt-3">Get Started</a>
<?php } ?>
</div>
</section>

<!-- FEATURES -->
<section class="container py-5">
<h2 class="text-center mb-5">Core Features</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="card p-4 text-center">
<i class="bi bi-person-lock fs-2 text-primary"></i>
<h5 class="mt-3">Secure Authentication</h5>
<p>Password hashing and session-based login system.</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 text-center">
<i class="bi bi-box fs-2 text-success"></i>
<h5 class="mt-3">Product Management</h5>
<p>Admin can add, edit and delete products easily.</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 text-center">
<i class="bi bi-bar-chart fs-2 text-danger"></i>
<h5 class="mt-3">Revenue Analytics</h5>
<p>Dashboard shows total users, orders and revenue.</p>
</div>
</div>

</div>
</section>

</div>

<footer>© 2026 </footer>

</body>
</html>