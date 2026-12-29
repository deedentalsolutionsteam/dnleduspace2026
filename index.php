<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Trang chủ công khai
// =============================================================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$pageTitle = 'Trang chủ';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => true]
];

// Lấy danh sách khóa học nổi bật
$featuredCourses = getCourses(6, 0);

// Lấy thống kê tổng quan (nếu đã đăng nhập)
$stats = [];
if (isLoggedIn()) {
    $db = getDb();
    $userId = $_SESSION['user_id'];
    
    // Số khóa học đang theo học
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM enrollments WHERE user_id = ? AND status = 'active'");
    $stmt->execute([$userId]);
    $stats['enrolled'] = $stmt->fetch()['cnt'];
    
    // Số lớp đang dạy
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM classes WHERE lecturer_id = ? AND status = 'open'");
    $stmt->execute([$userId]);
    $stats['teaching'] = $stmt->fetch()['cnt'];
}

include __DIR__ . '/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h2 class="card-title mb-2"><?php echo h(APP_NAME); ?></h2>
                        <p class="card-text mb-3">Hệ thống cổng quản lý khóa học cho môn UMP | Dental CAx Technology (Phương án A). Tích hợp LMS, CMS, quản trị chương trình đào tạo đa cấp và học liệu bên ngoài.</p>
                        <?php if (!isLoggedIn()): ?>
                            <a href="<?php echo BASE_URL; ?>/register.php" class="btn btn-light btn-lg">Đăng ký miễn phí</a>
                            <a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-outline-light btn-lg">Đăng nhập</a>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>/courses.php" class="btn btn-light btn-lg">Xem khóa học</a>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <i class="fas fa-graduation-cap fa-5x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (isLoggedIn() && !empty($stats)): ?>
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center bg-light">
            <div class="card-body">
                <i class="fas fa-book-open fa-2x text-primary mb-2"></i>
                <h5 class="card-title"><?php echo $stats['enrolled']; ?></h5>
                <p class="card-text small text-muted">Khóa học đang theo học</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center bg-light">
            <div class="card-body">
                <i class="fas fa-chalkboard-teacher fa-2x text-success mb-2"></i>
                <h5 class="card-title"><?php echo $stats['teaching']; ?></h5>
                <p class="card-text small text-muted">Lớp đang dạy</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Danh sách khóa học nổi bật -->
<h3 class="mb-3">Khóa học nổi bật</h3>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
    <?php if (!empty($featuredCourses)): ?>
        <?php foreach ($featuredCourses as $course): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo h($course['course_code']); ?> - <?php echo h($course['course_name']); ?></h5>
                        <p class="card-text text-muted small"><?php echo h($course['description'] ?? 'Không có mô tả.'); ?></p>
                        <a href="<?php echo BASE_URL; ?>/course_detail.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <span class="badge bg-secondary"><?php echo h($course['subject_group_name'] ?? 'Chưa phân loại'); ?></span>
                        <span class="badge bg-info float-end"><?php echo h($course['credits']); ?> TC</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">Chưa có khóa học nào được công bố.</div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>
