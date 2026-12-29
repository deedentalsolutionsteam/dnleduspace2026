<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

header('Content-Type: application/json');

$classId = (int)($_GET['class_id'] ?? 0);
if (!$classId) {
    echo json_encode(['success' => false, 'count' => 0]);
    exit;
}

$db = getDb();
$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM enrollments WHERE class_id = ? AND status = 'active'");
$stmt->execute([$classId]);
$count = $stmt->fetch()['cnt'];

echo json_encode(['success' => true, 'count' => $count]);
