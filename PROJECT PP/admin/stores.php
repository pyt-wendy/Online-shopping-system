<?php
require('../includes/db.php');
require('../includes/functions.php');

if (!is_admin()) {
    redirect('../login.php');
}

$msg = '';
if (isset($_GET['type']) && $_GET['type'] == 'delete') {
    $id = get_safe_value($con, $_GET['id']);
    mysqli_query($con, "DELETE FROM stores WHERE id='$id'");
    redirect('stores.php');
}

if (isset($_POST['submit'])) {
    $name = get_safe_value($con, $_POST['name']);
    $description = get_safe_value($con, $_POST['description']);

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
            $sql = "UPDATE stores SET name='$name', description='$description', image='$image' WHERE id='$id'";
        }
        else {
            $sql = "UPDATE stores SET name='$name', description='$description' WHERE id='$id'";
        }
        mysqli_query($con, $sql);
    }
    else {
        if ($image == '') {
            $image = 'default_store.jpg';
        }
        mysqli_query($con, "INSERT INTO stores (name, description, image) VALUES ('$name', '$description', '$image')");
    }
    redirect('stores.php');
}

$name = '';
$description = '';
$image = '';
$id = '';

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']);
    $res = mysqli_query($con, "SELECT * FROM stores WHERE id='$id'");
    $row = mysqli_fetch_assoc($res);
    $name = $row['name'];
    $description = $row['description'];
    $image = $row['image'];
}

$stores_res = mysqli_query($con, "SELECT * FROM stores ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Store Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Admin Panel</a>
             <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="stores.php">Stores</a></li> 
                    <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Manage Stores</h2>
        <div class="card mb-4">
            <div class="card-header">Add/Edit Store</div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Store Name</label>
                        <input type="text" name="name" class="form-control" required value="<?php echo $name; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" required><?php echo $description; ?></textarea>
                    </div>
                     <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control">
                        <?php if ($image != '') {
    echo "<img src='../uploads/$image' class='mt-2' width='50'>";
}?>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                    <?php if ($id != '') { ?> <a href="stores.php" class="btn btn-secondary">Cancel</a> <?php
}?>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Store List</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($stores_res)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><img src="../uploads/<?php echo $row['image']; ?>" width="50"></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['description']; ?></td>
                            <td>
                                <a href="stores.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Edit</a>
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
