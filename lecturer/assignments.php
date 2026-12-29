<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Quản lý bài tập (giảng viên)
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

$pageTitle = 'Quản lý bài tập';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Khóa học của tôi', 'url' => BASE_URL . '/lecturer/my_courses.php', 'active' => false],
    ['label' => 'Bài tập', 'url' => BASE_URL . '/lecturer/assignments.php?class_id=' . $classId, 'active' => true]
];

$db = getDb();

// Lấy loại bài tập
$stmt = $db->prepare("SELECT * FROM assignment_types ORDER BY type_name");
$stmt->execute();
$assignmentTypes = $stmt->fetchAll();

// Lấy bài tập
$assignments = getAssignments($classId);

// Modules
$modules = getCourseModules($classId);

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
            <h2>Quản lý bài tập - <?php echo h($class['class_code']); ?></h2>
            <a href="<?php echo BASE_URL; ?>/lecturer/course_manage.php?class_id=<?php echo $classId; ?>" class="btn btn-outline-secondary">Quay lại lớp</a>
        </div>
    </div>
</div>

<!-- Thêm bài tập -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Tạo bài tập mới</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="assignments_add.php" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <input type="hidden" name="class_id" value="<?php echo $classId; ?>">
            <div class="col-md-4">
                <label class="form-label">Tiêu đề</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Loại bài tập</label>
                <select name="assignment_type_id" class="form-select" required>
                    <?php foreach ($assignmentTypes as $type): ?>
                        <option value="<?php echo $type['id']; ?>"><?php echo h($type['type_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Điểm tối đa</label>
                <input type="number" name="max_points" class="form-control" value="100" min="0" step="0.01">
            </div>
            <div class="col-md-6">
                <label class="form-label">Hạn nộp</label>
                <input type="datetime-local" name="due_date" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Module</label>
                <select name="module_id" class="form-select">
                    <option value="">Không có module</option>
                    <?php foreach ($modules as $module): ?>
                        <option value="<?php echo $module['id']; ?>"><?php echo h($module['title']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Tạo bài tập</button>
            </div>
        </form>
    </div>
</div>

<!-- Danh sách bài tập -->
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Danh sách bài tập</h5>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($assignments)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tiêu đề</th>
                            <th>Loại</th>
                            <th>Điểm tối đa</th>
                            <th>Hạn nộp</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($assignments as $a): ?>
                            <tr>
                                <td><?php echo h($a['title']); ?></td>
                                <td><span class="badge bg-light text-dark"><?php echo h($a['type_name']); ?></span></td>
                                <td><?php echo number_format($a['max_points'], 0, ',', '.'); ?></td>
                                <td><?php echo $a['due_date'] ? date('d/m/Y H:i', strtotime($a['due_date'])) : '-'; ?></td>
                                <td><span class="badge bg-<?php echo $a['status'] === 'published' ? 'success' : ($a['status'] === 'draft' ? 'warning' : 'danger'); ?>">
                                    <?php echo $a['status'] === 'published' ? 'Đã công bố' : ($a['status'] === 'draft' ? 'Bản nháp' : 'Đã đóng'); ?>
                                </span></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4 text-muted">
                <i class="fas fa-tasks fa-3x mb-3 opacity-50"></i>
                <p>Chưa có bài tập nào.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
