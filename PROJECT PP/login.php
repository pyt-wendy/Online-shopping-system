<?php
$hide_location_bar = true;
require('includes/header.php');
$msg = '';
if (isset($_POST['submit'])) {
    $email = get_safe_value($con, $_POST['email']);
    $password = get_safe_value($con, $_POST['password']);
    $res = mysqli_query($con, "SELECT * FROM users WHERE email='$email' AND role='customer'");
    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        if (password_verify($password, $row['password'])) {
            $_SESSION['USER_ID'] = $row['id'];
            $_SESSION['USER_NAME'] = $row['username'];
            $_SESSION['USER_ROLE'] = $row['role'];
            header('location:index.php');
            die();
        }
        else {
            $msg = "Please enter the correct login details";
        }
    }
    else {
        $msg = "Please enter the correct login details";
    }
}
?>
<div class="auth-3d-wrapper">
    <!-- Floating 3D Elements -->
    <i class="fas fa-shopping-bag floating-icon" style="top: 15%; left: 10%;"></i>
    <i class="fas fa-cookie-bite floating-icon" style="bottom: 20%; left: 15%; animation-delay: -2s; font-size: 3rem;"></i>
    <i class="fas fa-star floating-icon" style="top: 25%; right: 15%; animation-delay: -4s; font-size: 2.5rem;"></i>
    <i class="fas fa-shopping-cart floating-icon" style="bottom: 15%; right: 10%; animation-delay: -1s;"></i>

    <div class="premium-auth-card">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-uppercase" style="letter-spacing: 2px; color: #374151;">Login</h2>
        </div>
        
        <form method="post">
            <div class="auth-input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            
            <div class="auth-input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <button type="submit" name="submit" class="btn-3d">
                Login
            </button>
            
            <?php if ($msg != ''): ?>
            <div class="text-danger mt-3 text-center fw-bold small">
                <?php echo $msg; ?>
            </div>
            <?php
endif; ?>
        </form>
        
        <div class="text-center mt-5 text-muted small">
            Don't have an account? <a href="register.php" class="text-primary text-decoration-none fw-bold">Sign up</a>
        </div>
    </div>
</div>
<?php require('includes/footer.php'); ?>
