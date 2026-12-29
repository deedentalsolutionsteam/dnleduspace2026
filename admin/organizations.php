<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Quản trị tổ chức (Nhóm đại học, Trường, Khoa, Bộ môn, Nhóm chuyên môn)
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_SUPER_ADMIN', 'ROLE_FACULTY_DEAN', 'ROLE_UNIVERSITY_GROUP_LEAD', 'ROLE_UNIVERSITY_RECTOR', 'ROLE_DEPT_HEAD']);

$pageTitle = 'Quản trị tổ chức';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Quản trị', 'url' => BASE_URL . '/admin/index.php', 'active' => false],
    ['label' => 'Tổ chức', 'url' => BASE_URL . '/admin/organizations.php', 'active' => true]
];

$db = getDb();

// Nhóm đại học
$stmt = $db->prepare("SELECT * FROM university_groups ORDER BY created_at DESC");
$stmt->execute();
$universityGroups = $stmt->fetchAll();

// Trường
$stmt = $db->prepare("SELECT u.*, ug.name as group_name FROM universities u LEFT JOIN university_groups ug ON ug.id = u.university_group_id ORDER BY u.created_at DESC");
$stmt->execute();
$universities = $stmt->fetchAll();

// Khoa
$stmt = $db->prepare("SELECT f.*, u.name as university_name FROM faculties f INNER JOIN universities u ON u.id = f.university_id ORDER BY f.created_at DESC");
$stmt->execute();
$faculties = $stmt->fetchAll();

// Bộ môn
$stmt = $db->prepare("SELECT d.*, f.name as faculty_name FROM departments d INNER JOIN faculties f ON f.id = d.faculty_id ORDER BY d.created_at DESC");
$stmt->execute();
$departments = $stmt->fetchAll();

// Nhóm chuyên môn
$stmt = $db->prepare("SELECT sg.*, d.name as department_name FROM subject_groups sg INNER JOIN departments d ON d.id = sg.department_id ORDER BY sg.created_at DESC");
$stmt->execute();
$subjectGroups = $stmt->fetchAll();

include __DIR__ . '/../header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>Quản trị tổ chức</h2>
        <p class="text-muted">Quản trị cấu trúc giáo dục đa cấp: Nhóm đại học → Trường → Khoa → Bộ môn → Nhóm chuyên môn</p>
    </div>
</div>

<div class="row">
    <!-- Nhóm đại học -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Nhóm đại học</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($universityGroups)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($universityGroups as $ug): ?>
                            <li class="list-group-item small d-flex justify-content-between align-items-center">
                                <?php echo h($ug['name']); ?>
                                <span class="badge bg-<?php echo $ug['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo $ug['status'] === 'active' ? 'Hoạt động' : 'Không hoạt động'; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có nhóm đại học.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Trường -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Trường đại học</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($universities)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($universities as $uni): ?>
                            <li class="list-group-item small d-flex justify-content-between align-items-center">
                                <?php echo h($uni['name']); ?>
                                <span class="badge bg-<?php echo $uni['status'] === 'active' ? 'success' : 'secondary'; ?>"><?php echo h($uni['country']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có trường.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Khoa -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Khoa</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($faculties)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($faculties as $fac): ?>
                            <li class="list-group-item small d-flex justify-content-between align-items-center">
                                <?php echo h($fac['name']); ?>
                                <span class="badge bg-light text-dark"><?php echo h($fac['university_name']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có khoa.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bộ môn -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Bộ môn</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($departments)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($departments as $dept): ?>
                            <li class="list-group-item small d-flex justify-content-between align-items-center">
                                <?php echo h($dept['name']); ?>
                                <span class="badge bg-light text-dark"><?php echo h($dept['faculty_name']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có bộ môn.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Nhóm chuyên môn -->
<div class="card shadow-sm mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Nhóm chuyên môn / Phân môn</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($subjectGroups)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tên nhóm</th>
                            <th>Mã</th>
                            <th>Bộ môn</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjectGroups as $sg): ?>
                            <tr>
                                <td><?php echo h($sg['name']); ?></td>
                                <td><code><?php echo h($sg['code']); ?></code></td>
                                <td><?php echo h($sg['department_name']); ?></td>
                                <td><span class="badge bg-<?php echo $sg['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo $sg['status'] === 'active' ? 'Hoạt động' : 'Không hoạt động'; ?>
                                </span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-3 text-muted small">Chưa có nhóm chuyên môn.</div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
