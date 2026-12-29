<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Hàm trợ giúp cốt lõi (Core Helper Functions)
// =============================================================================

require_once __DIR__ . '/db.php';

// Khởi động session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', '1');
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

// =============================================================================
// XÁC THỰC (AUTHENTICATION)
// =============================================================================

/**
 * Đăng nhập người dùng
 */
function loginUser(string $usernameOrEmail, string $password): array {
    try {
        $db = getDb();
        $stmt = $db->prepare("
            SELECT u.*, r.role_code, r.role_name, r.level
            FROM users u
            LEFT JOIN user_roles ur ON ur.user_id = u.id AND ur.status = 'active'
            LEFT JOIN roles r ON r.id = ur.role_id
            WHERE (u.username = ? OR u.email = ?) AND u.status = 'active'
            LIMIT 1
        ");
        $stmt->execute([$usernameOrEmail, $usernameOrEmail]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Tài khoản hoặc mật khẩu không đúng.'];
        }

        // Cập nhật last_login
        $db->prepare("UPDATE users SET last_login_at = NOW() WHERE id = ?")->execute([$user['id']]);

        // Lưu session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['user_role_code'] = $user['role_code'] ?? 'ROLE_GUEST';
        $_SESSION['user_role_name'] = $user['role_name'] ?? 'Khách';
        $_SESSION['user_role_level'] = $user['level'] ?? 1;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['logged_in'] = true;

        writeLog('LOGIN', 'users', $user['id'], 'Đăng nhập thành công');

        return ['success' => true, 'user' => $user];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
    }
}

/**
 * Đăng xuất
 */
function logoutUser(): void {
    $userId = $_SESSION['user_id'] ?? null;
    if ($userId) {
        writeLog('LOGOUT', 'users', $userId, 'Đăng xuất');
    }
    session_unset();
    session_destroy();
    setcookie(session_name(), '', time() - 3600, '/');
}

/**
 * Kiểm tra đã đăng nhập chưa
 */
function isLoggedIn(): bool {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Bắt buộc đăng nhập
 */
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? '/'));
        exit;
    }
}

// =============================================================================
// ĐĂNG KÝ (REGISTRATION)
// =============================================================================

/**
 * Đăng ký người dùng mới
 */
function registerUser(string $username, string $email, string $password, string $fullName): array {
    try {
        $db = getDb();

        // Kiểm tra trùng lặp
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Tên đăng nhập hoặc email đã tồn tại.'];
        }

        // Mã hóa mật khẩu
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Tạo user
        $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, full_name, status, email_verified) VALUES (?, ?, ?, ?, 'active', 1)");
        $stmt->execute([$username, $email, $passwordHash, $fullName]);
        $userId = $db->lastInsertId();

        // Gán role mặc định là Sinh viên
        $stmt = $db->prepare("SELECT id FROM roles WHERE role_code = 'ROLE_STUDENT' LIMIT 1");
        $stmt->execute();
        $role = $stmt->fetch();
        if ($role) {
            $db->prepare("INSERT INTO user_roles (user_id, role_id, organization_type, organization_id) VALUES (?, ?, 'university', NULL)")->execute([$userId, $role['id']]);
        }

        writeLog('REGISTER', 'users', $userId, 'Đăng ký tài khoản mới');

        return ['success' => true, 'user_id' => $userId];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
    }
}

// =============================================================================
// QUẢN LÝ KHÓA HỌC (COURSES)
// =============================================================================

/**
 * Lấy danh sách khóa học
 */
function getCourses(int $limit = 0, int $offset = 0, string $search = ''): array {
    $db = getDb();
    $sql = "SELECT c.*, sg.name as subject_group_name FROM courses c
            LEFT JOIN subject_groups sg ON sg.id = c.subject_group_id
            WHERE c.status = 'active'";
    $params = [];
    if ($search) {
        $sql .= " AND (c.course_name LIKE ? OR c.course_code LIKE ?)";
        $searchParam = "%" . $search . "%";
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
    $sql .= " ORDER BY c.created_at DESC";
    if ($limit > 0) {
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
    }
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Lấy chi tiết khóa học
 */
function getCourseById(int $id): ?array {
    $db = getDb();
    $stmt = $db->prepare("SELECT c.*, sg.name as subject_group_name FROM courses c
                          LEFT JOIN subject_groups sg ON sg.id = c.subject_group_id
                          WHERE c.id = ? AND c.status = 'active'");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/**
 * Tạo khóa học mới
 */
function createCourse(array $data): int {
    $db = getDb();
    $stmt = $db->prepare("INSERT INTO courses (subject_group_id, course_code, course_name, description, credits, course_level, status, created_by)
                          VALUES (?, ?, ?, ?, ?, ?, 'active', ?)");
    $stmt->execute([
        $data['subject_group_id'] ?? null,
        $data['course_code'],
        $data['course_name'],
        $data['description'] ?? null,
        $data['credits'] ?? 3,
        $data['course_level'] ?? 'core',
        $_SESSION['user_id']
    ]);
    return (int)$db->lastInsertId();
}

/**
 * Cập nhật khóa học
 */
function updateCourse(int $id, array $data): bool {
    $db = getDb();
    $stmt = $db->prepare("UPDATE courses SET subject_group_id = ?, course_code = ?, course_name = ?, description = ?, credits = ?, course_level = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    return $stmt->execute([
        $data['subject_group_id'] ?? null,
        $data['course_code'],
        $data['course_name'],
        $data['description'] ?? null,
        $data['credits'] ?? 3,
        $data['course_level'] ?? 'core',
        $id
    ]);
}

/**
 * Xóa khóa học (soft delete)
 */
function deleteCourse(int $id): bool {
    $db = getDb();
    $stmt = $db->prepare("UPDATE courses SET status = 'deleted', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    return $stmt->execute([$id]);
}

// =============================================================================
// LỚP HỌC (CLASSES)
// =============================================================================

/**
 * Lấy danh sách lớp học
 */
function getClasses(int $courseId = null, int $limit = 0, int $offset = 0): array {
    $db = getDb();
    $sql = "SELECT cl.*, c.course_code, c.course_name FROM classes cl
            INNER JOIN courses c ON c.id = cl.course_id
            WHERE cl.status = 'open'";
    $params = [];
    if ($courseId) {
        $sql .= " AND cl.course_id = ?";
        $params[] = $courseId;
    }
    $sql .= " ORDER BY cl.created_at DESC";
    if ($limit > 0) {
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
    }
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Lấy chi tiết lớp học
 */
function getClassById(int $id): ?array {
    $db = getDb();
    $stmt = $db->prepare("SELECT cl.*, c.course_code, c.course_name FROM classes cl
                          INNER JOIN courses c ON c.id = cl.course_id
                          WHERE cl.id = ? AND cl.status = 'open'");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/**
 * Tạo lớp học mới
 */
function createClass(array $data): int {
    $db = getDb();
    $stmt = $db->prepare("INSERT INTO classes (course_id, course_component_id, class_code, class_name, lecturer_id, teacher_id, ta_id, start_date, end_date, enrollment_key, max_students, group_type, status)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'open')");
    $stmt->execute([
        $data['course_id'],
        $data['course_component_id'] ?? null,
        $data['class_code'],
        $data['class_name'] ?? null,
        $data['lecturer_id'],
        $data['teacher_id'] ?? null,
        $data['ta_id'] ?? null,
        $data['start_date'] ?? null,
        $data['end_date'] ?? null,
        $data['enrollment_key'] ?? null,
        $data['max_students'] ?? null,
        $data['group_type'] ?? 'theory'
    ]);
    return (int)$db->lastInsertId();
}

// =============================================================================
// ĐĂNG KÝ HỌC (ENROLLMENTS)
// =============================================================================

/**
 * Đăng ký học vào lớp
 */
function enrollStudent(int $classId, int $studentId): array {
    try {
        $db = getDb();

        // Kiểm tra đã đăng ký chưa
        $stmt = $db->prepare("SELECT id FROM enrollments WHERE class_id = ? AND user_id = ? LIMIT 1");
        $stmt->execute([$classId, $studentId]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Bạn đã đăng ký lớp này rồi.'];
        }

        // Lấy course_id từ class
        $stmt = $db->prepare("SELECT course_id FROM classes WHERE id = ? LIMIT 1");
        $stmt->execute([$classId]);
        $class = $stmt->fetch();
        if (!$class) {
            return ['success' => false, 'message' => 'Lớp học không tồn tại.'];
        }

        // Kiểm tra môn tiên quyết
        $missing = checkPrerequisites($class['course_id'], $studentId);
        if (!empty($missing)) {
            $missingNames = array_column($missing, 'course_name');
            return ['success' => false, 'message' => 'Bạn chưa đạt điều kiện tiên quyết: ' . implode(', ', $missingNames)];
        }

        // Đăng ký
        $db->prepare("INSERT INTO enrollments (class_id, user_id, role_in_class, status) VALUES (?, ?, 'student', 'active')")->execute([$classId, $studentId]);

        writeLog('ENROLL', 'classes', $classId, 'Sinh viên đăng ký học');

        return ['success' => true];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
    }
}

/**
 * Lấy danh sách sinh viên trong lớp
 */
function getClassStudents(int $classId): array {
    $db = getDb();
    $stmt = $db->prepare("SELECT u.id, u.username, u.full_name, u.email, e.status, e.enrolled_at
                          FROM enrollments e
                          INNER JOIN users u ON u.id = e.user_id
                          WHERE e.class_id = ? AND e.role_in_class = 'student'
                          ORDER BY u.full_name");
    $stmt->execute([$classId]);
    return $stmt->fetchAll();
}

// =============================================================================
// MODULE & BÀI GIẢNG
// =============================================================================

/**
 * Lấy danh sách module của lớp
 */
function getCourseModules(int $classId): array {
    $db = getDb();
    $stmt = $db->prepare("SELECT * FROM course_modules WHERE class_id = ? ORDER BY module_order ASC");
    $stmt->execute([$classId]);
    return $stmt->fetchAll();
}

/**
 * Tạo module mới
 */
function createModule(array $data): int {
    $db = getDb();
    $stmt = $db->prepare("INSERT INTO course_modules (class_id, title, description, module_order, status)
                          VALUES (?, ?, ?, ?, 'published')");
    $stmt->execute([
        $data['class_id'],
        $data['title'],
        $data['description'] ?? null,
        $data['module_order'] ?? 0
    ]);
    return (int)$db->lastInsertId();
}

/**
 * Lấy danh sách bài giảng của module
 */
function getLessons(int $moduleId): array {
    $db = getDb();
    $stmt = $db->prepare("SELECT * FROM lessons WHERE module_id = ? AND status = 'published' ORDER BY lesson_order ASC");
    $stmt->execute([$moduleId]);
    return $stmt->fetchAll();
}

/**
 * Tạo bài giảng mới
 */
function createLesson(array $data): int {
    $db = getDb();
    $stmt = $db->prepare("INSERT INTO lessons (module_id, title, content_type, content, file_url, video_url, lesson_order, status, created_by)
                          VALUES (?, ?, ?, ?, ?, ?, ?, 'published', ?)");
    $stmt->execute([
        $data['module_id'],
        $data['title'],
        $data['content_type'] ?? 'text',
        $data['content'] ?? null,
        $data['file_url'] ?? null,
        $data['video_url'] ?? null,
        $data['lesson_order'] ?? 0,
        $_SESSION['user_id']
    ]);
    return (int)$db->lastInsertId();
}

// =============================================================================
// THÔNG BÁO TRONG KHÓA HỌC (ANNOUNCEMENTS)
// =============================================================================

/**
 * Lấy danh sách thông báo (Stream)
 */
function getAnnouncements(int $classId, int $limit = 20): array {
    $db = getDb();
    $stmt = $db->prepare("SELECT ca.*, u.full_name as author_name FROM course_announcements ca
                          INNER JOIN users u ON u.id = ca.user_id
                          WHERE ca.class_id = ?
                          ORDER BY ca.is_pinned DESC, ca.created_at DESC
                          LIMIT ?");
    $stmt->execute([$classId, $limit]);
    return $stmt->fetchAll();
}

/**
 * Tạo thông báo mới
 */
function createAnnouncement(array $data): int {
    $db = getDb();
    $stmt = $db->prepare("INSERT INTO course_announcements (class_id, user_id, title, content, is_pinned)
                          VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['class_id'],
        $_SESSION['user_id'],
        $data['title'],
        $data['content'],
        $data['is_pinned'] ?? 0
    ]);
    return (int)$db->lastInsertId();
}

// =============================================================================
// BÀI TẬP & ĐIỂM (ASSIGNMENTS & GRADES)
// =============================================================================

/**
 * Lấy danh sách bài tập của lớp
 */
function getAssignments(int $classId): array {
    $db = getDb();
    $stmt = $db->prepare("SELECT a.*, at.type_name FROM assignments a
                          INNER JOIN assignment_types at ON at.id = a.assignment_type_id
                          WHERE a.class_id = ?
                          ORDER BY a.created_at DESC");
    $stmt->execute([$classId]);
    return $stmt->fetchAll();
}

/**
 * Tạo bài tập mới
 */
function createAssignment(array $data): int {
    $db = getDb();
    $stmt = $db->prepare("INSERT INTO assignments (class_id, module_id, assignment_type_id, title, description, max_points, due_date, allow_late_submission, late_penalty, status, created_by)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['class_id'],
        $data['module_id'] ?? null,
        $data['assignment_type_id'],
        $data['title'],
        $data['description'] ?? null,
        $data['max_points'] ?? 100,
        $data['due_date'] ?? null,
        $data['allow_late_submission'] ?? 1,
        $data['late_penalty'] ?? 0,
        $data['status'] ?? 'published',
        $_SESSION['user_id']
    ]);
    return (int)$db->lastInsertId();
}

/**
 * Lấy bài nộp của sinh viên
 */
function getSubmission(int $assignmentId, int $studentId): ?array {
    $db = getDb();
    $stmt = $db->prepare("SELECT * FROM assignment_submissions WHERE assignment_id = ? AND student_id = ? ORDER BY attempt_number DESC LIMIT 1");
    $stmt->execute([$assignmentId, $studentId]);
    return $stmt->fetch() ?: null;
}

/**
 * Nộp bài
 */
function submitAssignment(int $assignmentId, int $studentId, array $data): int {
    $db = getDb();
    $attempt = 1;
    $existing = getSubmission($assignmentId, $studentId);
    if ($existing) {
        $attempt = $existing['attempt_number'] + 1;
    }

    $dueCheck = $db->prepare("SELECT due_date FROM assignments WHERE id = ?");
    $dueCheck->execute([$assignmentId]);
    $due = $dueCheck->fetch();
    $isLate = 0;
    if ($due && $due['due_date'] && new DateTime() > new DateTime($due['due_date'])) {
        $isLate = 1;
    }

    $stmt = $db->prepare("INSERT INTO assignment_submissions (assignment_id, student_id, submission_text, file_url, is_late, attempt_number)
                          VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $assignmentId,
        $studentId,
        $data['submission_text'] ?? null,
        $data['file_url'] ?? null,
        $isLate,
        $attempt
    ]);
    return (int)$db->lastInsertId();
}

/**
 * Chấm điểm
 */
function gradeSubmission(int $submissionId, float $pointsEarned, string $feedback, int $gradedBy, string $status = 'published'): bool {
    $db = getDb();
    $stmt = $db->prepare("INSERT INTO grades (submission_id, points_earned, points_max, feedback, graded_by, status)
                          VALUES (?, ?, (SELECT max_points FROM assignments WHERE id = (SELECT assignment_id FROM assignment_submissions WHERE id = ?)), ?, ?, ?)
                          ON DUPLICATE KEY UPDATE points_earned = VALUES(points_earned), feedback = VALUES(feedback), graded_by = VALUES(graded_by), graded_at = CURRENT_TIMESTAMP, status = VALUES(status)");
    return $stmt->execute([$submissionId, $pointsEarned, $submissionId, $feedback, $gradedBy, $status]);
}

/**
 * Lấy điểm của sinh viên trong lớp
 */
function getStudentGrades(int $classId, int $studentId): array {
    $db = getDb();
    $stmt = $db->prepare("SELECT a.id as assignment_id, a.title, a.max_points, g.points_earned, g.feedback, g.status, g.graded_at
                          FROM assignments a
                          LEFT JOIN assignment_submissions s ON s.assignment_id = a.id AND s.student_id = ?
                          LEFT JOIN grades g ON g.submission_id = s.id
                          WHERE a.class_id = ?
                          ORDER BY a.created_at DESC");
    $stmt->execute([$studentId, $classId]);
    return $stmt->fetchAll();
}

// =============================================================================
// DIỄN ĐÀN (FORUMS)
// =============================================================================

/**
 * Lấy danh sách diễn đàn của lớp
 */
function getCourseForums(int $classId): array {
    $db = getDb();
    $stmt = $db->prepare("SELECT cf.*, u.full_name as author_name, COUNT(fp.id) as post_count
                          FROM course_forums cf
                          INNER JOIN users u ON u.id = cf.created_by
                          LEFT JOIN forum_posts fp ON fp.forum_id = cf.id
                          WHERE cf.class_id = ?
                          GROUP BY cf.id
                          ORDER BY cf.is_pinned DESC, cf.created_at DESC");
    $stmt->execute([$classId]);
    return $stmt->fetchAll();
}

/**
 * Tạo chủ đề diễn đàn
 */
function createForum(array $data): int {
    $db = getDb();
    $stmt = $db->prepare("INSERT INTO course_forums (class_id, title, description, created_by)
                          VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $data['class_id'],
        $data['title'],
        $data['description'] ?? null,
        $_SESSION['user_id']
    ]);
    return (int)$db->lastInsertId();
}

/**
 * Lấy bài viết diễn đàn
 */
function getForumPosts(int $forumId, int $parentId = null): array {
    $db = getDb();
    $sql = "SELECT fp.*, u.full_name as author_name FROM forum_posts fp
            INNER JOIN users u ON u.id = fp.user_id
            WHERE fp.forum_id = ?";
    $params = [$forumId];
    if ($parentId !== null) {
        $sql .= " AND fp.parent_id = ?";
        $params[] = $parentId;
    } else {
        $sql .= " AND fp.parent_id IS NULL";
    }
    $sql .= " ORDER BY fp.created_at ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Trả lời bài viết diễn đàn
 */
function createForumPost(int $forumId, int $parentId, string $content): int {
    $db = getDb();
    $stmt = $db->prepare("INSERT INTO forum_posts (forum_id, parent_id, user_id, content) VALUES (?, ?, ?, ?)");
    $stmt->execute([$forumId, $parentId, $_SESSION['user_id'], $content]);
    return (int)$db->lastInsertId();
}

// =============================================================================
// HỌC LIỆU NGOÀI (EXTERNAL RESOURCES)
// =============================================================================

/**
 * Lấy danh sách học liệu ngoài
 */
function getExternalResources(int $typeId = null): array {
    $db = getDb();
    $sql = "SELECT er.*, ert.type_code, ert.type_name FROM external_resources er
            INNER JOIN external_resource_types ert ON ert.id = er.resource_type_id
            WHERE er.status = 'active'";
    $params = [];
    if ($typeId) {
        $sql .= " AND er.resource_type_id = ?";
        $params[] = $typeId;
    }
    $sql .= " ORDER BY er.created_at DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Tạo học liệu ngoài mới
 */
function createExternalResource(array $data): int {
    $db = getDb();
    $stmt = $db->prepare("INSERT INTO external_resources (resource_type_id, title, description, url, embed_code, thumbnail_url, author_name, credibility_score, created_by)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['resource_type_id'],
        $data['title'],
        $data['description'] ?? null,
        $data['url'],
        $data['embed_code'] ?? null,
        $data['thumbnail_url'] ?? null,
        $data['author_name'] ?? null,
        $data['credibility_score'] ?? 3,
        $_SESSION['user_id']
    ]);
    return (int)$db->lastInsertId();
}

// =============================================================================
// NHẬT KÝ & BẢO MẬT
// =============================================================================

/**
 * Ghi log lỗi
 */
function writeErrorLog(string $message, string $file = null, int $line = null): void {
    $logDir = defined('LOG_DIR') ? LOG_DIR : __DIR__ . '/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    error_log("[" . date('Y-m-d H:i:s') . "] " . $message . " | File: " . ($file ?? 'unknown') . " | Line: " . ($line ?? 'unknown') . " | IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n", 3, $logDir . '/error.log');
}

/**
 * Lấy danh sách vai trò
 */
function getRoles(): array {
    $db = getDb();
    $stmt = $db->prepare("SELECT * FROM roles ORDER BY level DESC");
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Lấy danh sách người dùng theo role
 */
function getUsersByRole(string $roleCode): array {
    $db = getDb();
    $stmt = $db->prepare("
        SELECT u.id, u.username, u.full_name, u.email
        FROM users u
        INNER JOIN user_roles ur ON ur.user_id = u.id AND ur.status = 'active'
        INNER JOIN roles r ON r.id = ur.role_id
        WHERE r.role_code = ? AND u.status = 'active'
        ORDER BY u.full_name
    ");
    $stmt->execute([$roleCode]);
    return $stmt->fetchAll();
}
