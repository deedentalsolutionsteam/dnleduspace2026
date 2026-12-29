<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Nộp bài tập (sinh viên)
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_STUDENT', 'ROLE_LECTURER', 'ROLE_TEACHER', 'ROLE_TA', 'ROLE_PROFESSOR']);

$assignmentId = (int)($_GET['assignment_id'] ?? 0);
if (!$assignmentId) {
    header('Location: ' . BASE_URL . '/student/my_courses.php');
    exit;
}

$db = getDb();

// Lấy thông tin bài tập
$stmt = $db->prepare("
    SELECT a.*, c.class_code, c.course_name, c.course_code as course_code
    FROM assignments a
    INNER JOIN classes c ON c.id = a.class_id
    WHERE a.id = ?
");
$stmt->execute([$assignmentId]);
$assignment = $stmt->fetch();

if (!$assignment) {
    header('Location: ' . BASE_URL . '/student/my_courses.php?error=assignment_not_found');
    exit;
}

// Kiểm tra sinh viên đã đăng ký lớp này chưa
$stmt = $db->prepare("SELECT id FROM enrollments WHERE class_id = ? AND user_id = ? AND status = 'active' LIMIT 1");
$stmt->execute([$assignment['class_id'], $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    http_response_code(403);
    die("Bạn chưa đăng ký lớp này.");
}

// Lấy bài nộp hiện tại (nếu có)
$stmt = $db->prepare("SELECT * FROM assignment_submissions WHERE assignment_id = ? AND student_id = ? ORDER BY attempt_number DESC LIMIT 1");
$stmt->execute([$assignmentId, $_SESSION['user_id']]);
$currentSubmission = $stmt->fetch();

// Lấy điểm (nếu có)
$stmt = $db->prepare("
    SELECT g.points_earned, g.points_max, g.feedback, g.status, g.graded_at
    FROM grades g
    INNER JOIN assignment_submissions s ON s.id = g.submission_id
    WHERE s.assignment_id = ? AND s.student_id = ?
");
$stmt->execute([$assignmentId, $_SESSION['user_id']]);
$grade = $stmt->fetch();

$pageTitle = 'Nộp bài: ' . $assignment['title'];
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Khóa học của tôi', 'url' => BASE_URL . '/student/my_courses.php', 'active' => false],
    ['label' => 'Nộp bài', 'url' => BASE_URL . '/student/submit_assignment.php?assignment_id=' . $assignmentId, 'active' => true]
];

include __DIR__ . '/../header.php';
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

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2 class="card-title"><?php echo h($assignment['title']); ?></h2>
                <p class="card-text"><?php echo h($assignment['description'] ?? 'Không có mô tả.'); ?></p>
                <div class="row">
                    <div class="col-md-3"><span class="badge bg-info">Loại: <?php echo h($assignment['type_name'] ?? 'Không xác định'); ?></span></div>
                    <div class="col-md-3"><span class="badge bg-warning text-dark">Điểm tối đa: <?php echo number_format($assignment['max_points'], 0, ',', '.'); ?></span></div>
                    <div class="col-md-3"><span class="badge bg-secondary">Hạn nộp: <?php echo $assignment['due_date'] ? date('d/m/Y H:i', strtotime($assignment['due_date'])) : 'Không giới hạn'; ?></span></div>
                    <div class="col-md-3"><span class="badge bg-<?php echo $grade ? 'success' : 'warning'; ?>"><?php echo $grade ? 'Đã chấm điểm' : 'Chưa nộp'; ?></span></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Nộp bài tập</h5>
            </div>
            <div class="card-body">
                <?php if ($currentSubmission): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-1"></i>
                        Bạn đã nộp bài vào <?php echo date('d/m/Y H:i', strtotime($currentSubmission['submitted_at'])); ?> 
                        (Lần nộp: <?php echo $currentSubmission['attempt_number']; ?>).
                        <?php if ($currentSubmission['is_late']): ?>
                            <span class="badge bg-danger">Nộp trễ hạn</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="submit_assignment_handler.php" enctype="multipart/form-data" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <input type="hidden" name="assignment_id" value="<?php echo $assignmentId; ?>">
                    <div class="col-12">
                        <label class="form-label">Nội dung nộp bài (văn bản)</label>
                        <textarea name="submission_text" class="form-control" rows="4" placeholder="Viết bài tập của bạn tại đây..."><?php echo h($currentSubmission['submission_text'] ?? ''); ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Tải lên file (tùy chọn)</label>
                        <input type="file" name="submission_file" class="form-control">
                        <small class="text-muted">Kích thước tối đa 10MB.</small>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i><?php echo $currentSubmission ? 'Cập nhật bài nộp' : 'Nộp bài'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Điểm số</h5>
            </div>
            <div class="card-body">
                <?php if ($grade): ?>
                    <div class="text-center mb-3">
                        <h3 class="text-primary"><?php echo number_format($grade['points_earned'], 0, ',', '.'); ?> / <?php echo number_format($grade['points_max'], 0, ',', '.'); ?></h3>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success" style="width: <?php echo ($grade['points_max'] > 0 ? ($grade['points_earned'] / $grade['points_max'] * 100) : 0); ?>%"></div>
                        </div>
                        <p class="small text-muted"><?php echo round(($grade['points_max'] > 0 ? ($grade['points_earned'] / $grade['points_max'] * 100) : 0), 1); ?>%</p>
                    </div>
                    <?php if ($grade['feedback']): ?>
                        <div class="mb-3">
                            <label class="form-label">Nhận xét giảng viên</label>
                            <div class="border p-2 bg-light"><?php echo nl2br(h($grade['feedback'])); ?></div>
                        </div>
                    <?php endif;
                    if ($grade['graded_at']): ?>
                        <small class="text-muted">Đã chấm vào: <?php echo date('d/m/Y H:i', strtotime($grade['graded_at'])); ?></small>
                    <?php endif;
                else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-graduation-cap fa-3x mb-3 opacity-50"></i>
                        <p>Chưa có điểm.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
