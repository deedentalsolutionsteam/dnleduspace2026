<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Dashboard Quản trị
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_SUPER_ADMIN', 'ROLE_FACULTY_DEAN', 'ROLE_DEPT_HEAD', 'ROLE_SUBJECT_GROUP_LEAD', 'ROLE_UNIVERSITY_GROUP_LEAD', 'ROLE_UNIVERSITY_RECTOR']);

$pageTitle = 'Dashboard Quản trị';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Dashboard Quản trị', 'url' => BASE_URL . '/admin/index.php', 'active' => true]
];

$db = getDb();

// Thống kê tổng thể
$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM users WHERE status = 'active'");
$stmt->execute();
$totalUsers = $stmt->fetch()['cnt'];

$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM courses WHERE status = 'active'");
$stmt->execute();
$totalCourses = $stmt->fetch()['cnt'];

$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM classes WHERE status = 'open'");
$stmt->execute();
$totalClasses = $stmt->fetch()['cnt'];

$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM enrollments WHERE status = 'active'");
$stmt->execute();
$totalEnrollments = $stmt->fetch()['cnt'];

$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM activity_logs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$stmt->execute();
$recentLogs = $stmt->fetch()['cnt'];

// Hoạt động gần đây
$stmt = $db->prepare("
    SELECT al.*, u.full_name as user_name
    FROM activity_logs al
    LEFT JOIN users u ON u.id = al.user_id
    ORDER BY al.created_at DESC
    LIMIT 10
");
$stmt->execute();
$recentActivities = $stmt->fetchAll();

// Users gần đây
$stmt = $db->prepare("
    SELECT u.id, u.username, u.full_name, u.email, u.created_at, r.role_name
    FROM users u
    LEFT JOIN user_roles ur ON ur.user_id = u.id AND ur.status = 'active'
    LEFT JOIN roles r ON r.id = ur.role_id
    WHERE u.status = 'active'
    ORDER BY u.created_at DESC
    LIMIT 5
");
$stmt->execute();
$recentUsers = $stmt->fetchAll();

include __DIR__ . '/../header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Dashboard Quản trị</h2>
        <p class="text-muted">Tổng quan hệ thống UMP | Dental CAx Technology</p>
    </div>
</div>

<!-- Thống kê -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-center bg-primary text-white shadow-sm">
            <div class="card-body">
                <i class="fas fa-users fa-2x mb-2 opacity-75"></i>
                <h3><?php echo $totalUsers; ?></h3>
                <p class="mb-0 small">Người dùng</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center bg-success text-white shadow-sm">
            <div class="card-body">
                <i class="fas fa-book fa-2x mb-2 opacity-75"></i>
                <h3><?php echo $totalCourses; ?></h3>
                <p class="mb-0 small">Khóa học</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center bg-info text-white shadow-sm">
            <div class="card-body">
                <i class="fas fa-chalkboard-teacher fa-2x mb-2 opacity-75"></i>
                <h3><?php echo $totalClasses; ?></h3>
                <p class="mb-0 small">Lớp học</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center bg-warning text-white shadow-sm">
            <div class="card-body">
                <i class="fas fa-user-graduate fa-2x mb-2 opacity-75"></i>
                <h3><?php echo $totalEnrollments; ?></h3>
                <p class="mb-0 small">Đăng ký học</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Hoạt động gần đây -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Hoạt động gần đây (7 ngày)</h5>
                <span class="badge bg-primary"><?php echo $recentLogs; ?> hoạt động</span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentActivities)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Thời gian</th>
                                    <th>Người dùng</th>
                                    <th>Hành động</th>
                                    <th>Đối tượng</th>
                                    <th>Chi tiết</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentActivities as $activity): ?>
                                    <tr>
                                        <td><small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($activity['created_at'])); ?></small></td>
                                        <td><?php echo h($activity['user_name'] ?? 'Hệ thống'); ?></td>
                                        <td><span class="badge bg-info"><?php echo h(ucfirst(str_replace('_', ' ', $activity['action']))); ?></span></td>
                                        <td><small><?php echo h($activity['entity_type'] ?? '-'); ?></small></td>
                                        <td><small class="text-truncate-2" style="max-width: 200px;"><?php echo h($activity['details'] ?? '-'); ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                        <p>Chưa có hoạt động nào trong 7 ngày qua.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Người dùng mới -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Người dùng mới</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentUsers)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentUsers as $user): ?>
                            <div class="list-group-item py-2">
                                <div class="d-flex w-100 justify-content-between align-items-start">
                                    <h6 class="mb-1 text-dark small"><?php echo h($user['full_name']); ?></h6>
                                    <small class="text-muted"><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></small>
                                </div>
                                <p class="mb-1 small text-muted"><?php echo h($user['username']); ?> - <?php echo h($user['email']); ?></p>
                                <span class="badge bg-light text-dark"><?php echo h($user['role_name'] ?? 'Không xác định'); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có người dùng mới.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
