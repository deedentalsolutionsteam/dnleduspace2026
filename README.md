# UMP | Dental CAx Technology - Course Portal

Hệ thống cổng quản lý khóa học cho môn **UMP | Dental CAx Technology** (Phương án A).

## Kiến trúc
- **Frontend/Backend**: PHP 8.x + MySQL (tương thích InfinityFree).
- **Tích hợp**: Lưu trữ URL Google Classroom, Gemini, NotebookLM dưới dạng liên kết chuyển hướng.
- **Khả năng chuyển dịch**: Sử dụng mẫu thiết kế Adapter (`IntegrationFactory`) để sẵn sàng chuyển sang Phương án B (gọi API backend qua Node.js/Render) mà không cần sửa giao diện.

## Triển khai
1. Import `setup.sql` vào MySQL.
2. Copy `config.php.example` thành `config.php` và điền thông tin DB.
3. Upload lên thư mục `htdocs` của InfinityFree.
