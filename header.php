<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo isset($pageTitle) ? h($pageTitle) : APP_NAME; ?></title>
    <meta name="description" content="Hệ thống cổng quản lý khóa học - UMP | Dental CAx Technology">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : generateCsrfToken(); ?>">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>/index.php">
                <i class="fas fa-university me-2"></i><?php echo h(APP_NAME); ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/courses.php">Khóa học</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/dashboard.php">Dashboard</a></li>
                        <?php if (hasRole('ROLE_SUPER_ADMIN') || hasRole('ROLE_FACULTY_DEAN') || hasRole('ROLE_DEPT_HEAD') || hasRole('ROLE_SUBJECT_GROUP_LEAD') || hasRole('ROLE_LECTURER') || hasRole('ROLE_TEACHER')): ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/admin/index.php">Quản trị</a></li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo h($_SESSION['full_name'] ?? 'Người dùng'); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/dashboard.php">Hồ sơ của tôi</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/logout.php">Đăng xuất</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/login.php">Đăng nhập</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-light text-primary" href="<?php echo BASE_URL; ?>/register.php">Đăng ký</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="container mt-3">
            <div class="alert alert-<?php echo $_SESSION['flash_type'] ?? 'info'; ?> alert-dismissible fade show">
                <?php echo h($_SESSION['flash_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
        <?php
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        ?>
    <?php endif; ?>

    <main class="container mt-5 pt-4">
        <div class="row">
            <div class="col-12">
                <?php if (isset($breadcrumb) && is_array($breadcrumb)): ?>
                    <nav style="--bs-breadcrumb-divider: '>';">
                        <ol class="breadcrumb small">
                            <?php foreach ($breadcrumb as $item): ?>
                                <li class="breadcrumb-item<?php echo $item['active'] ? ' active' : ''; ?>">
                                    <?php if ($item['active']): ?>
                                        <?php echo h($item['label']); ?>
                                    <?php else: ?>
                                        <a href="<?php echo h($item['url']); ?>"><?php echo h($item['label']); ?></a>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
