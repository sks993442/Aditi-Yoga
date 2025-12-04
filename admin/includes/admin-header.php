<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin Panel - ' . SITE_NAME ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/admin.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/admin-theme.css">
    
    <!-- Theme Toggle Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Force Light Theme
        document.body.className = document.body.className.replace(/\b\w+-theme\b/g, '');
        localStorage.setItem('adminTheme', 'light');
        
        // Update the theme icon
        const icon = document.querySelector('.theme-toggle-icon');
        if (icon) {
            icon.className = 'fas fa-sun';
        }
        
        function setTheme() {
            // Always set to light theme
            document.body.className = document.body.className.replace(/\b\w+-theme\b/g, '');
            localStorage.setItem('adminTheme', 'light');
            
            // Update the theme icon
            const icon = document.querySelector('.theme-toggle-icon');
            if (icon) {
                icon.className = 'fas fa-sun';
            }
        }
        
        // Sync mobile menu toggles
        document.getElementById('mobileMenuToggle')?.addEventListener('click', function() {
            document.getElementById('mobileMenuToggleHidden')?.click();
        });

        // Initialize Bootstrap dropdowns
        var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
        var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });

        // Initialize everything
        setTheme();
        
        // Initialize theme selector with Bootstrap dropdown
        const themeOptions = document.querySelectorAll('.theme-option');
        themeOptions.forEach(option => {
            option.addEventListener('click', function(e) {
                e.preventDefault();
                const theme = this.dataset.theme;
                if (theme) {
                    setTheme(theme);
                    // Close all dropdowns
                    document.querySelectorAll('.dropdown-menu').forEach(menu => {
                        menu.classList.remove('show');
                    });
                }
            });
        });
        
        // Mobile menu toggle
        const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        const sidebar = document.querySelector('.admin-sidebar');
        const sidebarOverlay = document.querySelector('.sidebar-overlay');
        
        if (mobileMenuToggle && sidebar) {
            // Toggle sidebar when menu button is clicked
            mobileMenuToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                document.body.classList.toggle('sidebar-open');
                sidebar.classList.toggle('show');
                if (sidebarOverlay) {
                    sidebarOverlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
                }
            });
            
            // Close sidebar when clicking outside
            document.addEventListener('click', function(e) {
                if (!sidebar.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                    if (sidebarOverlay) {
                        sidebarOverlay.style.display = 'none';
                    }
                }
            });
            
            // Close sidebar when clicking overlay
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    this.style.display = 'none';
                });
            }
        }
    });
    </script>
    
    <style>
        .container-fluid.py-3.py-md-4 {
            padding-top: 1.5rem !important;
            padding-bottom: 2rem !important;
            margin-top: 0;
            overflow-x: hidden;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        html, body {
            height: 100%;
            width: 100%;
            overflow-x: hidden;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            padding-top: 0 !important;
            margin-top: 0 !important;
            background-color: #f8f9fa;
            padding: 0;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        
        /* Mobile First Styles */
        .admin-sidebar {
            position: fixed;
            top: 60px; /* Height of the header */
            left: -250px;
            width: 250px;
            height: calc(100vh - 60px);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            z-index: 1051; /* Above the header */
            transition: all 0.3s ease;
            overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        
        .admin-sidebar.show {
            left: 0;
        }
        
        .sidebar-stats {
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 10px;
        }
        
        .stat-item {
            transition: all 0.2s ease;
        }
        
        .stat-item:hover {
            background-color: rgba(255,255,255,0.15) !important;
        }
        
        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 10px 20px;
            transition: all 0.2s ease;
            white-space: nowrap;
            border-radius: 4px;
            margin: 2px 10px;
        }
        
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link:focus {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            text-decoration: none;
        }
        
        .admin-sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-weight: 500;
        }
        
        .admin-sidebar .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
        }
        
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 3px solid white;
        }
        
        .admin-content {
            margin: 0;
            padding: 0;
            width: 100%;
            flex: 1;
            margin-top: 0;
            padding-top: 60px; /* Height of the header */
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }
        
        .admin-topbar {
            background: white;
            border: none;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 20px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
            height: 60px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin: 0;
        }
        
        .admin-main-content {
            padding: 20px 20px 40px; /* Add more bottom padding */
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            margin: 0 auto;
        }
        
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: #333;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 5px 10px;
            position: fixed;
            top: 10px;
            left: 15px;
            z-index: 1060;
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 990;
        }
        
        /* Responsive Styles */
        @media (min-width: 992px) {
            .admin-sidebar {
                left: 0;
            }
            
            .admin-content {
                margin-left: 250px;
                margin-top: 0;
                padding-left: 20px;
            }
            
            .admin-topbar {
                left: 250px;
                justify-content: flex-end;
                width: calc(100% - 250px);
            }
            
            .mobile-menu-toggle {
                display: none !important;
            }
            
            .admin-main-content {
                max-width: calc(100% - 270px);
            }
        }
        
        @media (max-width: 991.98px) {
            .mobile-menu-toggle {
                display: block;
            }
            
            .admin-sidebar.show {
                left: 0;
            }
            
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 60px;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
            }
            
            .admin-sidebar.show + .sidebar-overlay {
                display: block;
            }
            
            .table-responsive {
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            .card {
                margin-bottom: 20px;
                width: 100%;
            }
            
            .admin-main-content {
                padding: 15px;
                margin-top: 60px;
            }
        }
        
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            
            .admin-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="admin-panel">

<div class="d-flex">
    <!-- Mobile Menu Toggle (hidden, controlled by the one in the top bar) -->
    <button class="mobile-menu-toggle d-none" id="mobileMenuToggleHidden">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay"></div>
    
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="p-4">
            <h4 class="fw-bold mb-0">
                <i class="fas fa-om me-2"></i><?= SITE_NAME ?>
            </h4>
            <small class="text-white-50">Admin Panel</small>
        </div>
        
        <div class="sidebar-stats p-3 border-bottom border-white border-opacity-10">
            <div class="d-flex flex-column gap-2">
                <div class="stat-item p-2 rounded bg-white bg-opacity-10">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-users fa-lg text-white"></i>
                        </div>
                        <div>
                            <div class="text-white-50 small">Total Users</div>
                            <div class="fw-bold text-white"><?= number_format($stats['total_users'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
                <div class="stat-item p-2 rounded bg-white bg-opacity-10">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-book fa-lg text-white"></i>
                        </div>
                        <div>
                            <div class="text-white-50 small">Total Courses</div>
                            <div class="fw-bold text-white"><?= number_format($stats['total_courses'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
                <div class="stat-item p-2 rounded bg-white bg-opacity-10">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-shopping-cart fa-lg text-white"></i>
                        </div>
                        <div>
                            <div class="text-white-50 small">Total Orders</div>
                            <div class="fw-bold text-white"><?= number_format($stats['total_orders'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
                <div class="stat-item p-2 rounded bg-white bg-opacity-10">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <i class="fas fa-rupee-sign fa-lg text-white"></i>
                        </div>
                        <div>
                            <div class="text-white-50 small">Total Revenue</div>
                            <div class="fw-bold text-white"><?= isset($stats['total_revenue']) ? '₹' . number_format($stats['total_revenue'], 2) : '₹0' ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <nav class="nav flex-column mt-2">
            <!-- User Profile Section -->
            <div class="px-3 py-2 mb-3">
                <div class="d-flex align-items-center text-white">
                    <div class="me-3">
                        <i class="fas fa-user-circle fa-2x"></i>
                    </div>
                    <div>
                        <div class="fw-bold"><?= htmlspecialchars(isset($_SESSION['user_name']) && !empty(trim($_SESSION['user_name'])) ? $_SESSION['user_name'] : 'Admin') ?></div>
                        <small class="text-white-50">Administrator</small>
                    </div>
                </div>
            </div>
            
            <div class="px-3 mb-3">
                <a href="<?= SITE_URL ?>" class="btn btn-outline-light btn-sm w-100">
                    <i class="fas fa-globe me-1"></i> View Site
                </a>
            </div>
            
            <hr class="my-1 border-white-10">
            
            <!-- Main Menu -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="index.php">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </a>
            
            <div class="px-3 mt-2 mb-1 text-uppercase small text-white-50 fw-bold">Content</div>
            
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'courses.php' ? 'active' : '' ?>" href="courses.php">
                <i class="fas fa-book me-2"></i>Courses
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'categories.php' ? 'active' : '' ?>" href="categories.php">
                <i class="fas fa-folder me-2"></i>Categories
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'practice-library.php' ? 'active' : '' ?>" href="practice-library.php">
                <i class="fas fa-om me-2"></i>Practice Library
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'exam-vault.php' ? 'active' : '' ?>" href="exam-vault.php">
                <i class="fas fa-file-alt me-2"></i>Exam Vault
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'therapy-hub.php' ? 'active' : '' ?>" href="therapy-hub.php">
                <i class="fas fa-heartbeat me-2"></i>Therapy Hub
            </a>
            
            <div class="px-3 mt-2 mb-1 text-uppercase small text-white-50 fw-bold">Users & Orders</div>
            
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : '' ?>" href="users.php">
                <i class="fas fa-users me-2"></i>Users
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'admin-requests.php' ? 'active' : '' ?>" href="admin-requests.php">
                <i class="fas fa-user-shield me-2"></i>Admin Requests
                <?php 
                // Show pending requests count
                if (isAdmin()) {
                    $db = Database::getInstance()->getConnection();
                    $pendingCount = $db->query("SELECT COUNT(*) FROM admin_requests WHERE status = 'pending'")->fetchColumn();
                    if ($pendingCount > 0) {
                        echo '<span class="badge bg-danger float-end">' . $pendingCount . '</span>';
                    }
                }
                ?>
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'teacher-approvals.php' ? 'active' : '' ?>" href="teacher-approvals.php">
                <i class="fas fa-user-check me-2"></i>Teacher Approvals
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'orders.php' ? 'active' : '' ?>" href="orders.php">
                <i class="fas fa-shopping-cart me-2"></i>Orders
            </a>
            
            <div class="px-3 mt-2 mb-1 text-uppercase small text-white-50 fw-bold">Tools</div>
            
<a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'exam-results.php' ? 'active' : '' ?>" href="exam-results.php">
                <i class="fas fa-clipboard-check me-2"></i>Exam Results
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'visitor-analytics.php' ? 'active' : '' ?>" href="visitor-analytics.php">
                <i class="fas fa-chart-line me-2"></i>Analytics
            </a>
            
            <div class="px-3 mt-2 mb-1 text-uppercase small text-white-50 fw-bold">Settings</div>
            
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'logo-management.php' ? 'active' : '' ?>" href="logo-management.php">
                <i class="fas fa-image me-2"></i>Logo Management
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : '' ?>" href="settings.php">
                <i class="fas fa-cog me-2"></i>Settings
            </a>
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'change-password.php' ? 'active' : '' ?>" href="change-password.php">
                <i class="fas fa-key me-2"></i>Change Password
            </a>
            
            <hr class="my-2 border-white-10">
            
            <a class="nav-link text-danger" href="logout.php">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="admin-content flex-grow-1">
        <!-- Top Navigation Bar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-2">
            <div class="container-fluid px-3">
                <!-- Left side items -->
                <div class="d-flex align-items-center">
                    <!-- Mobile menu toggle (hamburger) -->
                    <button class="btn btn-link text-dark d-lg-none me-2 p-0" type="button" id="mobileMenuToggle">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                    
                    <!-- Logo/Brand -->
                    <a class="navbar-brand me-4 d-none d-md-block" href="index.php">
                        <i class="fas fa-om me-2"></i><?= SITE_NAME ?>
                    </a>
                </div>

                <!-- Center content (can be used for page title or breadcrumbs) -->
                <div class="mx-auto d-none d-md-block">
                    <!-- Add any center content here if needed -->
                </div>
                
                <!-- Right side items -->
                <div class="d-flex align-items-center">
                    <!-- Notifications -->
                    <div class="dropdown me-3">
                        <button class="btn btn-link text-dark position-relative p-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell fa-lg"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                3
                                <span class="visually-hidden">unread notifications</span>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="min-width: 20rem;">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <li><a class="dropdown-item" href="#">New user registered</a></li>
                            <li><a class="dropdown-item" href="#">New order received</a></li>
                            <li><a class="dropdown-item" href="#">System update available</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center" href="#">View all notifications</a></li>
                        </ul>
                    </div>
                    
                    <!-- User Profile Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="position-relative me-2">
                                <i class="fas fa-user-circle fa-2x"></i>
                                <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle">
                                    <span class="visually-hidden">Online</span>
                                </span>
                            </div>
                            <div class="d-none d-md-block">
                                <div class="fw-semibold">
                                    <?= htmlspecialchars(isset($_SESSION['user_name']) && !empty(trim($_SESSION['user_name'])) ? $_SESSION['user_name'] : 'Admin') ?>
                                </div>
                                <small class="text-muted">Administrator</small>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown" style="min-width: 12rem;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle fa-2x me-2"></i>
                                    <div>
                                        <div class="fw-semibold">
                                            <?= htmlspecialchars(isset($_SESSION['user_name']) && !empty(trim($_SESSION['user_name'])) ? $_SESSION['user_name'] : 'Admin') ?>
                                        </div>
                                        <small class="text-muted">Administrator</small>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="dashboard.php">
                                    <i class="fas fa-tachometer-alt me-2 text-muted"></i>Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="../" target="_blank">
                                    <i class="fas fa-external-link-alt me-2 text-muted"></i>View Site
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item py-2 text-danger" href="logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <div class="admin-topbar">
            <div class="d-flex align-items-center justify-content-end w-100">
                <span class="text-muted small d-none d-md-inline">
                    <i class="fas fa-user-circle me-1"></i>
                    <?= htmlspecialchars(isset($_SESSION['user_name']) && !empty(trim($_SESSION['user_name'])) ? $_SESSION['user_name'] : 'Admin') ?>
                </span>
            </div>
        </div>
        
        <!-- Page Content -->
        <div class="admin-main-content">
