<?php
require('includes/header.php');

$id = get_safe_value($con, $_GET['id']);
if ($id == '') {
    redirect('index.php');
}

$res = mysqli_query($con, "SELECT products.*, stores.name as store_name FROM products JOIN stores ON products.store_id = stores.id WHERE products.id='$id'");
$row = mysqli_fetch_assoc($res);

if (!$row) {
    redirect('index.php');
}

$discount = 0;
if ($row['old_price'] > 0) {
    $discount = round((($row['old_price'] - $row['price']) / $row['old_price']) * 100);
}
?>

<div class="row mt-4 align-items-center">
    <div class="col-md-6 mb-4">
        <div class="position-relative text-center bg-white rounded p-4 shadow-sm">
            <?php if ($discount > 0) { ?>
                <div class="discount-badge" style="font-size: 1.2rem; padding: 10px 20px;">-<?php echo $discount; ?>%</div>
            <?php
}?>
            <img src="uploads/<?php echo $row['image']; ?>" class="img-fluid" alt="<?php echo $row['name']; ?>" style="max-height: 400px;">
        </div>
    </div>
    <div class="col-md-6">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="stores.php">Stores</a></li>
                <li class="breadcrumb-item"><a href="store_products.php?id=<?php echo $row['store_id']; ?>"><?php echo $row['store_name']; ?></a></li>
                <li class="breadcrumb-item active"><?php echo $row['name']; ?></li>
            </ol>
        </nav>
        
        <h1 class="display-5 fw-bold"><?php echo $row['name']; ?></h1>
        <p class="text-muted">Sold by <a href="store_products.php?id=<?php echo $row['store_id']; ?>" class="text-decoration-none fw-bold"><?php echo $row['store_name']; ?></a></p>
        
        <div class="my-3">
             <?php if ($discount > 0) { ?>
                <span class="text-decoration-line-through text-muted fs-4 me-2">$<?php echo $row['old_price']; ?></span>
                <span class="text-danger fw-bold display-6">$<?php echo $row['price']; ?></span>
            <?php
}
else { ?>
                <span class="text-success fw-bold display-6">$<?php echo $row['price']; ?></span>
            <?php
}?>
        </div>
        
        <p class="mt-3 lead"><?php echo nl2br($row['description']); ?></p>
        
        <?php if ($row['stock'] > 0) { ?>
            <form action="cart.php" method="post" class="mt-4 p-4 bg-light rounded-3">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <div class="row g-3 align-items-center">
                    <div class="col-auto">
                        <label for="qty" class="col-form-label fw-bold">Quantity:</label>
                    </div>
                    <div class="col-auto">
                        <input type="number" name="qty" id="qty" class="form-control" value="1" min="1" max="<?php echo $row['stock']; ?>" style="width: 80px;">
                    </div>
                    <div class="col-auto">
                        <button type="submit" name="add_to_cart" class="btn btn-glovo btn-lg rounded-pill px-5 shadow-sm">Add to Cart</button>
                    </div>
                </div>
            </form>
        <?php
}
else { ?>
            <div class="alert alert-danger mt-4">Out of Stock</div>
        <?php
}?>
    </div>
</div>

<?php require('includes/footer.php'); ?>
