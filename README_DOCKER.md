# 🐳 Docker - Hướng dẫn chạy môi trường local

Tài liệu này hướng dẫn bạn chạy dự án **UMP | Dental CAx Technology - Course Portal** trên Docker để mô phỏng môi trường phát triển local.

## 📋 Yêu cầu hệ thống

- [Docker](https://www.docker.com/get-started) (phiên bản 20.10+)
- [Docker Compose](https://docs.docker.com/compose/install/) (phiên bản 2.0+)
- Ít nhất 2GB RAM trống

## 🚀 Khởi động nhanh

### Bước 1: Clone repository (nếu chưa có)

```bash
git clone https://github.com/deedentalsolutionsteam/dnleduspace2026.git
cd dnleduspace2026
```

### Bước 2: Sao chép file cấu hình

```bash
cp config.php.example config.php
```

Mở file `config.php` và chỉnh sửa thông tin kết nối DB theo định dạng Docker:

```php
define('DB_HOST', 'db');              // Tên service MySQL trong docker-compose
define('DB_NAME', 'dental_cax');
define('DB_USER', 'dental_user');
define('DB_PASS', 'dental_pass');
define('DB_CHARSET', 'utf8mb4');
define('BASE_URL', 'http://localhost:8080');
define('APP_MODE', 'A');
define('DEBUG_MODE', true);
```

> **Lưu ý:** `DB_HOST` phải là `db` (tên service MySQL trong `docker-compose.yml`), không phải `localhost`.

### Bước 3: Khởi động các container

```bash
# Build và khởi động tất cả các service
docker-compose up -d --build
```

Lần đầu tiên sẽ kéo images và build container (có thể mất vài phút).

### Bước 4: Import cơ sở dữ liệu (nếu cần)

Nếu cơ sở dữ liệu không được import tự động qua `setup.sql`, bạn có thể import thủ công:

```bash
# Truy cập vào container MySQL
docker exec -i dental-cax-db mysql -u root -proot dental_cax < setup.sql
```

Hoặc truy cập phpMyAdmin: `http://localhost:8081` và import file `setup.sql`.

### Bước 5: Truy cập ứng dụng

| Dịch vụ | URL | Mô tả |
|---------|-----|-------|
| Ứng dụng web | `http://localhost:8080` | Trang chủ Course Portal |
| phpMyAdmin | `http://localhost:8081` | Quản trị cơ sở dữ liệu |
| MySQL (direct) | `localhost:3306` | Kết nối trực tiếp từ host |

## 👤 Tài khoản mặc định

| Tài khoản | Mật khẩu | Vai trò |
|-----------|----------|---------|
| `admin` | `admin123` | Super Admin |

## 🛠️ Các lệnh Docker hữu ích

| Lệnh | Mô tả |
|------|-------|
| `docker-compose up -d` | Khởi động tất cả container (chế độ nền) |
| `docker-compose down` | Dừng và xóa tất cả container |
| `docker-compose logs -f` | Xem log real-time của tất cả container |
| `docker-compose logs -f web` | Xem log của container web |
| `docker-compose exec web bash` | Truy cập terminal trong container web |
| `docker-compose exec db mysql -u root -proot` | Truy cập MySQL client |
| `docker-compose ps` | Xem trạng thái các container |
| `docker-compose restart` | Khởi động lại tất cả container |

## 🔧 Truy cập vào container

```bash
# Truy cập terminal container web (chạy lệnh PHP, composer, v.v.)
docker-compose exec web bash

# Ví dụ: Kiểm tra cú pháp PHP
php -l index.php

# Ví dụ: Clear cache (nếu có)
rm -rf logs/*.log
```

## 📁 Cấu trúc thư mục khi chạy Docker

```
dnleduspace2026/
├── Dockerfile
├── docker-compose.yml
├── .dockerignore
├── README_DOCKER.md
├── config.php          # Tạo từ config.php.example
├── setup.sql           # Import tự động khi container db khởi động lần đầu
├── index.php
├── login.php
├── ...
├── logs/               # Volume - lưu nhật ký hoạt động
├── uploads/            # Volume - lưu file tải lên
└── admin/              # Trang quản trị
```

## 🐛 Troubleshooting

### Lỗi kết nối cơ sở dữ liệu
```bash
# Kiểm tra container db có chạy không
docker-compose ps

# Kiểm tra log database
docker-compose logs db

# Kiểm tra kết nối từ container web
docker-compose exec web ping db
```

### Lỗi quyền限制 thư mục logs/uploads
```bash
docker-compose exec web chmod -R 777 /var/www/html/logs
docker-compose exec web chmod -R 777 /var/www/html/uploads
```

### Xóa toàn bộ dữ liệu và khởi động lại từ đầu
```bash
docker-compose down -v  # Xóa container và volume (dữ liệu DB sẽ bị xóa)
docker-compose up -d --build
```

### Cập nhật code sau khi sửa
```bash
# Nếu sử dụng volume (đã cấu hình trong docker-compose.yml), code sẽ tự đồng bộ
# Không cần rebuild container
docker-compose restart web
```

## 🛑 Dừng tất cả

```bash
docker-compose down
```

Để xóa hoàn toàn (bao gồm volume dữ liệu MySQL):
```bash
docker-compose down -v
```
