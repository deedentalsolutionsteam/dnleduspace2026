<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Danh sách khóa học
// =============================================================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$pageTitle = 'Danh sách khóa học';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Khóa học', 'url' => BASE_URL . '/courses.php', 'active' => true]
];

$search = $_GET['search'] ?? '';
$page = (int)($_GET['page'] ?? 1);
$perPage = 12;

$courses = getCourses($perPage, ($page - 1) * $perPage, $search);

// Tính tổng số cho phân trang
$db = getDb();
$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM courses WHERE status = 'active'" . ($search ? " AND (course_name LIKE ? OR course_code LIKE ?)" : ""));
$params = $search ? ["%$search%", "%$search%"] : [];
$stmt->execute($params);
$totalCourses = $stmt->fetch()['cnt'];
$pagination = paginate($totalCourses, $page, $perPage);

include __DIR__ . '/header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>Danh sách khóa học</h2>
        <?php if (isLoggedIn() && (hasRole('ROLE_SUPER_ADMIN') || hasRole('ROLE_FACULTY_DEAN') || hasRole('ROLE_DEPT_HEAD') || hasRole('ROLE_SUBJECT_GROUP_LEAD') || hasRole('ROLE_LECTURER'))): ?>
            <a href="<?php echo BASE_URL; ?>/admin/courses.php" class="btn btn-primary float-end">Quản trị khóa học</a>
        <?php endif; ?>
    </div>
</div>

<!-- Tìm kiếm -->
<form method="GET" action="" class="row g-2 mb-4">
    <div class="col-md-9">
        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo mã hoặc tên khóa học..." value="<?php echo h($search); ?>">
    </div>
    <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1"></i>Tìm kiếm</button>
    </div>
</form>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
    <?php if (!empty($courses)): ?>
        <?php foreach ($courses as $course): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo h($course['course_code']); ?> - <?php echo h($course['course_name']); ?></h5>
                        <p class="card-text text-muted small"><?php echo h($course['description'] ?? 'Không có mô tả.'); ?></p>
                        <div class="d-flex justify-content-between align-items-start mt-3">
                            <span class="badge bg-secondary"><?php echo h($course['subject_group_name'] ?? 'Chưa phân loại'); ?></span>
                            <span class="badge bg-info"><?php echo h($course['credits']); ?> TC</span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <a href="<?php echo BASE_URL; ?>/course_detail.php?id=<?php echo $course['id']; ?>" class="btn btn-outline-primary w-100">Xem chi tiết</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">Không tìm thấy khóa học nào.</div>
        </div>
    <?php endif; ?>
</div>

<!-- Phân trang -->
<?php if ($pagination['totalPages'] > 1): ?>
<nav aria-label="Phân trang">
    <ul class="pagination justify-content-center mt-4">
        <li class="page-item <?php echo !$pagination['hasPrev'] ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?php echo $pagination['page'] - 1; ?>&search=<?php echo urlencode($search); ?>">Trang trước</a>
        </li>
        <li class="page-item"><span class="page-link">Trang <?php echo $pagination['page']; ?> / <?php echo $pagination['totalPages']; ?></span></li>
        <li class="page-item <?php echo !$pagination['hasNext'] ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?php echo $pagination['page'] + 1; ?>&search=<?php echo urlencode($search); ?>">Trang sau</a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
