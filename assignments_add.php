<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Handler tạo bài tập
// =============================================================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

requireLogin();
requireRole(['ROLE_LECTURER', 'ROLE_TEACHER', 'ROLE_TA', 'ROLE_PROFESSOR']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/lecturer/assignments.php');
    exit;
}

if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    die('Token bảo mật không hợp lệ.');
}

$classId = (int)($_POST['class_id'] ?? 0);

try {
    $assignmentId = createAssignment([
        'class_id' => $classId,
        'module_id' => (int)($_POST['module_id'] ?? 0),
        'assignment_type_id' => (int)($_POST['assignment_type_id'] ?? 0),
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'max_points' => (float)($_POST['max_points'] ?? 100),
        'due_date' => $_POST['due_date'] ?? null,
        'allow_late_submission' => isset($_POST['allow_late_submission']) ? 1 : 0,
        'late_penalty' => (float)($_POST['late_penalty'] ?? 0),
        'status' => $_POST['status'] ?? 'published'
    ]);
    writeLog('CREATE_ASSIGNMENT', 'assignments', $assignmentId, 'Tạo bài tập mới');
    header('Location: ' . BASE_URL . '/lecturer/assignments.php?class_id=' . $classId . '&msg=created');
    exit;
} catch (Exception $e) {
    header('Location: ' . BASE_URL . '/lecturer/assignments.php?class_id=' . $classId . '&error=' . urlencode($e->getMessage()));
    exit;
}
