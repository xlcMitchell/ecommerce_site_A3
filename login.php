<?php 
session_start(); 

// Generate a CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['csrf_token_time'] = time(); // Save the creation timestamp
}
// Bootstrap CDN 
//include 'header-bootstrap.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Internal Operations Portal - Login</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
              <nav class="navbar navbar-expand-lg navbar-light bg-white container">
            <div class="container-fluid d-flex justify-content-between">
                <!--LOGO-->
                <a class="navbar-brand" href="index.html">
                    <img src="assets/logo.png" alt="Aotearoa Adventure Gear" height="40">
                </a>
                <!--SEARCH BAR-->
                <form class="d-flex mx-auto" style="width: 300px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input class="form-control border-start-0" type="search" placeholder="Search..." aria-label="Search">
                    </div>
                </form>

                <div class="d-flex align-items-center">
                    <ul class="navbar-nav d-none d-lg-flex flex-row gap-3 me-4 text-muted">
                        <li class="nav-item"><a class="nav-link text-muted" href="index.html">Home</a></li>
                        <li class="nav-item text-muted p-2 d-none d-lg-block">|</li>
                        <li class="nav-item"><a class="nav-link text-muted" href="about.html">About</a></li>
                        <li class="nav-item text-muted p-2 d-none d-lg-block">|</li>
                        <li class="nav-item"><a class="nav-link text-muted" href="shop.html">Shop</a></li>
                        <li class="nav-item text-muted p-2 d-none d-lg-block">|</li>
                        <li class="nav-item"><a class="nav-link text-muted" href="help.html">Help</a></li>
                    </ul>
                    
                  <a href="cart.html" class="btn btn-dark"><i class="bi bi-cart3 me-2"></i>Your Cart</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container d-flex flex-column align-items-center justify-content-center" style="min-height: 75vh;">
        <div class="card p-4 border rounded-0 shadow-sm bg-white" style="width: 100%; max-width: 420px;">
            <h2 class="fw-light text-center text-dark mb-1">Administrative Gateway</h2>
            <p class="text-center text-muted small mb-4">Authorized Personnel Access Interface</p>

            <?php if (isset($_SESSION['error_msg'])): ?>
                <div class="alert alert-danger rounded-0 text-center py-2 small">
                    <?= htmlspecialchars($_SESSION['error_msg']); unset($_SESSION['error_msg']); ?>
                </div>
            <?php endif; ?>

            <form action="admin-process.php" method="POST">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Email Address</label>
                    <input type="email" name="email" class="form-control rounded-0" placeholder="Enter Email" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Password</label>
                    <input type="password" name="password" class="form-control rounded-0" placeholder="Enter Password" required>
                </div>

                <button type="submit" class="btn btn-dark w-100 rounded-0 py-2 bg-secondary border-0">Authenticate Access</button>
            </form>
        </div>
    </main>

</body>
</html>