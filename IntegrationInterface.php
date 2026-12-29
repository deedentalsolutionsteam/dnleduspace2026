<?php
// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Integration Interface - Giao diện chung cho tất cả tích hợp bên thứ ba
// Mẫu thiết kế Adapter
// =============================================================================

interface IntegrationInterface {
    /**
     * Kết nối đến dịch vụ bên thứ ba
     */
    public function connect(array $config): bool;

    /**
     * Gửi dữ liệu đến dịch vụ bên thứ ba
     */
    public function sendData(string $endpoint, array $data): array;

    /**
     * Lấy dữ liệu từ dịch vụ bên thứ ba
     */
    public function getData(string $endpoint, array $params = []): array;

    /**
     * Kiểm tra dịch vụ có hoạt động không
     */
    public function isActive(): bool;
}
