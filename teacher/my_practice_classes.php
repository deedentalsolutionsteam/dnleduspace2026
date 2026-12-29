<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Lớp thực hành (giáo viên)
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_TEACHER', 'ROLE_LECTURER', 'ROLE_TA', 'ROLE_PROFESSOR', 'ROLE_SUPER_ADMIN']);

$pageTitle = 'Lớp thực hành của tôi';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Lớp thực hành', 'url' => BASE_URL . '/teacher/my_practice_classes.php', 'active' => true]
];

$db = getDb();
$userId = $_SESSION['user_id'];

$stmt = $db->prepare("
    SELECT cl.*, c.course_code, c.course_name
    FROM classes cl
    INNER JOIN courses c ON c.id = cl.course_id
    WHERE (cl.teacher_id = ? OR cl.lecturer_id = ? OR cl.ta_id = ?) AND cl.group_type IN ('practice', 'internship') AND cl.status = 'open'
    ORDER BY cl.created_at DESC
");
$stmt->execute([$userId, $userId, $userId]);
$myClasses = $stmt->fetchAll();

include __DIR__ . '/../header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>Lớp thực hành của tôi</h2>
        <p class="text-muted">Quản lý các lớp thực hành, thực tập thực địa, internship.</p>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php if (!empty($myClasses)): ?>
        <?php foreach ($myClasses as $cl): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-1"><?php echo h($cl['course_code']); ?> - <?php echo h($cl['course_name']); ?></h5>
                        <p class="card-text text-muted small">
                            Lớp: <?php echo h($cl['class_code']); ?> • 
                            Loại: <?php echo h(ucfirst($cl['group_type'])); ?>
                        </p>
                        <div class="d-grid gap-2">
                            <a href="#" class="btn btn-outline-primary btn-sm">Quản lý thực hành</a>
                            <a href="#" class="btn btn-primary btn-sm">Nhập điểm thực hành</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">Bạn chưa giảng dạy lớp thực hành nào.</div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
