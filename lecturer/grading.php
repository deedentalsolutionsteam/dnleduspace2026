<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Chấm điểm (giảng viên)
// =============================================================================

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

requireLogin();
requireRole(['ROLE_LECTURER', 'ROLE_TEACHER', 'ROLE_TA', 'ROLE_PROFESSOR']);

$classId = (int)($_GET['class_id'] ?? 0);
if (!$classId) {
    header('Location: ' . BASE_URL . '/lecturer/my_courses.php');
    exit;
}

$class = getClassById($classId);
if (!$class) {
    header('Location: ' . BASE_URL . '/lecturer/my_courses.php?error=class_not_found');
    exit;
}

$pageTitle = 'Chấm điểm';
$breadcrumb = [
    ['label' => 'Trang chủ', 'url' => BASE_URL . '/index.php', 'active' => false],
    ['label' => 'Khóa học của tôi', 'url' => BASE_URL . '/lecturer/my_courses.php', 'active' => false],
    ['label' => 'Chấm điểm', 'url' => BASE_URL . '/lecturer/grading.php?class_id=' . $classId, 'active' => true]
];

$students = getClassStudents($classId);
$assignments = getAssignments($classId);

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

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Chấm điểm - <?php echo h($class['class_code']); ?></h2>
            <a href="<?php echo BASE_URL; ?>/lecturer/course_manage.php?class_id=<?php echo $classId; ?>" class="btn btn-outline-secondary">Quay lại lớp</a>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Bảng điểm lớp học</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($students) && !empty($assignments)): ?>
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Sinh viên</th>
                            <?php foreach ($assignments as $a): ?>
                                <th class="text-center" title="<?php echo h($a['title']); ?>"><?php echo h(substr($a['title'], 0, 15)); ?>...</th>
                            <?php endforeach; ?>
                            <th class="text-center">Trung bình</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo h($student['full_name']); ?></td>
                                <?php foreach ($assignments as $a): ?>
                                    <td class="text-center">
                                        <?php
                                        $grades = getStudentGrades($classId, $student['id']);
                                        $grade = null;
                                        foreach ($grades as $g) {
                                            if ($g['assignment_id'] == $a['id']) {
                                                $grade = $g;
                                                break;
                                            }
                                        }
                                        if ($grade && $grade['points_earned'] !== null):
                                            echo number_format($grade['points_earned'], 0, ',', '.') . '/' . number_format($grade['points_max'], 0, ',', '.');
                                            echo $grade['status'] === 'draft' ? ' <span class="badge bg-warning text-dark fs-7">Bản nháp</span>' : '';
                                        else:
                                            echo '-';
                                        endif;
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                                <td class="text-center fw-bold">-</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif (empty($students)): ?>
            <div class="text-center py-4 text-muted">
                <i class="fas fa-users fa-3x mb-3 opacity-50"></i>
                <p>Chưa có sinh viên đăng ký lớp này.</p>
            </div>
        <?php else: ?>
            <div class="text-center py-4 text-muted">
                <i class="fas fa-tasks fa-3x mb-3 opacity-50"></i>
                <p>Chưa có bài tập nào.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>
