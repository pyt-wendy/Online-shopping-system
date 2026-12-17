<?php
require('../includes/db.php');
require('../includes/functions.php');

if (!is_admin()) {
    redirect('../login.php');
}

$msg = '';
if (isset($_GET['id']) && $_GET['type'] == 'delete') {
    $id = get_safe_value($con, $_GET['id']);
    mysqli_query($con, "DELETE FROM products WHERE id='$id'");
    redirect('products.php');
}

if (isset($_POST['submit'])) {
    $store_id = get_safe_value($con, $_POST['store_id']);
    $name = get_safe_value($con, $_POST['name']);
    $description = get_safe_value($con, $_POST['description']);
    $price = get_safe_value($con, $_POST['price']);
    $stock = get_safe_value($con, $_POST['stock']);

    // Image handling
    $image = $_FILES['image']['name'];
    if ($image != '') {
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image_sql = ", image='$image'";
    }
    else {
        $image_sql = "";
    }

    if (isset($_GET['id']) && $_GET['id'] != '') {
        $id = get_safe_value($con, $_GET['id']);
        if ($image != '') {
            $sql = "UPDATE products SET store_id='$store_id', name='$name', description='$description', price='$price', stock='$stock', image='$image' WHERE id='$id'";
        }
        else {
            $sql = "UPDATE products SET store_id='$store_id', name='$name', description='$description', price='$price', stock='$stock' WHERE id='$id'";
        }
        mysqli_query($con, $sql);
    }
    else {
        if ($image == '') {
            $image = 'default.jpg';
        }
        mysqli_query($con, "INSERT INTO products (store_id, name, description, price, stock, image) VALUES ('$store_id', '$name', '$description', '$price', '$stock', '$image')");
    }
    redirect('products.php');
}

$store_id = '';
$name = '';
$description = '';
$price = '';
$stock = '';
$image = '';
$id = '';

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']);
    $res = mysqli_query($con, "SELECT * FROM products WHERE id='$id'");
    $row = mysqli_fetch_assoc($res);
    $store_id = $row['store_id'];
    $name = $row['name'];
    $description = $row['description'];
    $price = $row['price'];
    $stock = $row['stock'];
    $image = $row['image'];
}

$products_res = mysqli_query($con, "SELECT products.*, stores.name as store_name FROM products JOIN stores ON products.store_id = stores.id ORDER BY products.id DESC");
$stores_res = get_stores($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Admin Panel</a>
             <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="stores.php">Stores</a></li>
                    <li class="nav-item"><a class="nav-link active" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Manage Products</h2>
        <div class="card mb-4">
            <div class="card-header">Add/Edit Product</div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                     <div class="mb-3">
                        <label>Store</label>
                        <select name="store_id" class="form-control" required>
                            <option value="">Select Store</option>
                            <?php
if (mysqli_num_rows($stores_res) > 0) {
    mysqli_data_seek($stores_res, 0); // Reset pointer
    while ($store = mysqli_fetch_assoc($stores_res)) {
        $selected = ($store['id'] == $store_id) ? 'selected' : '';
        echo "<option value='" . $store['id'] . "' $selected>" . $store['name'] . "</option>";
    }
}
?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required value="<?php echo $name; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required><?php echo $description; ?></textarea>
                    </div>
                     <div class="mb-3">
                        <label>Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo $price; ?>">
                    </div>
                     <div class="mb-3">
                        <label>Stock</label>
                        <input type="number" name="stock" class="form-control" required value="<?php echo $stock; ?>">
                    </div>
                     <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control">
                        <?php if ($image != '') {
    echo "<img src='../uploads/$image' class='mt-2' width='50'>";
}?>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                    <?php if ($id != '') { ?> <a href="products.php" class="btn btn-secondary">Cancel</a> <?php
}?>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Product List</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Store</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($products_res)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['store_name']; ?></td>
                            <td><img src="../uploads/<?php echo $row['image']; ?>" width="50"></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['price']; ?></td>
                            <td><?php echo $row['stock']; ?></td>
                            <td>
                                <a href="products.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                <a href="?type=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                        <?php
}?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
