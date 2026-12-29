<?php
// =============================================================================
// Node.js Backend Adapter (Phương án B)
// Tích hợp gọi API backend qua Node.js/Render
// Được sử dụng khi APP_MODE = 'B'
// =============================================================================

class NodeJsBackendAdapter implements IntegrationInterface {
    private array $config;
    private bool $connected = false;

    public function __construct(array $config = []) {
        $this->config = $config;
    }

    public function connect(array $config): bool {
        $this->config = array_merge($this->config, $config);
        $this->connected = !empty($this->config['api_url'] ?? '');
        return $this->connected;
    }

    public function sendData(string $endpoint, array $data): array {
        if (!$this->connected) {
            return ['success' => false, 'message' => 'Chưa kết nối Node.js Backend.'];
        }
        $url = rtrim($this->config['api_url'], '/') . '/' . ltrim($endpoint, '/');

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . ($this->config['api_key'] ?? '')
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            return ['success' => false, 'message' => 'Lỗi kết nối Node.js Backend: ' . curl_error($ch)];
        }

        return [
            'success' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'data' => json_decode($response, true) ?? [],
            'message' => 'Đã gửi dữ liệu đến Node.js Backend.'
        ];
    }

    public function getData(string $endpoint, array $params = []): array {
        if (!$this->connected) {
            return ['success' => false, 'message' => 'Chưa kết nối Node.js Backend.'];
        }
        $url = rtrim($this->config['api_url'], '/') . '/' . ltrim($endpoint, '/') . '?' . http_build_query($params);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . ($this->config['api_key'] ?? '')
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            return ['success' => false, 'message' => 'Lỗi kết nối Node.js Backend: ' . curl_error($ch)];
        }

        return [
            'success' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'data' => json_decode($response, true) ?? [],
            'message' => 'Đã lấy dữ liệu từ Node.js Backend.'
        ];
    }

    public function isActive(): bool {
        return $this->connected;
    }
}
