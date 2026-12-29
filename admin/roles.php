<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Quản lý vai trò & quyền限制
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_SUPER_ADMIN', 'ROLE_UNIVERSITY_GROUP_LEAD']);

$pageTitle = 'Quản lý vai trò & quyền';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Quản trị', 'url' => BASE_URL . '/admin/index.php', 'active' => false],
    ['label' => 'Vai trò & quyền', 'url' => BASE_URL . '/admin/roles.php', 'active' => true]
];

$db = getDb();

// Vai trò
$stmt = $db->prepare("SELECT * FROM roles ORDER BY level DESC");
$stmt->execute();
$roles = $stmt->fetchAll();

// Quyền
$stmt = $db->prepare("SELECT * FROM permissions ORDER BY module, permission_name");
$stmt->execute();
$permissions = $stmt->fetchAll();

// Role permissions mapping
$rolePermissions = [];
foreach ($roles as $role) {
    $stmt = $db->prepare("
        SELECT p.permission_code FROM role_permissions rp
        INNER JOIN permissions p ON p.id = rp.permission_id
        WHERE rp.role_id = ?
    ");
    $stmt->execute([$role['id']]);
    $rolePermissions[$role['id']] = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

include __DIR__ . '/../header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>Quản lý vai trò & quyền</h2>
        <p class="text-muted">Cấu hình RBAC (Role-Based Access Control) cho hệ thống.</p>
    </div>
</div>

<!-- Danh sách vai trò -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Danh sách vai trò</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tên vai trò</th>
                        <th>Mã</th>
                        <th>Cấp độ</th>
                        <th>Số quyền</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roles as $role): ?>
                        <tr>
                            <td><?php echo h($role['role_name']); ?></td>
                            <td><code><?php echo h($role['role_code']); ?></code></td>
                            <td><?php echo $role['level']; ?></td>
                            <td><?php echo count($rolePermissions[$role['id']] ?? []); ?></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Ma trận quyền -->
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Ma trận quyền限制</h5>
        <p class="text-muted small mb-0">Tích vào checkbox để gán quyền cho vai trò.</p>
    </div>
    <div class="card-body">
        <?php if (!empty($roles) && !empty($permissions)): ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Quyền / Vai trò</th>
                            <?php foreach ($roles as $role): ?>
                                <th class="text-center" style="width: 80px;">
                                    <?php echo h($role['role_name']); ?><br>
                                    <small><?php echo h($role['role_code']); ?></small>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($permissions as $perm): ?>
                            <tr>
                                <td>
                                    <strong><?php echo h($perm['permission_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo h($perm['permission_code']); ?></small><br>
                                    <span class="badge bg-light text-dark"><?php echo h($perm['module'] ?? '-'); ?></span>
                                </td>
                                <?php foreach ($roles as $role): ?>
                                    <td class="text-center">
                                        <?php $has = in_array($perm['permission_code'], $rolePermissions[$role['id']] ?? []); ?>
                                        <input type="checkbox" 
                                            <?php echo $has ? 'checked' : ''; ?> 
                                            disabled 
                                            class="form-check-input">
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4 text-muted">Chưa có dữ liệu.</div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
