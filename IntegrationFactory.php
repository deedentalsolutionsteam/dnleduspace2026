<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Integration Factory - Nhà máy tạo Adapter
// Mẫu thiết kế Factory + Adapter
// Cho phép chuyển đổi giữa Phương án A (PHP+MySQL) và Phương án B (Node.js/Render)
// mà không cần sửa giao diện
// =============================================================================

require_once __DIR__ . '/IntegrationInterface.php';
require_once __DIR__ . '/GoogleClassroomAdapter.php';
require_once __DIR__ . '/GeminiAdapter.php';
require_once __DIR__ . '/NotebookLMAdapter.php';
require_once __DIR__ . '/NodeJsBackendAdapter.php';
require_once __DIR__ . '/YouTubeAdapter.php';
require_once __DIR__ . '/MastodonAdapter.php';
require_once __DIR__ . '/GitHubAdapter.php';

class IntegrationFactory {
    /**
     * Tạo đối tượng Adapter phù hợp với loại tích hợp
     *
     * @param string $type Loại tích hợp: google_classroom, gemini, notebooklm, nodejs_backend, youtube, mastodon, github
     * @param array $config Cấu hình kết nối
     * @return IntegrationInterface
     * @throws InvalidArgumentException Nếu loại tích hợp không được hỗ trợ
     */
    public static function create(string $type, array $config = []): IntegrationInterface {
        switch (strtolower($type)) {
            case 'google_classroom':
                return new GoogleClassroomAdapter($config);
            case 'gemini':
                return new GeminiAdapter($config);
            case 'notebooklm':
                return new NotebookLMAdapter($config);
            case 'nodejs_backend':
                return new NodeJsBackendAdapter($config);
            case 'youtube':
                return new YouTubeAdapter($config);
            case 'mastodon':
                return new MastodonAdapter($config);
            case 'github':
                return new GitHubAdapter($config);
            default:
                throw new InvalidArgumentException("Loại tích hợp không được hỗ trợ: $type");
        }
    }

    /**
     * Lấy danh sách các loại tích hợp được hỗ trợ
     */
    public static function getSupportedTypes(): array {
        return [
            'google_classroom' => 'Google Classroom',
            'gemini' => 'Google Gemini AI',
            'notebooklm' => 'Google NotebookLM',
            'nodejs_backend' => 'Node.js Backend (Phương án B)',
            'youtube' => 'YouTube',
            'mastodon' => 'Mastodon',
            'github' => 'GitHub'
        ];
    }
}
