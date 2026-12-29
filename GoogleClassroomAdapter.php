<?php
// =============================================================================
// Google Classroom Adapter
// Tích hợp chuyển hướng đến Google Classroom
// =============================================================================

class GoogleClassroomAdapter implements IntegrationInterface {
    private array $config;
    private bool $connected = false;

    public function __construct(array $config = []) {
        $this->config = $config;
    }

    public function connect(array $config): bool {
        $this->config = array_merge($this->config, $config);
        $this->connected = !empty($this->config['classroom_url'] ?? '');
        return $this->connected;
    }

    public function sendData(string $endpoint, array $data): array {
        if (!$this->connected) {
            return ['success' => false, 'message' => 'Chưa kết nối Google Classroom.'];
        }
        // Chuyển hướng đến Google Classroom URL
        return [
            'success' => true,
            'redirect_url' => $this->config['classroom_url'] . '/' . $endpoint,
            'message' => 'Đang chuyển hướng đến Google Classroom...'
        ];
    }

    public function getData(string $endpoint, array $params = []): array {
        if (!$this->connected) {
            return ['success' => false, 'message' => 'Chưa kết nối Google Classroom.'];
        }
        return [
            'success' => true,
            'data' => [],
            'message' => 'Lấy dữ liệu từ Google Classroom: ' . $endpoint
        ];
    }

    public function isActive(): bool {
        return $this->connected;
    }

    public function getClassroomUrl(): string {
        return $this->config['classroom_url'] ?? '';
    }
}
