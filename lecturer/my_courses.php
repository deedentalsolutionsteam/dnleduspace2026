<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Khóa học giảng viên dạy
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_LECTURER', 'ROLE_TEACHER', 'ROLE_TA', 'ROLE_PROFESSOR', 'ROLE_SUPER_ADMIN', 'ROLE_FACULTY_DEAN', 'ROLE_DEPT_HEAD', 'ROLE_SUBJECT_GROUP_LEAD']);

$pageTitle = 'Khóa học của tôi';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Khóa học của tôi', 'url' => BASE_URL . '/lecturer/my_courses.php', 'active' => true]
];

$db = getDb();
$userId = $_SESSION['user_id'];

// Lấy các lớp giảng viên dạy
$stmt = $db->prepare("
    SELECT cl.*, c.course_code, c.course_name, c.course_level, c.credits,
           sg.name as subject_group_name
    FROM classes cl
    INNER JOIN courses c ON c.id = cl.course_id
    LEFT JOIN subject_groups sg ON sg.id = c.subject_group_id
    WHERE (cl.lecturer_id = ? OR cl.teacher_id = ? OR cl.ta_id = ?) AND cl.status = 'open'
    ORDER BY cl.created_at DESC
");
$stmt->execute([$userId, $userId, $userId]);
$myClasses = $stmt->fetchAll();

include __DIR__ . '/../header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>Khóa học của tôi</h2>
        <p class="text-muted">Quản lý các lớp học bạn đang giảng dạy hoặc hỗ trợ.</p>
        <a href="<?php echo BASE_URL; ?>/admin/courses.php" class="btn btn-primary float-end">Quản trị khóa học</a>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
    <?php if (!empty($myClasses)): ?>
        <?php foreach ($myClasses as $cl): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-1"><?php echo h($cl['course_code']); ?> - <?php echo h($cl['course_name']); ?></h5>
                            <span class="badge bg-info"><?php echo h($cl['class_code']); ?></span>
                        </div>
                        <p class="card-text text-muted small">
                            <?php echo h($cl['subject_group_name'] ?? 'Chưa phân loại'); ?> • <?php echo h($cl['credits']); ?> TC
                        </p>
                        <div class="d-grid gap-2">
                            <a href="<?php echo BASE_URL; ?>/course_detail.php?id=<?php echo $cl['course_id']; ?>" class="btn btn-outline-primary btn-sm">Xem chi tiết</a>
                            <a href="#" class="btn btn-primary btn-sm">Quản lý lớp</a>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <small class="text-muted">
                            <i class="fas fa-users me-1"></i>
                            Sinh viên: <span id="student-count-<?php echo $cl['id']; ?>">...</span>
                        </small>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">Bạn chưa giảng dạy lớp nào.</div>
        </div>
    <?php endif; ?>
</div>

<script>
    // Load student count for each class
    <?php foreach ($myClasses as $cl): ?>
        fetch('<?php echo BASE_URL; ?>/ajax/get_class_students.php?class_id=<?php echo $cl['id']; ?>')
            .then(r => r.json())
            .then(data => {
                document.getElementById('student-count-<?php echo $cl['id']; ?>').textContent = data.count || 0;
            });
    <?php endforeach; ?>
</script>

<?php include __DIR__ . '/../footer.php'; ?>
