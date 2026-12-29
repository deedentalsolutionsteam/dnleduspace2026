<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Kết nối cơ sở dữ liệu (PDO Singleton)
// =============================================================================

require_once __DIR__ . '/config.php';

class Database {
    private static $instance = null;
    private $connection;

    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Ghi log lỗi kết nối
            $logDir = defined('LOG_DIR') ? LOG_DIR : __DIR__ . '/logs';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0755, true);
            }
            error_log("[" . date('Y-m-d H:i:s') . "] DB Connection Error: " . $e->getMessage() . "\n", 3, $logDir . '/error.log');
            die("Không thể kết nối cơ sở dữ liệu. Vui lòng kiểm tra cấu hình.");
        }
    }

    private function __clone() {}
    public function __wakeup() {
        throw new \Exception("Cannot unserialize a singleton.");
    }

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->connection;
    }

    public static function close() {
        self::$instance = null;
    }
}

// Hàm tiện ích để lấy kết nối DB
function getDb(): PDO {
    return Database::getInstance();
}

// Hàm chuẩn hóa chuỗi an toàn cho output HTML
function h(string $str = ''): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// Hàm tạo CSRF token
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Hàm kiểm tra CSRF token
function validateCsrfToken(string $token): bool {
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

// Hàm ghi nhật ký hoạt động
function writeLog(string $action, string $entityType = null, int $entityId = null, string $details = null): void {
    try {
        $db = getDb();
        $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, details, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'] ?? null,
            $action,
            $entityType,
            $entityId,
            $details,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    } catch (Exception $e) {
        error_log("[" . date('Y-m-d H:i:s') . "] Log Error: " . $e->getMessage() . "\n", 3, (defined('LOG_DIR') ? LOG_DIR : __DIR__ . '/logs') . '/error.log');
    }
}

// Hàm kiểm tra phân quyền theo role
function requireRole(array $allowedRoles): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $userRole = $_SESSION['user_role_code'] ?? null;
    if (!in_array($userRole, $allowedRoles, true)) {
        http_response_code(403);
        die("Bạn không có quyền thực hiện hành động này.");
    }
}

// Hàm kiểm tra phân quyền theo mã permission
function requirePermission(string $permissionCode): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $userId = $_SESSION['user_id'] ?? null;
    if (!$userId) {
        http_response_code(403);
        die("Bạn chưa đăng nhập.");
    }
    try {
        $db = getDb();
        $stmt = $db->prepare("
            SELECT COUNT(*) as cnt FROM permissions p
            INNER JOIN role_permissions rp ON p.id = rp.permission_id
            INNER JOIN user_roles ur ON ur.role_id = rp.role_id
            WHERE p.permission_code = ? AND ur.user_id = ? AND ur.status = 'active'
        ");
        $stmt->execute([$permissionCode, $userId]);
        $row = $stmt->fetch();
        if (!$row || $row['cnt'] == 0) {
            http_response_code(403);
            die("Bạn không có quyền thực hiện hành động này.");
        }
    } catch (Exception $e) {
        http_response_code(500);
        die("Lỗi hệ thống khi kiểm tra quyền.");
    }
}

// Hàm kiểm tra xem user có role cụ thể hay không
function hasRole(string $roleCode): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return ($_SESSION['user_role_code'] ?? null) === $roleCode;
}

// Hàm lấy role hiện tại
function getCurrentRole(): ?string {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return $_SESSION['user_role_code'] ?? null;
}

// Hàm kiểm tra môn tiên quyết trước khi đăng ký
function checkPrerequisites(int $courseId, int $studentId): array {
    $missing = [];
    try {
        $db = getDb();
        $stmt = $db->prepare("
            SELECT cp.prerequisite_course_id, cp.prerequisite_type, cp.min_grade, c.course_name
            FROM course_prerequisites cp
            INNER JOIN courses c ON c.id = cp.prerequisite_course_id
            WHERE cp.course_id = ?
        ");
        $stmt->execute([$courseId]);
        $prereqs = $stmt->fetchAll();

        foreach ($prereqs as $prereq) {
            // Kiểm tra sinh viên đã hoàn thành môn tiên quyết chưa
            $stmt2 = $db->prepare("
                SELECT e.status, g.points_earned, g.points_max
                FROM enrollments e
                INNER JOIN classes cl ON cl.id = e.class_id
                LEFT JOIN assignment_submissions s ON s.student_id = e.user_id
                LEFT JOIN grades g ON g.submission_id = s.id AND g.status = 'published'
                WHERE e.user_id = ? AND cl.course_id = ? AND e.status = 'completed'
            ");
            $stmt2->execute([$studentId, $prereq['prerequisite_course_id']]);
            $completed = $stmt2->fetch();

            $hasPassed = false;
            if ($completed) {
                $grade = ($completed['points_max'] > 0) ? ($completed['points_earned'] / $completed['points_max']) * 100 : 0;
                if ($grade >= $prereq['min_grade']) {
                    $hasPassed = true;
                }
            }

            if (!$hasPassed) {
                $missing[] = [
                    'course_name' => $prereq['course_name'],
                    'prerequisite_type' => $prereq['prerequisite_type'],
                    'min_grade' => $prereq['min_grade']
                ];
            }
        }
    } catch (Exception $e) {
        error_log("[" . date('Y-m-d H:i:s') . "] Prerequisite Check Error: " . $e->getMessage() . "\n", 3, (defined('LOG_DIR') ? LOG_DIR : __DIR__ . '/logs') . '/error.log');
    }
    return $missing;
}

// Hàm phân trang
function paginate(int $totalItems, int $page, int $perPage): array {
    $totalPages = (int)ceil($totalItems / $perPage);
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;
    return [
        'page' => $page,
        'perPage' => $perPage,
        'totalItems' => $totalItems,
        'totalPages' => $totalPages,
        'offset' => $offset,
        'hasPrev' => $page > 1,
        'hasNext' => $page < $totalPages
    ];
}
