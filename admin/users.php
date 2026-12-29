<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Quản lý người dùng
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_SUPER_ADMIN', 'ROLE_FACULTY_DEAN', 'ROLE_UNIVERSITY_GROUP_LEAD', 'ROLE_UNIVERSITY_RECTOR']);

$pageTitle = 'Quản lý người dùng';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Quản trị', 'url' => BASE_URL . '/admin/index.php', 'active' => false],
    ['label' => 'Người dùng', 'url' => BASE_URL . '/admin/users.php', 'active' => true]
];

$db = getDb();

// Lấy danh sách người dùng
$stmt = $db->prepare("
    SELECT u.id, u.username, u.full_name, u.email, u.phone, u.status, u.created_at, u.last_login_at,
           r.role_code, r.role_name
    FROM users u
    LEFT JOIN user_roles ur ON ur.user_id = u.id AND ur.status = 'active'
    LEFT JOIN roles r ON r.id = ur.role_id
    WHERE u.status != 'deleted'
    ORDER BY u.created_at DESC
");
$stmt->execute();
$users = $stmt->fetchAll();

// Lấy danh sách role
$roles = getRoles();

include __DIR__ . '/../header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>Quản lý người dùng</h2>
        <p class="text-muted">Quản lý tài khoản, phân quyền người dùng trong hệ thống.</p>
    </div>
</div>

<!-- Thêm người dùng mới -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Thêm người dùng mới</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="users_add.php" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tên đăng nhập</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Vai trò</label>
                <select name="role_id" class="form-select" required>
                    <option value="">Chọn vai trò</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?php echo $role['id']; ?>"><?php echo h($role['role_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="active">Hoạt động</option>
                    <option value="suspended">Tạm khoá</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Thêm người dùng</button>
            </div>
        </form>
    </div>
</div>

<!-- Danh sách người dùng -->
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Danh sách người dùng</h5>
        <span class="badge bg-primary"><?php echo count($users); ?> người dùng</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên đăng nhập</th>
                        <th>Họ và tên</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $index => $user): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><code><?php echo h($user['username']); ?></code></td>
                            <td><?php echo h($user['full_name']); ?></td>
                            <td><?php echo h($user['email']); ?></td>
                            <td><span class="badge bg-light text-dark"><?php echo h($user['role_name'] ?? 'Không xác định'); ?></span></td>
                            <td>
                                <span class="badge bg-<?php echo $user['status'] === 'active' ? 'success' : 'warning'; ?>">
                                    <?php echo $user['status'] === 'active' ? 'Hoạt động' : 'Tạm khoá'; ?>
                                </span>
                            </td>
                            <td><small><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></small></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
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
