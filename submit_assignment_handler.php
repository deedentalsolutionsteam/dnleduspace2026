<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Handler nộp bài tập
// =============================================================================

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

requireLogin();
requireRole(['ROLE_STUDENT', 'ROLE_LECTURER', 'ROLE_TEACHER', 'ROLE_TA', 'ROLE_PROFESSOR']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/student/my_courses.php');
    exit;
}

if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    die('Token bảo mật không hợp lệ.');
}

$assignmentId = (int)($_POST['assignment_id'] ?? 0);

try {
    $submissionData = [
        'submission_text' => trim($_POST['submission_text'] ?? '')
    ];

    // Xử lý file upload
    if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }
        $fileName = uniqid() . '_' . basename($_FILES['submission_file']['name']);
        $filePath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['submission_file']['tmp_name'], $filePath)) {
            $submissionData['file_url'] = BASE_URL . '/uploads/' . $fileName;
        }
    }

    $submissionId = submitAssignment($assignmentId, $_SESSION['user_id'], $submissionData);
    writeLog('SUBMIT_ASSIGNMENT', 'assignment_submissions', $submissionId, 'Nộp bài tập');
    header('Location: ' . BASE_URL . '/student/submit_assignment.php?assignment_id=' . $assignmentId . '&msg=submitted');
    exit;
} catch (Exception $e) {
    header('Location: ' . BASE_URL . '/student/submit_assignment.php?assignment_id=' . $assignmentId . '&error=' . urlencode($e->getMessage()));
    exit;
}
