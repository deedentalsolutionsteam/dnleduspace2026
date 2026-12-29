<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Quản lý chi tiết khóa học (giảng viên)
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_LECTURER', 'ROLE_TEACHER', 'ROLE_TA', 'ROLE_PROFESSOR']);

$classId = (int)($_GET['class_id'] ?? 0);
if (!$classId) {
    header('Location: ' . BASE_URL . '/lecturer/my_courses.php');
    exit;
}

$class = getClassById($classId);
if (!$class) {
    header('Location: ' . BASE_URL . '/lecturer/my_courses.php?error=class_not_found');
    exit;
}

// Kiểm tra quyền quản lý lớp
$userId = $_SESSION['user_id'];
if ($class['lecturer_id'] != $userId && $class['teacher_id'] != $userId && $class['ta_id'] != $userId && !hasRole('ROLE_SUPER_ADMIN')) {
    http_response_code(403);
    die("Bạn không có quyền quản lý lớp này.");
}

$pageTitle = 'Quản lý lớp: ' . $class['class_code'];
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Khóa học của tôi', 'url' => BASE_URL . '/lecturer/my_courses.php', 'active' => false],
    ['label' => 'Quản lý lớp', 'url' => BASE_URL . '/lecturer/course_manage.php?class_id=' . $classId, 'active' => true]
];

// Modules
$modules = getCourseModules($classId);

// Students
$students = getClassStudents($classId);

// Announcements
$announcements = getAnnouncements($classId, 10);

// Xử lý tạo module
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_module') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token bảo mật không hợp lệ.';
    } else {
        $moduleId = createModule([
            'class_id' => $classId,
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'module_order' => (int)($_POST['module_order'] ?? 0)
        ]);
        writeLog('CREATE_MODULE', 'course_modules', $moduleId, 'Tạo module mới');
        header('Location: ' . BASE_URL . '/lecturer/course_manage.php?class_id=' . $classId . '&msg=module_created');
        exit;
    }
}

include __DIR__ . '/../header.php';
?>

<div class="row mb-3">
    <div class="col-12">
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

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Quản lý lớp: <?php echo h($class['class_code']); ?></h2>
            <a href="<?php echo BASE_URL; ?>/course_detail.php?id=<?php echo $class['course_id']; ?>" class="btn btn-outline-primary">Xem khóa học</a>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><span class="badge bg-secondary">Mã môn: <?php echo h($class['course_code']); ?></span></div>
            <div class="col-md-3"><span class="badge bg-info">Tên môn: <?php echo h($class['course_name']); ?></span></div>
            <div class="col-md-3"><span class="badge bg-success">Giảng viên: <?php echo h($_SESSION['full_name']); ?></span></div>
            <div class="col-md-3"><span class="badge bg-warning text-dark">Sinh viên: <?php echo count($students); ?></span></div>
        </div>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo h($error); ?></div>
<?php endif; ?>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'module_created'): ?>
    <div class="alert alert-success">Đã tạo module thành công.</div>
<?php endif; ?>

<div class="row">
    <!-- Quản lý modules -->
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Chương / Tuần học</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createModuleModal">
                    <i class="fas fa-plus me-1"></i>Thêm module
                </button>
            </div>
            <div class="card-body">
                <?php if (!empty($modules)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($modules as $module): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?php echo h($module['title']); ?></h6>
                                        <small class="text-muted">Thứ tự: <?php echo $module['module_order']; ?></small>
                                    </div>
                                    <a href="#" class="btn btn-sm btn-outline-primary">Quản lý bài giảng</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-folder-open fa-3x mb-3 opacity-50"></i>
                        <p>Chưa có module nào.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Thông báo & Sinh viên -->
    <div class="col-lg-4">
        <!-- Thông báo -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Thông báo gần đây</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($announcements)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($announcements, 0, 5) as $ann): ?>
                            <div class="list-group-item small">
                                <h6 class="mb-1"><?php echo h($ann['title']); ?></h6>
                                <p class="mb-1 small text-muted"><?php echo nl2br(h(substr($ann['content'], 0, 100))); ?>...</p>
                                <small class="text-muted"><?php echo h($ann['author_name']); ?> • <?php echo date('d/m/Y', strtotime($ann['created_at'])); ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có thông báo.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sinh viên -->
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Danh sách sinh viên</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($students)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($students as $student): ?>
                            <div class="list-group-item small d-flex justify-content-between align-items-center">
                                <span><?php echo h($student['full_name']); ?></span>
                                <span class="badge bg-success">Đang học</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có sinh viên đăng ký.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal tạo module -->
<div class="modal fade" id="createModuleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm module mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <input type="hidden" name="action" value="create_module">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tên module</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Thứ tự</label>
                        <input type="number" name="module_order" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
