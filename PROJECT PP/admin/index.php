<?php
require('../includes/db.php');
require('../includes/functions.php');

if (!is_admin()) {
    redirect('../login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Admin Panel</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="stores.php">Stores</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">Orders</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <h1>Welcome Admin</h1>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Stores</div>
                    <div class="card-body">
                        <h5 class="card-title">Manage Stores</h5>
                        <p class="card-text">Add or edit vendor stores.</p>
                        <a href="stores.php" class="btn btn-light text-primary">Go to Stores</a>
                    </div>
                </div>
            </div>
             <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Products</div>
                    <div class="card-body">
                        <h5 class="card-title">Manage Products</h5>
                        <p class="card-text">Add products to stores.</p>
                        <a href="products.php" class="btn btn-light text-success">Go to Products</a>
                    </div>
                </div>
            </div>
             <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-header">Orders</div>
                    <div class="card-body">
                        <h5 class="card-title">Manage Orders</h5>
                        <p class="card-text">View and process customer orders.</p>
                        <a href="orders.php" class="btn btn-light text-warning">Go to Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
