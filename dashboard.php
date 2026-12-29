<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Dashboard cá nhân
// =============================================================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

requireLogin();

$pageTitle = 'Dashboard';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Dashboard', 'url' => BASE_URL . '/dashboard.php', 'active' => true]
];

$db = getDb();
$userId = $_SESSION['user_id'];
$roleCode = $_SESSION['user_role_code'] ?? 'ROLE_GUEST';

// Lấy thông tin người dùng
$userInfo = [
    'id' => $userId,
    'username' => $_SESSION['username'],
    'full_name' => $_SESSION['full_name'],
    'email' => $_SESSION['email'],
    'role_code' => $roleCode,
    'role_name' => $_SESSION['user_role_name'] ?? 'Khách'
];

// Thống kê theo role
$stats = [];
$recentActivities = [];

if (in_array($roleCode, ['ROLE_STUDENT'], true)) {
    // Sinh viên: khóa học đang theo học, điểm, bài tập sắp đến hạn
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM enrollments WHERE user_id = ? AND status = 'active'");
    $stmt->execute([$userId]);
    $stats['my_courses'] = $stmt->fetch()['cnt'];

    $stmt = $db->prepare("
        SELECT c.course_name, c.course_code, cl.class_code, e.status
        FROM enrollments e
        INNER JOIN classes cl ON cl.id = e.class_id
        INNER JOIN courses c ON c.id = cl.course_id
        WHERE e.user_id = ? AND e.status = 'active'
        ORDER BY e.enrolled_at DESC
        LIMIT 5
    ");
    $stmt->execute([$userId]);
    $stats['enrolled_classes'] = $stmt->fetchAll();

    // Điểm trung bình
    $stmt = $db->prepare("
        SELECT AVG(g.points_earned / g.points_max * 100) as avg_grade
        FROM grades g
        INNER JOIN assignment_submissions s ON s.id = g.submission_id
        WHERE s.student_id = ? AND g.status = 'published'
    ");
    $stmt->execute([$userId]);
    $avg = $stmt->fetch();
    $stats['avg_grade'] = $avg['avg_grade'] ? round($avg['avg_grade'], 1) : 0;

} elseif (in_array($roleCode, ['ROLE_LECTURER', 'ROLE_TEACHER', 'ROLE_TA'], true)) {
    // Giảng viên / Giáo viên / Trợ giảng: lớp đang dạy
    $stmt = $db->prepare("
        SELECT COUNT(*) as cnt FROM classes
        WHERE (lecturer_id = ? OR teacher_id = ? OR ta_id = ?) AND status = 'open'
    ");
    $stmt->execute([$userId, $userId, $userId]);
    $stats['teaching_classes'] = $stmt->fetch()['cnt'];

    $stmt = $db->prepare("
        SELECT cl.class_code, c.course_name, c.course_code
        FROM classes cl
        INNER JOIN courses c ON c.id = cl.course_id
        WHERE (cl.lecturer_id = ? OR cl.teacher_id = ? OR cl.ta_id = ?) AND cl.status = 'open'
        ORDER BY cl.created_at DESC
        LIMIT 5
    ");
    $stmt->execute([$userId, $userId, $userId]);
    $stats['my_classes'] = $stmt->fetchAll();

} elseif (in_array($roleCode, ['ROLE_SUPER_ADMIN', 'ROLE_FACULTY_DEAN', 'ROLE_DEPT_HEAD', 'ROLE_SUBJECT_GROUP_LEAD', 'ROLE_UNIVERSITY_GROUP_LEAD', 'ROLE_UNIVERSITY_RECTOR'], true)) {
    // Admin: thống kê tổng thể
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM users WHERE status = 'active'");
    $stmt->execute();
    $stats['total_users'] = $stmt->fetch()['cnt'];

    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM courses WHERE status = 'active'");
    $stmt->execute();
    $stats['total_courses'] = $stmt->fetch()['cnt'];

    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM classes WHERE status = 'open'");
    $stmt->execute();
    $stats['total_classes'] = $stmt->fetch()['cnt'];

    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM enrollments WHERE status = 'active'");
    $stmt->execute();
    $stats['total_enrollments'] = $stmt->fetch()['cnt'];
}

// Hoạt động gần đây
$stmt = $db->prepare("
    SELECT action, entity_type, entity_id, details, created_at
    FROM activity_logs
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 10
");
$stmt->execute([$userId]);
$recentActivities = $stmt->fetchAll();

include __DIR__ . '/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Dashboard</h2>
        <p class="text-muted">Chào mừng, <?php echo h($userInfo['full_name']); ?> (<?php echo h($userInfo['role_name']); ?>)</p>
    </div>
</div>

<!-- Thống kê -->
<div class="row mb-4">
    <?php if (!empty($stats)): ?>
        <?php foreach ($stats as $key => $value): ?>
            <?php if (is_array($value)): continue; ?>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-light shadow-sm">
                    <div class="card-body">
                        <h3 class="text-primary mb-1"><?php echo h($value); ?></h3>
                        <p class="card-text small text-muted"><?php echo h(ucfirst(str_replace('_', ' ', $key))); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="row">
    <!-- Danh sách khóa học / lớp học -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <?php echo in_array($roleCode, ['ROLE_STUDENT'], true) ? 'Khóa học của tôi' : (in_array($roleCode, ['ROLE_LECTURER', 'ROLE_TEACHER', 'ROLE_TA'], true) ? 'Lớp học của tôi' : 'Hoạt động hệ thống'); ?>
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($stats['enrolled_classes']) || !empty($stats['my_classes'])): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Mã</th>
                                    <th>Tên</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($stats['enrolled_classes'] ?? $stats['my_classes'] ?? []) as $item): ?>
                                    <tr>
                                        <td><code><?php echo h($item['class_code'] ?? $item['course_code']); ?></code></td>
                                        <td><?php echo h($item['course_name']); ?></td>
                                        <td><span class="badge bg-success"><?php echo $item['status'] === 'active' ? 'Đang học' : 'Đang dạy'; ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                        <p>Chưa có dữ liệu.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Hoạt động gần đây -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Hoạt động gần đây</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentActivities)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentActivities as $activity): ?>
                            <div class="list-group-item py-2">
                                <div class="d-flex w-100 justify-content-between align-items-start">
                                    <h6 class="mb-1 text-dark small"><?php echo h(ucfirst(str_replace('_', ' ', $activity['action']))); ?></h6>
                                    <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($activity['created_at'])); ?></small>
                                </div>
                                <p class="mb-1 small text-muted"><?php echo h($activity['details'] ?? ''); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có hoạt động nào.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
