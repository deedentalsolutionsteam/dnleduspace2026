<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Quản lý thực tập thực địa (giáo viên)
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_TEACHER', 'ROLE_LECTURER', 'ROLE_TA', 'ROLE_PROFESSOR', 'ROLE_SUPER_ADMIN']);

$pageTitle = 'Quản lý thực tập thực địa';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Thực tập thực địa', 'url' => BASE_URL . '/teacher/internship_management.php', 'active' => true]
];

$db = getDb();

// Địa điểm thực tập
$stmt = $db->prepare("SELECT * FROM internship_locations WHERE status = 'active' ORDER BY location_name");
$stmt->execute();
$locations = $stmt->fetchAll();

// Nhóm thực hành
$stmt = $db->prepare("
    SELECT pg.*, c.class_code, c.course_name, u.full_name as supervisor_name
    FROM practice_groups pg
    INNER JOIN classes c ON c.id = pg.class_id
    LEFT JOIN users u ON u.id = pg.supervisor_user_id
    ORDER BY pg.created_at DESC
");
$stmt->execute();
$practiceGroups = $stmt->fetchAll();

include __DIR__ . '/../header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>Quản lý thực tập thực địa</h2>
        <p class="text-muted">Quản lý các địa điểm thực tập và nhóm sinh viên thực tập.</p>
    </div>
</div>

<div class="row">
    <!-- Địa điểm thực tập -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Địa điểm thực tập</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($locations)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($locations as $loc): ?>
                            <div class="list-group-item small d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><?php echo h($loc['location_name']); ?></h6>
                                    <small class="text-muted"><?php echo h($loc['address'] ?? 'Chưa có địa chỉ'); ?></small>
                                </div>
                                <span class="badge bg-success">Sức chứa: <?php echo $loc['capacity']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có địa điểm thực tập.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Nhóm thực hành -->
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Nhóm thực hành</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($practiceGroups)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tên nhóm</th>
                                    <th>Lớp</th>
                                    <th>Địa điểm</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($practiceGroups as $pg): ?>
                                    <tr>
                                        <td><?php echo h($pg['group_name']); ?></td>
                                        <td><?php echo h($pg['class_code']); ?></td>
                                        <td><?php echo h($pg['internship_location'] ?? 'Chưa xác định'); ?></td>
                                        <td><span class="badge bg-<?php echo $pg['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo $pg['status'] === 'active' ? 'Đang thực tập' : 'Hoàn thành'; ?>
                                        </span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có nhóm thực hành.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
