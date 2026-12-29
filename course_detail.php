<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Chi tiết khóa học (Stream timeline)
// =============================================================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$courseId = (int)($_GET['id'] ?? 0);
if (!$courseId) {
    header('Location: ' . BASE_URL . '/courses.php');
    exit;
}

$course = getCourseById($courseId);
if (!$course) {
    header('Location: ' . BASE_URL . '/courses.php?error=course_not_found');
    exit;
}

$pageTitle = $course['course_code'] . ' - ' . $course['course_name'];
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Khóa học', 'url' => BASE_URL . '/courses.php', 'active' => false],
    ['label' => $course['course_name', 'url' => BASE_URL . '/course_detail.php?id=' . $course['id'], 'active' => true]
];

// Lấy lớp học của khóa này
$classes = getClasses($courseId);

// Kiểm tra xem user đã đăng ký lớp nào chưa
$isEnrolled = false;
$myClass = null;
if (isLoggedIn()) {
    foreach ($classes as $cl) {
        $stmt = getDb()->prepare("SELECT id FROM enrollments WHERE class_id = ? AND user_id = ? AND status = 'active' LIMIT 1");
        $stmt->execute([$cl['id'], $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $isEnrolled = true;
            $myClass = $cl;
            break;
        }
    }
}

// Thông báo (Stream)
$announcements = [];
if ($myClass) {
    $announcements = getAnnouncements($myClass['id'], 20);
}

// Học liệu ngoài
$externalResources = getExternalResources();

include __DIR__ . '/header.php';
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

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="card-title mb-1"><?php echo h($course['course_code']); ?> - <?php echo h($course['course_name']); ?></h1>
                        <p class="card-text text-muted"><?php echo h($course['description'] ?? 'Không có mô tả.'); ?></p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <span class="badge bg-secondary mb-2"><?php echo h($course['subject_group_name'] ?? 'Chưa phân loại'); ?></span>
                        <span class="badge bg-info mb-2"><?php echo h($course['credits']); ?> TC</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Stream / Thông báo -->
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-bell me-2 text-primary"></i>Tin tức &amp; Thông báo</h5>
                <?php if (isLoggedIn() && $myClass && (hasRole('ROLE_LECTURER') || hasRole('ROLE_TEACHER') || hasRole('ROLE_SUPER_ADMIN'))): ?>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#announcementModal">
                        <i class="fas fa-plus me-1"></i>Đăng thông báo
                    </button>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($announcements)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($announcements as $ann): ?>
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?php echo h($ann['title']); ?></h6>
                                    <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($ann['created_at'])); ?></small>
                                </div>
                                <p class="mb-1 small text-dark"><?php echo nl2br(h($ann['content'])); ?></p>
                                <small class="text-muted">Đăng bởi: <?php echo h($ann['author_name']); ?></small>
                                <?php if ($ann['is_pinned']): ?>
                                    <span class="badge bg-warning text-dark">Ghim</span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                        <p>Chưa có thông báo nào.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Modal đăng thông báo -->
        <?php if (isLoggedIn() && $myClass && (hasRole('ROLE_LECTURER') || hasRole('ROLE_TEACHER') || hasRole('ROLE_SUPER_ADMIN'))): ?>
            <div class="modal fade" id="announcementModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Đăng thông báo mới</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="<?php echo BASE_URL; ?>/ajax/create_announcement.php">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                            <input type="hidden" name="class_id" value="<?php echo $myClass['id']; ?>">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Tiêu đề</label>
                                    <input type="text" name="title" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nội dung</label>
                                    <textarea name="content" class="form-control" rows="4" required></textarea>
                                </div>
                                <div class="form-check mb-3">
                                    <input type="checkbox" name="is_pinned" value="1" class="form-check-input">
                                    <label class="form-check-label">Ghim lên trên cùng</label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                <button type="submit" class="btn btn-primary">Đăng</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar: Lớp học & Học liệu ngoài -->
    <div class="col-lg-4">
        <!-- Lớp học -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Lớp học</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($classes)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($classes as $cl): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center small">
                                <span><?php echo h($cl['class_code']); ?></span>
                                <?php if ($isEnrolled && $myClass && $myClass['id'] === $cl['id']): ?>
                                    <span class="badge bg-success">Đã đăng ký</span>
                                <?php elseif (isLoggedIn()): ?>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/ajax/enroll.php" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                        <input type="hidden" name="class_id" value="<?php echo $cl['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Đăng ký</button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Cần đăng nhập</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có lớp học nào.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Học liệu ngoài -->
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-external-link-alt me-2 text-info"></i>Tài liệu tham khảo ngoài</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($externalResources)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($externalResources, 0, 5) as $res): ?>
                            <div class="list-group-item">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-<?php echo $res['type_code'] === 'youtube' ? 'play-circle' : ($res['type_code'] === 'github' ? 'code-branch' : 'link'); ?> fa-1x text-info me-3 mt-1"></i>
                                    <div>
                                        <h6 class="mb-1"><?php echo h($res['title']); ?></h6>
                                        <small class="text-muted d-block"><?php echo h($res['type_name']); ?></small>
                                        <a href="<?php echo h($res['url']); ?>" class="text-decoration-none" target="_blank">
                                            <small>Mở liên kết <i class="fas fa-external-link-alt"></i></small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="#" class="text-decoration-none d-block text-center py-2 text-primary small">Xem tất cả tài liệu</a>
                <?php else: ?>
                    <div class="text-center py-3 text-muted small">Chưa có tài liệu tham khảo nào.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
