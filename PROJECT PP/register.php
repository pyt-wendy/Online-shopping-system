<?php
$hide_location_bar = true;
require('includes/header.php');

$msg = '';
if (isset($_POST['submit'])) {
    $username = get_safe_value($con, $_POST['username']);
    $email = get_safe_value($con, $_POST['email']);
    $password = get_safe_value($con, $_POST['password']);

    $check_user = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check_user) > 0) {
        $msg = "Email already present";
    }
    else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        mysqli_query($con, "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password_hash', 'customer')");
?>
        <script>
            alert('Registration Successful');
            window.location.href = 'login.php';
        </script>
        <?php
    }
}
?>

<div class="auth-3d-wrapper">
    <!-- Floating 3D Elements -->
    <i class="fas fa-gift floating-icon" style="top: 10%; left: 15%; animation-delay: -3s;"></i>
    <i class="fas fa-heart floating-icon" style="bottom: 25%; left: 10%; animation-delay: -1s; font-size: 2.5rem;"></i>
    <i class="fas fa-box-open floating-icon" style="top: 20%; right: 10%; animation-delay: -5s; font-size: 3.5rem;"></i>
    <i class="fas fa-balloon floating-icon" style="bottom: 15%; right: 15%; animation-delay: -2s; font-size: 3rem;"></i>

    <div class="premium-auth-card">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-uppercase" style="letter-spacing: 2px; color: #374151;">Create Account</h2>
        </div>
        
        <form method="post">
            <div class="auth-input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            
            <div class="auth-input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            
            <div class="auth-input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <button type="submit" name="submit" class="btn-3d">
                Create Account
            </button>
            
            <?php if ($msg != ''): ?>
            <div class="text-danger mt-3 text-center fw-bold small">
                <?php echo $msg; ?>
            </div>
            <?php
endif; ?>
        </form>
        
        <div class="text-center mt-5 text-muted small">
            Already have an account? <a href="login.php" class="text-primary text-decoration-none fw-bold">Log in</a>
        </div>
    </div>
</div>

<?php require('includes/footer.php'); ?>
