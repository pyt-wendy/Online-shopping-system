<?php
require('../includes/db.php');
require('../includes/functions.php');

if (!is_admin()) {
    redirect('../login.php');
}

$order_id = get_safe_value($con, $_GET['id']);

if (isset($_POST['update_status'])) {
    $status = get_safe_value($con, $_POST['status']);
    mysqli_query($con, "UPDATE orders SET status='$status' WHERE id='$order_id'");
    redirect('orders.php');
}

$order_res = mysqli_query($con, "SELECT orders.*, users.username, users.email FROM orders JOIN users ON orders.user_id = users.id WHERE orders.id='$order_id'");
$order_row = mysqli_fetch_assoc($order_res);

$items_res = mysqli_query($con, "SELECT order_items.*, products.name, products.image FROM order_items JOIN products ON order_items.product_id = products.id WHERE order_items.order_id='$order_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Order #<?php echo $order_id; ?> Details</h2>
        <a href="orders.php" class="btn btn-secondary mb-3">Back to Orders</a>
        
        <div class="card mb-4">
            <div class="card-header">Customer Info</div>
            <div class="card-body">
                <p><strong>Name:</strong> <?php echo $order_row['username']; ?></p>
                <p><strong>Email:</strong> <?php echo $order_row['email']; ?></p>
                <p><strong>Shipping Address:</strong> <?php echo $order_row['shipping_address']; ?></p>
                <p><strong>Payment Method:</strong> <?php echo $order_row['payment_method']; ?></p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Order Items</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Image</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
$grand_total = 0;
while ($item = mysqli_fetch_assoc($items_res)) {
    $total = $item['price'] * $item['quantity'];
    $grand_total += $total;
?>
                        <tr>
                            <td><?php echo $item['name']; ?></td>
                            <td><img src="../uploads/<?php echo $item['image']; ?>" width="50"></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo $item['price']; ?></td>
                            <td><?php echo $total; ?></td>
                        </tr>
                        <?php
}?>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Grand Total</strong></td>
                            <td><strong><?php echo $grand_total; ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Update Status</div>
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-md-4">
                            <select name="status" class="form-control">
                                <option value="pending" <?php echo($order_row['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="completed" <?php echo($order_row['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo($order_row['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="update_status" class="btn btn-success">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
