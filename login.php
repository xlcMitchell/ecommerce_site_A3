<?php 
session_start(); 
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
        <div class="fs-3 text-secondary">☁️</div>
        <nav class="text-muted small">
            <a href="#" class="text-decoration-none text-secondary mx-2">Home</a> | 
            <a href="#" class="text-decoration-none text-secondary mx-2">About</a> | 
            <a href="#" class="text-decoration-none text-secondary mx-2">Shop</a> | 
            <a href="#" class="text-decoration-none text-secondary mx-2">Help</a>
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
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Corporate Email Address</label>
                    <input type="email" name="email" class="form-control rounded-0" placeholder="name@store.com" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">System Key Password</label>
                    <input type="password" name="password" class="form-control rounded-0" placeholder="••••••••••••" required>
                </div>

                <button type="submit" class="btn btn-dark w-100 rounded-0 py-2 bg-secondary border-0">Authenticate Access</button>
            </form>
        </div>
    </main>

</body>
</html>