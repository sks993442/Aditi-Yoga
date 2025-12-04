<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $metaDescription ?? 'Aditi Yoga - Authentic Yoga Education & Certification' ?>">
    <title><?= $pageTitle ?? SITE_NAME ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/style.css">
    
    <!-- Theme Toggle Script -->
    <script>
        // Available themes
        const themes = [
            { id: 'light', name: 'Light', icon: 'sun' },
            { id: 'dark', name: 'Dark', icon: 'moon' },
            { id: 'blue', name: 'Blue', icon: 'droplet' },
            { id: 'green', name: 'Green', icon: 'leaf' },
        // Function to set the theme
        function setTheme() {
            try {
                // Always set to light theme
                document.documentElement.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
            } catch (error) {
                console.error('Error setting theme:', error);
            }
        }
        
        // Initialize theme when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            try {
                // Force light theme
                document.documentElement.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
            } catch (error) {
                console.error('Error initializing theme:', error);
            }
        });
    </script>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= ASSETS_URL ?>/images/favicon.png">
</head>
<body>

<!-- Desktop Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top d-none d-lg-block">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= SITE_URL ?>">
            <i class="fas fa-om text-primary"></i> <?= SITE_NAME ?>
        </a>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/courses.php">Courses</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Practice
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/practice-library.php">Practice Library</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/asanas.php">Asanas</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/pranayama.php">Pranayama</a></li>
                        <li><a class="dropdown-item" href="<?= SITE_URL ?>/meditation.php">Meditation</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/exam-vault.php">Exam Vault</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/therapy-hub.php">Therapy Hub</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/contact.php">Contact</a>
                </li>
                <?php if (isLoggedIn() && isAdmin()): ?>
                <li class="nav-item">
                    <a class="nav-link text-warning fw-bold" href="<?= SITE_URL ?>/admin/" title="Admin Panel">
                        <i class="fas fa-cog me-1"></i> Admin
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            
            <ul class="navbar-nav align-items-center">
                <li class="nav-item me-3">
                    <a class="nav-link" href="<?= SITE_URL ?>/cart.php" title="Shopping Cart">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">0</span>
                    </a>
                </li>
                <?php if (isLoggedIn()): ?>
                    <!-- User Dropdown - Moved to far right -->
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle d-flex align-items-center p-0" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="position-relative me-2">
                                <i class="fas fa-user-circle fa-2x"></i>
                                <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle">
                                    <span class="visually-hidden">Online</span>
                                </span>
                            </div>
                            <span class="d-none d-lg-inline fw-medium"><?= $_SESSION['user_name'] ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="px-3 py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle fa-2x me-2"></i>
                                    <div>
                                        <div class="fw-semibold"><?= $_SESSION['user_name'] ?></div>
                                        <small class="text-muted"><?= $_SESSION['user_email'] ?? 'Member' ?></small>
                                    </div>
                                </div>
                            </li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL ?>/dashboard.php"><i class="fas fa-tachometer-alt me-2 text-muted"></i>Dashboard</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL ?>/my-courses.php"><i class="fas fa-book-reader me-2 text-muted"></i>My Courses</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL ?>/orders.php"><i class="fas fa-receipt me-2 text-muted"></i>Orders</a></li>
                            <li><a class="dropdown-item py-2" href="<?= SITE_URL ?>/profile.php"><i class="fas fa-user me-2 text-muted"></i>Profile</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="<?= SITE_URL ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item me-2">
                        <a class="nav-link" href="<?= SITE_URL ?>/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm" href="<?= SITE_URL ?>/register.php">Sign Up</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Mobile Navigation -->
<div class="mobile-nav d-lg-none">
    <!-- Top App Bar -->
    <div class="mobile-top-bar shadow-sm">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center">
                    <button class="btn btn-link text-dark" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                </div>
                <a class="navbar-brand fw-bold" href="<?= SITE_URL ?>">
                    <i class="fas fa-om text-primary"></i> <?= SITE_NAME ?>
                </a>
                <div class="d-flex align-items-center">
                    <a href="<?= SITE_URL ?>/cart.php" class="btn btn-link position-relative me-2">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <span class="badge bg-primary rounded-pill position-absolute top-0 start-100 translate-middle" id="mobile-cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bottom Navigation Bar -->
    <div class="mobile-bottom-nav shadow-lg">
        <div class="container-fluid">
            <div class="row text-center g-0">
                <div class="col">
                    <a href="<?= SITE_URL ?>" class="nav-link py-2">
                        <i class="fas fa-home fa-lg"></i>
                        <small class="d-block">Home</small>
                    </a>
                </div>
                <div class="col">
                    <a href="<?= SITE_URL ?>/courses.php" class="nav-link py-2">
                        <i class="fas fa-book fa-lg"></i>
                        <small class="d-block">Courses</small>
                    </a>
                </div>
                <div class="col">
                    <a href="<?= SITE_URL ?>/cart.php" class="nav-link py-2 position-relative">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <small class="d-block">Cart</small>
                    </a>
                </div>
                <div class="col">
                    <a href="<?= SITE_URL ?>/<?= isLoggedIn() ? 'dashboard.php' : 'login.php' ?>" class="nav-link py-2">
                        <i class="fas fa-user fa-lg"></i>
                        <small class="d-block">Profile</small>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mobile Menu Offcanvas -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold">
                <i class="fas fa-om text-primary"></i> Menu
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <ul class="list-group list-group-flush">
                <?php if (isLoggedIn()): ?>
                    <li class="list-group-item bg-light">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user-circle fa-2x text-primary me-3"></i>
                            <div>
                                <strong><?= $_SESSION['user_name'] ?></strong>
                                <small class="d-block text-muted"><?= $_SESSION['user_email'] ?? $_SESSION['email'] ?? 'No email' ?></small>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <a href="<?= SITE_URL ?>/dashboard.php" class="text-decoration-none">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?= SITE_URL ?>/my-courses.php" class="text-decoration-none">
                            <i class="fas fa-book-reader me-2"></i> My Courses
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?= SITE_URL ?>/orders.php" class="text-decoration-none">
                            <i class="fas fa-receipt me-2"></i> Orders
                        </a>
                    </li>
                <?php endif; ?>
                <li class="list-group-item">
                    <a href="<?= SITE_URL ?>/courses.php" class="text-decoration-none">
                        <i class="fas fa-book me-2"></i> All Courses
                    </a>
                </li>
                <li class="list-group-item">
                    <a href="<?= SITE_URL ?>/practice-library.php" class="text-decoration-none">
                        <i class="fas fa-om me-2"></i> Practice Library
                    </a>
                </li>
                <li class="list-group-item">
                    <a href="<?= SITE_URL ?>/exam-vault.php" class="text-decoration-none">
                        <i class="fas fa-file-alt me-2"></i> Exam Vault
                    </a>
                </li>
                <li class="list-group-item">
                    <a href="<?= SITE_URL ?>/therapy-hub.php" class="text-decoration-none">
                        <i class="fas fa-heartbeat me-2"></i> Therapy Hub
                    </a>
                </li>
                <li class="list-group-item">
                    <a href="<?= SITE_URL ?>/about.php" class="text-decoration-none">
                        <i class="fas fa-info-circle me-2"></i> About
                    </a>
                </li>
                <li class="list-group-item">
                    <a href="<?= SITE_URL ?>/contact.php" class="text-decoration-none">
                        <i class="fas fa-envelope me-2"></i> Contact
                    </a>
                </li>
                <?php if (isAdmin()): ?>
                    <li class="list-group-item bg-light">
                        <a href="<?= SITE_URL ?>/admin/" class="text-decoration-none text-primary fw-bold">
                            <i class="fas fa-cog me-2"></i> Admin Panel
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (isLoggedIn()): ?>
                    <li class="list-group-item">
                        <a href="<?= SITE_URL ?>/logout.php" class="text-decoration-none text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="list-group-item">
                        <a href="<?= SITE_URL ?>/login.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-sign-in-alt me-2"></i> Login
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary w-100">
                            <i class="fas fa-user-plus me-2"></i> Sign Up
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<main class="main-content">
