<?php
require('includes/header.php');

$stores_res = mysqli_query($con, "SELECT * FROM stores ORDER BY id DESC LIMIT 4");
// Get products with Discounts
$hot_deals_res = mysqli_query($con, "SELECT products.*, stores.name as store_name FROM products JOIN stores ON products.store_id = stores.id WHERE old_price IS NOT NULL ORDER BY id DESC LIMIT 4");
$recent_res = mysqli_query($con, "SELECT * FROM products WHERE stock > 0 ORDER BY id DESC LIMIT 8");
?>

<div class="homepage-wrapper">
<!-- New 3D Aesthetic Hero / Category Grid -->
<div class="auth-3d-wrapper" style="min-height: auto; padding: 40px 0; border-radius: 0 0 50px 50px; background: #fff;">
    <!-- Floating Background Elements -->
    <i class="fas fa-carrot floating-icon" style="top: 10%; left: 5%; font-size: 2rem; opacity: 0.3;"></i>
    <i class="fas fa-hospital floating-icon" style="bottom: 15%; right: 10%; font-size: 1.5rem; opacity: 0.3; animation-delay: -2s;"></i>

    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-uppercase" style="letter-spacing: 2px; color: #000;">Discover Categories</h3>
        </div>
        
        <!-- Horizontal 3D Categories -->
        <div class="horizontal-category-row">
            <a href="stores.php?cat=groceries" class="category-3d-card cat-groceries">
                <i class="fas fa-apple-alt" style="color: #2e7d32;"></i>
                <span>Groceries</span>
            </a>
            <a href="stores.php?cat=food" class="category-3d-card cat-food">
                <i class="fas fa-hamburger" style="color: #ef6c00;"></i>
                <span>Food</span>
            </a>
            <a href="stores.php?cat=supermarket" class="category-3d-card cat-supermarket">
                <i class="fas fa-store" style="color: #1565c0;"></i>
                <span>Supermarket</span>
            </a>
            <a href="stores.php?cat=pharmacy" class="category-3d-card cat-pharmacy">
                <i class="fas fa-hospital" style="color: #c62828;"></i>
                <span>Pharmacy</span>
            </a>
        </div>
    </div>
</div>

</div> <!-- Close initial container from header -->

<div class="container mt-5">
    <div class="row">
        <!-- Vertical Circular Store List -->
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0" style="color: #000;">Explore Stores <i class="fas fa-chevron-right fs-6 opacity-50 ms-2"></i></h4>
            </div>
            
            <div class="vertical-store-list">
                <?php while ($row = mysqli_fetch_assoc($stores_res)) { ?>
                <a href="store_products.php?id=<?php echo $row['id']; ?>" class="store-row-item">
                    <img src="uploads/<?php echo $row['image']; ?>" class="store-circle-mini" alt="<?php echo $row['name']; ?>">
                    <div class="store-row-info">
                        <div class="store-row-name"><?php echo $row['name']; ?></div>
                        <div class="store-row-desc"><?php echo $row['description']; ?></div>
                    </div>
                    <i class="fas fa-chevron-right text-muted me-3"></i>
                </a>
                <?php
}?>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5 pb-5">
    <!-- Promotional Banner -->
    <div class="promo-banner text-white">
        <div class="row align-items-center">
            <div class="col-8">
                <h3 class="mb-1">Pizza Inn aslap Na Pepsi only Kes 625!</h3>
                <p class="mb-2 opacity-75">Medium Pizza + Free Pepsi soda</p>
                <span class="badge bg-white text-dark rounded-pill">Ad <i class="fas fa-info-circle ms-1"></i></span>
            </div>
            <div class="col-4 text-end">
                <i class="fas fa-pizza-slice fa-4x opacity-25"></i>
            </div>
        </div>
    </div>

    <!-- Hot Deals Section -->
    <?php if (mysqli_num_rows($hot_deals_res) > 0) { ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Hot Deals <i class="fas fa-fire text-danger"></i></h4>
        <a href="#" class="text-success text-decoration-none fw-bold">See all</a>
    </div>
    <div class="row mb-5">
        <?php while ($row = mysqli_fetch_assoc($hot_deals_res)) {
        $discount = round((($row['old_price'] - $row['price']) / $row['old_price']) * 100);
?>
        <div class="col-6 col-md-3 mb-4">
            <div class="card product-card h-100 border-0 shadow-sm">
                <div class="discount-badge">-<?php echo $discount; ?>%</div>
                <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top p-3" alt="<?php echo $row['name']; ?>" style="height: 140px; object-fit: contain;">
                <div class="card-body p-2 d-flex flex-column">
                    <h6 class="card-title small mb-1"><?php echo $row['name']; ?></h6>
                    <div class="mt-auto">
                        <span class="new-price text-success fs-6">$<?php echo $row['price']; ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }?>
    </div>
    <?php
}?>
</div>

</div> <!-- End homepage-wrapper -->
<?php require('includes/footer.php'); ?>
