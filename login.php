<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Đăng nhập
// =============================================================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$pageTitle = 'Đăng nhập';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Đăng nhập', 'url' => BASE_URL . '/login.php', 'active' => true]
];

// Nếu đã đăng nhập, chuyển hướng
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameOrEmail = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Kiểm tra CSRF
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token bảo mật không hợp lệ. Vui lòng thử lại.';
    } else {
        $result = loginUser($usernameOrEmail, $password);
        if ($result['success']) {
            $redirect = $_POST['redirect'] ?? BASE_URL . '/dashboard.php';
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = $result['message'];
            writeLog('FAILED_LOGIN', 'users', null, 'Đăng nhập thất bại: ' . $error);
        }
    }
}

include __DIR__ . '/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="fas fa-sign-in-alt fa-3x text-primary mb-3"></i>
                    <h2 class="card-title">Đăng nhập</h2>
                    <p class="text-muted">Chào mừng bạn quay trở lại</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo h($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <input type="hidden" name="redirect" value="<?php echo h($_GET['redirect'] ?? BASE_URL . '/dashboard.php'); ?>">

                    <div class="mb-3">
                        <label class="form-label">Tên đăng nhập hoặc Email</label>
                        <input type="text" name="username" class="form-control" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Đăng nhập</button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <p class="small">Chưa có tài khoản? <a href="<?php echo BASE_URL; ?>/register.php">Đăng ký ngay</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
