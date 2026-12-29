<?php
// =============================================================================
// YouTube Adapter
// Tích hợp video YouTube làm học liệu ngoài
// =============================================================================

class YouTubeAdapter implements IntegrationInterface {
    private array $config;
    private bool $connected = false;

    public function __construct(array $config = []) {
        $this->config = $config;
    }

    public function connect(array $config): bool {
        $this->config = array_merge($this->config, $config);
        $this->connected = true; // YouTube không cần API key để embed
        return $this->connected;
    }

    public function sendData(string $endpoint, array $data): array {
        return [
            'success' => true,
            'embed_url' => $this->getEmbedUrl($endpoint),
            'message' => 'YouTube video ready for embedding.'
        ];
    }

    public function getData(string $endpoint, array $params = []): array {
        return [
            'success' => true,
            'video_id' => $this->extractVideoId($endpoint),
            'embed_url' => $this->getEmbedUrl($endpoint),
            'message' => 'YouTube video info.'
        ];
    }

    public function isActive(): bool {
        return $this->connected;
    }

    public function extractVideoId(string $url): ?string {
        preg_match('/(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches);
        return $matches[1] ?? null;
    }

    public function getEmbedUrl(string $url): string {
        $videoId = $this->extractVideoId($url);
        return $videoId ? 'https://www.youtube.com/embed/' . $videoId : $url;
    }
}
