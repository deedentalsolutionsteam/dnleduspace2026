<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Quản trị khóa học (Admin)
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_SUPER_ADMIN', 'ROLE_FACULTY_DEAN', 'ROLE_DEPT_HEAD', 'ROLE_SUBJECT_GROUP_LEAD', 'ROLE_LECTURER']);

$pageTitle = 'Quản trị khóa học';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Quản trị', 'url' => BASE_URL . '/admin/index.php', 'active' => false],
    ['label' => 'Khóa học', 'url' => BASE_URL . '/admin/courses.php', 'active' => true]
];

$db = getDb();

// Lấy danh sách khóa học
$stmt = $db->prepare("
    SELECT c.*, sg.name as subject_group_name, u.full_name as creator_name
    FROM courses c
    LEFT JOIN subject_groups sg ON sg.id = c.subject_group_id
    LEFT JOIN users u ON u.id = c.created_by
    WHERE c.status != 'deleted'
    ORDER BY c.created_at DESC
");
$stmt->execute();
$courses = $stmt->fetchAll();

// Lấy danh sách nhóm chuyên môn
$stmt = $db->prepare("SELECT * FROM subject_groups WHERE status = 'active' ORDER BY name");
$stmt->execute();
$subjectGroups = $stmt->fetchAll();

// Xử lý tạo khóa học
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token bảo mật không hợp lệ.';
    } else {
        $result = createCourse([
            'subject_group_id' => (int)($_POST['subject_group_id'] ?? 0),
            'course_code' => trim($_POST['course_code'] ?? ''),
            'course_name' => trim($_POST['course_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'credits' => (int)($_POST['credits'] ?? 3),
            'course_level' => $_POST['course_level'] ?? 'core'
        ]);
        if ($result) {
            writeLog('CREATE_COURSE', 'courses', $result, 'Tạo khóa học mới');
            header('Location: ' . BASE_URL . '/admin/courses.php?msg=created');
            exit;
        } else {
            $error = 'Không thể tạo khóa học.';
        }
    }
}

include __DIR__ . '/../header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>Quản trị khóa học</h2>
        <p class="text-muted">Quản lý danh sách môn học / khóa học trong hệ thống.</p>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo h($error); ?></div>
<?php endif; ?>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'created'): ?>
    <div class="alert alert-success">Đã tạo khóa học thành công.</div>
<?php endif; ?>

<!-- Thêm khóa học mới -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Thêm khóa học mới</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <input type="hidden" name="action" value="create">
            <div class="col-md-4">
                <label class="form-label">Mã môn học</label>
                <input type="text" name="course_code" class="form-control" required placeholder="Ví dụ: CAx101">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tên môn học</label>
                <input type="text" name="course_name" class="form-control" required placeholder="Ví dụ: CAx Cơ bản">
            </div>
            <div class="col-md-2">
                <label class="form-label">Tín chỉ</label>
                <input type="number" name="credits" class="form-control" value="3" min="1">
            </div>
            <div class="col-md-4">
                <label class="form-label">Nhóm chuyên môn</label>
                <select name="subject_group_id" class="form-select">
                    <option value="">Chọn nhóm (tùy chọn)</option>
                    <?php foreach ($subjectGroups as $sg): ?>
                        <option value="<?php echo $sg['id']; ?>"><?php echo h($sg['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cấp độ</label>
                <select name="course_level" class="form-select">
                    <option value="foundation">Nền tảng</option>
                    <option value="core" selected>Cốt lõi</option>
                    <option value="advanced">Nâng cao</option>
                    <option value="capstone">Kết thúc</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Mô tả môn học..."></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Thêm khóa học</button>
            </div>
        </form>
    </div>
</div>

<!-- Danh sách khóa học -->
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Danh sách khóa học</h5>
        <span class="badge bg-primary"><?php echo count($courses); ?> khóa học</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên môn học</th>
                        <th>Nhóm chuyên môn</th>
                        <th>TC</th>
                        <th>Cấp độ</th>
                        <th>Trạng thái</th>
                        <th>Người tạo</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><code><?php echo h($course['course_code']); ?></code></td>
                            <td><?php echo h($course['course_name']); ?></td>
                            <td><?php echo h($course['subject_group_name'] ?? 'Chưa phân loại'); ?></td>
                            <td><?php echo $course['credits']; ?></td>
                            <td><span class="badge bg-light text-dark"><?php echo h($course['course_level']); ?></span></td>
                            <td>
                                <span class="badge bg-<?php echo $course['status'] === 'active' ? 'success' : ($course['status'] === 'archived' ? 'secondary' : 'danger'); ?>">
                                    <?php echo $course['status'] === 'active' ? 'Hoạt động' : ($course['status'] === 'archived' ? 'Lưu trữ' : 'Đã xóa'); ?>
                                </span>
                            </td>
                            <td><?php echo h($course['creator_name'] ?? '-'); ?></td>
                            <td>
                                <a href="<?php echo BASE_URL; ?>/course_detail.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                                <a href="#" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></a>
                                <a href="#" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
