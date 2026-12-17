<?php
require('includes/header.php');

$store_id = get_safe_value($con, $_GET['id']);
if ($store_id == '') {
    redirect('stores.php');
}

$store_res = mysqli_query($con, "SELECT * FROM stores WHERE id='$store_id'");
$store_row = mysqli_fetch_assoc($store_res);

// Filter Logic
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
if ($filter == 'promotions') {
    $sql = "SELECT * FROM products WHERE store_id='$store_id' AND stock > 0 AND old_price IS NOT NULL ORDER BY id DESC";
}
else {
    $sql = "SELECT * FROM products WHERE store_id='$store_id' AND stock > 0 ORDER BY id DESC";
}
$products_res = mysqli_query($con, $sql);
?>

<div class="container mt-4">
    <div class="row">
        <!-- Left Column: Product List -->
        <div class="col-md-5">
            <h4 class="fw-bold mb-4">Products</h4>
            <div class="horizontal-product-list">
                <?php if (mysqli_num_rows($products_res) > 0) {
    while ($row = mysqli_fetch_assoc($products_res)) {
        $discount = 0;
        if ($row['old_price'] > 0) {
            $discount = round((($row['old_price'] - $row['price']) / $row['old_price']) * 100);
        }
?>
                <div class="product-card-horizontal">
                    <img src="uploads/<?php echo $row['image']; ?>" class="card-img-left" alt="<?php echo $row['name']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['name']; ?></h5>
                        <div class="price-container">
                            <?php if ($discount > 0) { ?>
                                <span class="old-price small">$<?php echo $row['old_price']; ?></span>
                            <?php
        }?>
                            <span class="new-price">$<?php echo $row['price']; ?></span>
                        </div>
                        <a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-success btn-add rounded-pill">View</a>
                    </div>
                </div>
                <?php
    }
}
else { ?>
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-2x text-muted mb-3"></i>
                    <p>No products found.</p>
                </div>
                <?php
}?>
            </div>
        </div>

        <!-- Right Column: Store Info -->
        <div class="col-md-7">
            <div class="p-5 mb-4 bg-light rounded-3 text-center" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('uploads/<?php echo $store_row['image']; ?>'); background-size: cover; background-position: center; height: 300px; display: flex; align-items: center; justify-content: center;">
                <div class="text-white">
                    <h1 class="display-6 fw-bold"><?php echo $store_row['name']; ?></h1>
                    <p class="fs-5"><?php echo $store_row['description']; ?></p>
                </div>
            </div>
            
            <!-- Filter Tabs -->
            <ul class="nav nav-pills mb-4 justify-content-center">
                <li class="nav-item">
                    <a class="nav-link <?php echo($filter == 'all') ? 'active bg-success' : 'text-success'; ?>" href="?id=<?php echo $store_id; ?>&filter=all">All</a>
                </li>
                <li class="nav-item ms-2">
                    <a class="nav-link <?php echo($filter == 'promotions') ? 'active bg-danger' : 'text-danger'; ?>" href="?id=<?php echo $store_id; ?>&filter=promotions">
                        Promotions
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<?php require('includes/footer.php'); ?>
