<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method không được phép.']);
    exit;
}

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập.']);
    exit;
}

if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Token bảo mật không hợp lệ.']);
    exit;
}

$classId = (int)($_POST['class_id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$isPinned = isset($_POST['is_pinned']) ? 1 : 0;

if (!$classId || !$title || !$content) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Thiếu thông tin bắt buộc.']);
    exit;
}

try {
    $id = createAnnouncement([
        'class_id' => $classId,
        'title' => $title,
        'content' => $content,
        'is_pinned' => $isPinned
    ]);
    writeLog('CREATE_ANNOUNCEMENT', 'course_announcements', $id, 'Đăng thông báo mới');
    echo json_encode(['success' => true, 'id' => $id]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
