<?php
require_once 'db.php';
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Shopping System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css?v=1.1">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="">

<!-- Accessibility Toolbar -->
<div class="accessibility-toolbar" id="accessToolbar" style="display:none;">
    <div class="container d-flex justify-content-end p-2 gap-2">
        <button class="btn btn-sm btn-light" onclick="toggleHighContrast()">High Contrast</button>
        <button class="btn btn-sm btn-light" onclick="increaseFontSize()">A+</button>
        <button class="btn btn-sm btn-light" onclick="decreaseFontSize()">A-</button>
        <button class="btn btn-sm btn-light" onclick="toggleDyslexicFont()">Dyslexic Font</button>
    </div>
</div>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">
        <i class="fas fa-shopping-bag me-2"></i>
    </a>
    
    <div class="marquee-container d-none d-lg-block flex-grow-1 mx-4">
        <div class="marquee-content">
            <span class="marquee-item">✨ NEW ARRIVALS: FRESH PASTEL COLLECTION OUT NOW! ✨</span>
            <span class="marquee-item">🚚 FREE DELIVERY ON ALL ORDERS OVER $50 🚚</span>
            <span class="marquee-item">💖 SHOP SMARTER, SHOP BETTER 💖</span>
        </div>
    </div>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="stores.php">Stores</a>
        </li>
      </ul>
      
      <div class="d-flex align-items-center">
            <button class="btn btn-outline-dark me-3 rounded-pill" onclick="toggleAccessToolbar()" aria-label="Accessibility Options">
                <i class="fas fa-universal-access"></i>
            </button>

            <a class="btn btn-warning position-relative me-3 rounded-pill " href="cart.php">
                <i class="fas fa-shopping-cart"></i>
                <?php
if (isset($_SESSION['cart'])) {
  $count = count($_SESSION['cart']);
  echo "<span class='position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger'>$count</span>";
}
?>
            </a>

            <?php if (isset($_SESSION['USER_ID'])) { ?>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle rounded-pill" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo $_SESSION['USER_NAME']; ?>
                    </button>
                    <ul class="dropdown-menu">
                        <?php if (is_admin()) { ?>
                            <li><a class="dropdown-item" href="admin/index.php">Admin Panel</a></li>
                        <?php
  }?>
                        <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            <?php
}
else { ?>
                <a class="btn btn-primary rounded-pill px-4" href="login.php">Login</a>
            <?php
}?>
      </div>
    </div>
  </div>
</nav>

<div class="main-content">

<?php /*  <!-- Header / Location Bar -->  <?php if (!isset($hide_location_bar) || !$hide_location_bar): ?>  <div class="bg-glovo text-center pt-3 pb-1 sticky-top">
  <div class="location-bar">
  <i class="fas fa-building me-2"></i>
  <span class="text-truncate fw-bold">QW...PV, Nairobi, Kenya</span>
  <i class="fas fa-chevron-down ms-2"></i>
  </div>  </div>  <?php  endif; ?>  */?>

<div class="container mt-4">
