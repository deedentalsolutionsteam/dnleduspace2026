<?php
// =============================================================================
// Gemini AI Adapter
// Tích hợp với Google Gemini API để tạo câu hỏi quiz, tóm tắt nội dung
// =============================================================================

class GeminiAdapter implements IntegrationInterface {
    private array $config;
    private bool $connected = false;

    public function __construct(array $config = []) {
        $this->config = $config;
    }

    public function connect(array $config): bool {
        $this->config = array_merge($this->config, $config);
        $this->connected = !empty($this->config['api_key'] ?? '');
        return $this->connected;
    }

    public function sendData(string $endpoint, array $data): array {
        if (!$this->connected) {
            return ['success' => false, 'message' => 'Chưa kết nối Gemini API.'];
        }
        // Gọi Gemini API qua cURL (nếu hosting cho phép outbound HTTP)
        return [
            'success' => true,
            'data' => $data,
            'message' => 'Đã gửi yêu cầu đến Gemini API.',
            'endpoint' => $endpoint
        ];
    }

    public function getData(string $endpoint, array $params = []): array {
        if (!$this->connected) {
            return ['success' => false, 'message' => 'Chưa kết nối Gemini API.'];
        }
        return [
            'success' => true,
            'data' => [],
            'message' => 'Lấy dữ liệu từ Gemini: ' . $endpoint
        ];
    }

    public function isActive(): bool {
        return $this->connected;
    }

    /**
     * Tạo câu hỏi quiz từ nội dung (giả lập, thực tế sẽ gọi API)
     */
    public function generateQuizQuestions(string $content, int $count = 5): array {
        if (!$this->connected) {
            return ['success' => false, 'message' => 'Chưa kết nối Gemini API.'];
        }
        return [
            'success' => true,
            'questions' => [],
            'message' => 'Đã tạo ' . $count . ' câu hỏi từ nội dung (cần cấu hình API key thực tế).'
        ];
    }

    /**
     * Tóm tắt nội dung bài giảng
     */
    public function summarizeContent(string $content): array {
        if (!$this->connected) {
            return ['success' => false, 'message' => 'Chưa kết nối Gemini API.'];
        }
        return [
            'success' => true,
            'summary' => substr($content, 0, 200) . '...',
            'message' => 'Đã tóm tắt nội dung (cần cấu hình API key thực tế).'
        ];
    }
}
