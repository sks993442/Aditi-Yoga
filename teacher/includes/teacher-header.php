<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Teacher Panel - ' . SITE_NAME ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/teacher.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .teacher-sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #6366f1 0%, #9f7aea 100%);
            color: white;
            position: fixed;
            width: 250px;
            z-index: 1000;
        }

        .teacher-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
        }

        .teacher-sidebar .nav-link:hover,
        .teacher-sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
        }

        .teacher-main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .teacher-topbar {
            background: white;
            border-bottom: 1px solid #e9ecef;
            padding: 1rem;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="teacher-sidebar">
    <div class="p-4">
        <h4 class="mb-4">
            <i class="fas fa-chalkboard-teacher me-2"></i>
            Teacher Panel
        </h4>

        <nav class="nav flex-column">
            <a class="nav-link mb-2 <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="index.php">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </a>
            <a class="nav-link mb-2 <?= basename($_SERVER['PHP_SELF']) === 'courses.php' ? 'active' : '' ?>" href="courses.php">
                <i class="fas fa-book me-2"></i>My Courses
            </a>
            <a class="nav-link mb-2 <?= basename($_SERVER['PHP_SELF']) === 'students.php' ? 'active' : '' ?>" href="students.php">
                <i class="fas fa-users me-2"></i>My Students
            </a>
            <a class="nav-link mb-2 <?= basename($_SERVER['PHP_SELF']) === 'reviews.php' ? 'active' : '' ?>" href="reviews.php">
                <i class="fas fa-star me-2"></i>Reviews
            </a>
            <a class="nav-link mb-2 <?= basename($_SERVER['PHP_SELF']) === 'earnings.php' ? 'active' : '' ?>" href="earnings.php">
                <i class="fas fa-dollar-sign me-2"></i>Earnings
            </a>

            <hr class="my-3 border-white-50">

            <a class="nav-link mb-2 <?= basename($_SERVER['PHP_SELF']) === 'change-password.php' ? 'active' : '' ?>" href="change-password.php">
                <i class="fas fa-key me-2"></i>Change Password
            </a>
            <a class="nav-link" href="<?= SITE_URL ?>">
                <i class="fas fa-globe me-2"></i>View Site
            </a>
            <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </nav>
    </div>
</div>

<!-- Main Content -->
<div class="teacher-main">
    <!-- Top Navigation Bar -->
    <div class="teacher-topbar">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <button class="btn btn-link text-decoration-none p-0 me-3 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#teacherSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="text-muted small">
                    <i class="fas fa-user-circle me-1"></i>
                    <?= htmlspecialchars($_SESSION['user_name'] ?? 'Teacher') ?>
                </span>
            </div>
            <div class="d-flex gap-2">
                <a href="change-password.php" class="btn btn-sm btn-outline-secondary" title="Change Password">
                    <i class="fas fa-key"></i>
                </a>
                <a href="logout.php" class="btn btn-sm btn-danger" title="Logout">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div class="container-fluid p-4">
