<?php
// =============================================================================
// GitHub Adapter
// Tích hợp repository GitHub làm tài liệu thực hành lập trình/CAx
// =============================================================================

class GitHubAdapter implements IntegrationInterface {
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
            'repo_url' => $endpoint,
            'message' => 'GitHub repository link ready.'
        ];
    }

    public function getData(string $endpoint, array $params = []): array {
        return [
            'success' => true,
            'repo_url' => $endpoint,
            'message' => 'GitHub repository reference.'
        ];
    }

    public function isActive(): bool {
        return $this->connected;
    }
}
