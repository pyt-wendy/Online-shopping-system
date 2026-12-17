<?php
require('includes/header.php');

$stores_res = get_stores($con);
?>

<div class="container mt-4">
    <h2 class="text-center mb-5">Our Stores</h2>
    <div class="store-container">
        <?php while ($row = mysqli_fetch_assoc($stores_res)) { ?>
        <a href="store_products.php?id=<?php echo $row['id']; ?>" class="store-circle-item">
            <img src="uploads/<?php echo $row['image']; ?>" class="store-circle-image" alt="<?php echo $row['name']; ?>">
            <div class="store-circle-name"><?php echo $row['name']; ?></div>
        </a>
        <?php
}?>
    </div>
</div>

<?php require('includes/footer.php'); ?>
