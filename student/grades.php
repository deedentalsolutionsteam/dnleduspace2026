<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Xem điểm (sinh viên)
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_STUDENT', 'ROLE_LECTURER', 'ROLE_TEACHER', 'ROLE_TA', 'ROLE_PROFESSOR', 'ROLE_SUPER_ADMIN']);

$pageTitle = 'Xem điểm của tôi';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Điểm của tôi', 'url' => BASE_URL . '/student/grades.php', 'active' => true]
];

$db = getDb();
$userId = $_SESSION['user_id'];

// Lấy điểm của tất cả khóa học sinh viên đang theo học
$stmt = $db->prepare("
    SELECT c.course_code, c.course_name, cl.class_code, a.title as assignment_title,
           a.max_points, g.points_earned, g.feedback, g.status, g.graded_at
    FROM grades g
    INNER JOIN assignment_submissions s ON s.id = g.submission_id
    INNER JOIN assignments a ON a.id = s.assignment_id
    INNER JOIN classes cl ON cl.id = a.class_id
    INNER JOIN courses c ON c.id = cl.course_id
    WHERE s.student_id = ? AND g.status = 'published'
    ORDER BY g.graded_at DESC
");
$stmt->execute([$userId]);
$grades = $stmt->fetchAll();

// Tính điểm trung bình theo môn
$courseGrades = [];
foreach ($grades as $g) {
    $key = $g['course_code'];
    if (!isset($courseGrades[$key])) {
        $courseGrades[$key] = [
            'course_name' => $g['course_name'],
            'class_code' => $g['class_code'],
            'total_earned' => 0,
            'total_max' => 0,
            'count' => 0
        ];
    }
    $courseGrades[$key]['total_earned'] += (float)$g['points_earned'];
    $courseGrades[$key]['total_max'] += (float)$g['points_max'];
    $courseGrades[$key]['count']++;
}

include __DIR__ . '/../header.php';
?>

<div class="row mb-3">
    <div class="col-12">
        <h2>Điểm số của tôi</h2>
        <p class="text-muted">Xem chi tiết điểm từng bài tập và điểm trung bình từng môn.</p>
    </div>
</div>

<!-- Điểm trung bình theo môn -->
<div class="row mb-4">
    <?php if (!empty($courseGrades)): ?>
        <?php foreach ($courseGrades as $courseCode => $cg): ?>
            <?php
            $avg = $cg['total_max'] > 0 ? ($cg['total_earned'] / $cg['total_max'] * 100) : 0;
            $avgColor = $avg >= 80 ? 'success' : ($avg >= 65 ? 'info' : ($avg >= 50 ? 'warning' : 'danger'));
            ?>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-light shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title text-muted small"><?php echo h($courseCode); ?></h6>
                        <h3 class="text-<?php echo $avgColor; ?>"><?php echo number_format($avg, 1); ?>%</h3>
                        <p class="card-text small text-muted">
                            <?php echo h($cg['class_code']); ?> • <?php echo h($cg['course_name']); ?>
                        </p>
                        <small><?php echo $cg['count']; ?> bài tập</small>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">Chưa có điểm nào được công bố.</div>
        </div>
    <?php endif; ?>
</div>

<!-- Chi tiết điểm -->
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Chi tiết điểm từng bài tập</h5>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($grades)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Môn học</th>
                            <th>Lớp</th>
                            <th>Bài tập</th>
                            <th>Điểm</th>
                            <th>Phản hồi</th>
                            <th>Ngày chấm</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($grades as $g): ?>
                            <tr>
                                <td><?php echo h($g['course_code']); ?> - <?php echo h($g['course_name']); ?></td>
                                <td><?php echo h($g['class_code']); ?></td>
                                <td><?php echo h($g['assignment_title']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo ($g['points_earned'] / $g['points_max'] * 100) >= 50 ? 'success' : 'danger'; ?>">
                                        <?php echo number_format($g['points_earned'], 0, ',', '.'); ?> / <?php echo number_format($g['points_max'], 0, ',', '.'); ?>
                                    </span>
                                </td>
                                <td><?php echo h($g['feedback'] ?? 'Chưa có phản hồi'); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($g['graded_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-4 text-muted">
                <i class="fas fa-chart-line fa-3x mb-3 opacity-50"></i>
                <p>Chưa có điểm nào được công bố.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
