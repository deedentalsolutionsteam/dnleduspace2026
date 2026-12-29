<?php
// =============================================================================
// Mastodon Adapter
// Tích hợp trích dẫn bài đăng Mastodon làm tài liệu tham khảo xã hội
// =============================================================================

class MastodonAdapter implements IntegrationInterface {
    private array $config;
    private bool $connected = false;

    public function __construct(array $config = []) {
        $this->config = $config;
    }

    public function connect(array $config): bool {
        $this->config = array_merge($this->config, $config);
        $this->connected = true;
        return $this->connected;
    }

    public function sendData(string $endpoint, array $data): array {
        return [
            'success' => true,
            'url' => $endpoint,
            'message' => 'Mastodon post link ready.'
        ];
    }

    public function getData(string $endpoint, array $params = []): array {
        return [
            'success' => true,
            'url' => $endpoint,
            'message' => 'Mastodon post reference.'
        ];
    }

    public function isActive(): bool {
        return $this->connected;
    }
}
