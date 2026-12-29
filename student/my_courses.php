<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Khóa học sinh viên theo học
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_STUDENT', 'ROLE_LECTURER', 'ROLE_TEACHER', 'ROLE_TA', 'ROLE_PROFESSOR', 'ROLE_SUPER_ADMIN']);

$pageTitle = 'Khóa học của tôi';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Khóa học của tôi', 'url' => BASE_URL . '/student/my_courses.php', 'active' => true]
];

$db = getDb();
$userId = $_SESSION['user_id'];

$stmt = $db->prepare("
    SELECT cl.*, c.course_code, c.course_name, c.course_level, c.credits,
           sg.name as subject_group_name, e.enrolled_at, e.status as enrollment_status
    FROM enrollments e
    INNER JOIN classes cl ON cl.id = e.class_id
    INNER JOIN courses c ON c.id = cl.course_id
    LEFT JOIN subject_groups sg ON sg.id = c.subject_group_id
    WHERE e.user_id = ? AND e.status = 'active'
    ORDER BY e.enrolled_at DESC
");
$stmt->execute([$userId]);
$myClasses = $stmt->fetchAll();

include __DIR__ . '/../header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>Khóa học của tôi</h2>
        <p class="text-muted">Danh sách các khóa học bạn đang theo học.</p>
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
                            <span class="badge bg-success">Đang học</span>
                        </div>
                        <p class="card-text text-muted small">
                            Lớp: <?php echo h($cl['class_code']); ?> • <?php echo h($cl['credits']); ?> TC
                        </p>
                        <div class="d-grid gap-2">
                            <a href="<?php echo BASE_URL; ?>/course_detail.php?id=<?php echo $cl['course_id']; ?>" class="btn btn-outline-primary btn-sm">Xem chi tiết</a>
                            <a href="#" class="btn btn-primary btn-sm">Vào lớp học</a>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            Đăng ký: <?php echo date('d/m/Y', strtotime($cl['enrolled_at'])); ?>
                        </small>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">Bạn chưa đăng ký khóa học nào.</div>
            <a href="<?php echo BASE_URL; ?>/courses.php" class="btn btn-primary">Xem danh sách khóa học</a>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
