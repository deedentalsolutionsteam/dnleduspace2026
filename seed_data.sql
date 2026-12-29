-- =============================================================================
# UMP | Dental CAx Technology - Course Portal
# SEED DATA - Dữ liệu giả (Dummy Data) cho kiểm thử
# Chạy sau setup.sql để populate dữ liệu test
# =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- =============================================================================
-- 1. NGƯỜI DÙNG (Users) - 25 người dùng mẫu
-- =============================================================================

-- Super Admin (mật khẩu: admin123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('admin', 'admin@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nguyễn Văn Admin', '0901234567', 'active', 1, '2026-01-01 08:00:00');

-- Re trường (mật khẩu: rector123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('rector', 'rector@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Trần Thị Hiệu Trưởng', '0912345678', 'active', 1, '2026-01-02 08:00:00');

-- Trưởng nhóm đại học (mật khẩu: grouplead123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('grouplead', 'lead@dentalcax-group.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lê Văn Nhóm Đại Học', '0923456789', 'active', 1, '2026-01-03 08:00:00');

-- Trưởng khoa (mật khẩu: dean123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('dean', 'dean@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Phạm Thị Trưởng Khoa', '0934567890', 'active', 1, '2026-01-04 08:00:00');

-- Trưởng bộ môn (mật khẩu: depthead123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('depthead', 'head@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Hoàng Văn Trưởng Bộ Môn', '0945678901', 'active', 1, '2026-01-05 08:00:00');

-- Trưởng nhóm chuyên môn (mật khẩu: groupleadsubj123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('subjlead', 'subjlead@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Võ Thị Trưởng Nhóm Chuyên Môn', '0956789012', 'active', 1, '2026-01-06 08:00:00');

-- Giáo sư / Trưởng ban giảng huấn (mật khẩu: prof123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('professor', 'prof@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GS. Nguyễn Văn Giáo Sư', '0967890123', 'active', 1, '2026-01-07 08:00:00');

-- Giảng viên 1 (mật khẩu: lecturer123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('lecturer1', 'lecturer1@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lê Thị Giảng Viên 1', '0978901234', 'active', 1, '2026-01-08 08:00:00');

-- Giảng viên 2 (mật khẩu: lecturer123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('lecturer2', 'lecturer2@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Trần Văn Giảng Viên 2', '0989012345', 'active', 1, '2026-01-09 08:00:00');

-- Giáo viên 1 (mật khẩu: teacher123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('teacher1', 'teacher1@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Phan Thị Giáo Viên 1', '0990123456', 'active', 1, '2026-01-10 08:00:00');

-- Giáo viên 2 (mật khẩu: teacher123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('teacher2', 'teacher2@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Đặng Văn Giáo Viên 2', '0901234568', 'active', 1, '2026-01-11 08:00:00');

-- Trợ giảng 1 (mật khẩu: ta123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('ta1', 'ta1@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bùi Thị Trợ Giảng 1', '0912345679', 'active', 1, '2026-01-12 08:00:00');

-- Trợ giảng 2 (mật khẩu: ta123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('ta2', 'ta2@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lý Văn Trợ Giảng 2', '0923456780', 'active', 1, '2026-01-13 08:00:00');

-- Sinh viên 1-10 (mật khẩu: student123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `phone`, `status`, `email_verified`, `created_at`) VALUES
('sv001', 'sv001@student.dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nguyễn Văn A', '0934567891', 'active', 1, '2026-01-14 08:00:00'),
('sv002', 'sv002@student.dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Trần Thị B', '0945678902', 'active', 1, '2026-01-14 08:01:00'),
('sv003', 'sv003@student.dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lê Văn C', '0956789013', 'active', 1, '2026-01-14 08:02:00'),
('sv004', 'sv004@student.dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Phạm Thị D', '0967890124', 'active', 1, '2026-01-14 08:03:00'),
('sv005', 'sv005@student.dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Hoàng Văn E', '0978901235', 'active', 1, '2026-01-14 08:04:00'),
('sv006', 'sv006@student.dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Võ Thị F', '0989012346', 'active', 1, '2026-01-14 08:05:00'),
('sv007', 'sv007@student.dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Đặng Văn G', '0990123457', 'active', 1, '2026-01-14 08:06:00'),
('sv008', 'sv008@student.dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bùi Thị H', '0901234569', 'active', 1, '2026-01-14 08:07:00'),
('sv009', 'sv009@student.dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Lý Văn I', '0912345680', 'active', 1, '2026-01-14 08:08:00'),
('sv010', 'sv010@student.dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nguyễn Thị K', '0923456781', 'active', 1, '2026-01-14 08:09:00');

-- =============================================================================
-- 2. USER_ROLES - Gán vai trò cho người dùng
-- =============================================================================

-- Lấy role IDs từ setup.sql (đã có sẵn)
-- ROLE_UNIVERSITY_GROUP_LEAD = 1, ROLE_SUPER_ADMIN = 2, ROLE_UNIVERSITY_RECTOR = 3,
-- ROLE_FACULTY_DEAN = 4, ROLE_DEPT_HEAD = 5, ROLE_SUBJECT_GROUP_LEAD = 6,
-- ROLE_PROFESSOR = 7, ROLE_LECTURER = 8, ROLE_TEACHER = 9, ROLE_TA = 10,
-- ROLE_STUDENT = 11, ROLE_GUEST = 12

INSERT INTO `user_roles` (`user_id`, `role_id`, `organization_type`, `organization_id`, `granted_by`, `granted_at`) VALUES
(1, 2, 'university', NULL, 1, '2026-01-01 08:00:00'), -- admin = Super Admin
(2, 3, 'university', NULL, 1, '2026-01-02 08:00:00'), -- rector = Re trường
(3, 1, 'university_group', NULL, 1, '2026-01-03 08:00:00'), -- grouplead = Trưởng nhóm đại học
(4, 4, 'university', NULL, 1, '2026-01-04 08:00:00'), -- dean = Trưởng khoa
(5, 5, 'university', NULL, 1, '2026-01-05 08:00:00'), -- depthead = Trưởng bộ môn
(6, 6, 'university', NULL, 1, '2026-01-06 08:00:00'), -- subjlead = Trưởng nhóm chuyên môn
(7, 7, 'university', NULL, 1, '2026-01-07 08:00:00'), -- professor = Giáo sư
(8, 8, 'university', NULL, 1, '2026-01-08 08:00:00'), -- lecturer1 = Giảng viên
(9, 8, 'university', NULL, 1, '2026-01-09 08:00:00'), -- lecturer2 = Giảng viên
(10, 9, 'university', NULL, 1, '2026-01-10 08:00:00'), -- teacher1 = Giáo viên
(11, 9, 'university', NULL, 1, '2026-01-11 08:00:00'), -- teacher2 = Giáo viên
(12, 10, 'university', NULL, 1, '2026-01-12 08:00:00'), -- ta1 = Trợ giảng
(13, 10, 'university', NULL, 1, '2026-01-13 08:00:00'), -- ta2 = Trợ giảng
(14, 11, 'university', NULL, 1, '2026-01-14 08:00:00'), -- sv001 = Sinh viên
(15, 11, 'university', NULL, 1, '2026-01-14 08:01:00'), -- sv002 = Sinh viên
(16, 11, 'university', NULL, 1, '2026-01-14 08:02:00'), -- sv003 = Sinh viên
(17, 11, 'university', NULL, 1, '2026-01-14 08:03:00'), -- sv004 = Sinh viên
(18, 11, 'university', NULL, 1, '2026-01-14 08:04:00'), -- sv005 = Sinh viên
(19, 11, 'university', NULL, 1, '2026-01-14 08:05:00'), -- sv006 = Sinh viên
(20, 11, 'university', NULL, 1, '2026-01-14 08:06:00'), -- sv007 = Sinh viên
(21, 11, 'university', NULL, 1, '2026-01-14 08:07:00'), -- sv008 = Sinh viên
(22, 11, 'university', NULL, 1, '2026-01-14 08:08:00'), -- sv009 = Sinh viên
(23, 11, 'university', NULL, 1, '2026-01-14 08:09:00'); -- sv010 = Sinh viên

-- =============================================================================
-- 3. CẤU TRÚC TỔ CHỨC (Universities, Faculties, Departments, Subject Groups)
-- =============================================================================

-- Nhóm đại học
INSERT INTO `university_groups` (`name`, `code`, `type`, `description`, `created_by`, `created_at`) VALUES
('Nhóm Đại học CAx Quốc gia', 'CAX-UG-001', 'mixed', 'Nhóm các trường đại học đào tạo CAx trong và ngoài nước', 1, '2026-01-01 09:00:00');

-- Trường đại học
INSERT INTO `universities` (`university_group_id`, `name`, `code`, `country`, `is_member`, `address`, `phone`, `email`, `website`, `status`, `created_at`) VALUES
(1, 'Đại học Bách Khoa Thành phố Hồ Chí Minh', 'HCMUT', 'Vietnam', 1, '268 Lý Thường Kiệt, Quận 10, TP.HCM', '02838654567', 'info@hcmut.edu.vn', 'https://hcmut.edu.vn', 'active', '2026-01-01 09:30:00'),
(1, 'Đại học Quốc gia Hà Nội', 'VNU', 'Vietnam', 1, '144 Xuân Thủy, Cầu Giấy, Hà Nội', '02438654567', 'info@vnu.edu.vn', 'https://vnu.edu.vn', 'active', '2026-01-01 09:35:00');

-- Khoa
INSERT INTO `faculties` (`university_id`, `name`, `code`, `dean_user_id`, `description`, `status`, `created_at`) VALUES
(1, 'Khoa Công nghệ Thông tin', 'CNTT', 4, 'Khoa đào tạo công nghệ thông tin và CAx', 'active', '2026-01-01 10:00:00'),
(1, 'Khoa Nha khoa Công nghệ Cao', 'NKCC', 4, 'Khoa đào tạo nha khoa ứng dụng công nghệ cao', 'active', '2026-01-01 10:05:00');

-- Bộ môn
INSERT INTO `departments` (`faculty_id`, `name`, `code`, `head_user_id`, `description`, `status`, `created_at`) VALUES
(1, 'Bộ môn Công nghệ Thiết kế', 'CT', 5, 'Bộ môn đào tạo công nghệ thiết kế CAx', 'active', '2026-01-01 10:30:00'),
(1, 'Bộ môn Công nghệ Sản xuất', 'CSX', 5, 'Bộ môn đào tạo công nghệ sản xuất CAx', 'active', '2026-01-01 10:35:00');

-- Nhóm chuyên môn
INSERT INTO `subject_groups` (`department_id`, `name`, `code`, `lead_user_id`, `description`, `status`, `created_at`) VALUES
(1, 'Nhóm CAx Thiết kế Nha khoa', 'CAX-D', 6, 'Nhóm chuyên môn CAx thiết kế nha khoa', 'active', '2026-01-01 11:00:00'),
(1, 'Nhóm CAx Sản xuất Gia công', 'CAX-M', 6, 'Nhóm chuyên môn CAx sản xuất gia công', 'active', '2026-01-01 11:05:00'),
(2, 'Nhóm Nha khoa Số', 'DN-D', 6, 'Nhóm chuyên môn nha khoa số', 'active', '2026-01-01 11:10:00');

-- Ban giảng huấn
INSERT INTO `teaching_boards` (`organization_type`, `organization_id`, `board_name`, `head_user_id`, `description`, `status`, `created_at`) VALUES
('faculty', 1, 'Ban giảng huấn Khoa Công nghệ Thông tin', 7, 'Ban giảng huấn quản lý giảng dạy khoa CNTT', 'active', '2026-01-01 12:00:00'),
('department', 1, 'Ban giảng huấn Bộ môn Công nghệ Thiết kế', 7, 'Ban giảng huấn quản lý giảng dạy bộ môn CT', 'active', '2026-01-01 12:05:00');

-- Thành viên ban giảng huấn
INSERT INTO `teaching_board_members` (`board_id`, `user_id`, `role_in_board`, `assigned_from`, `status`) VALUES
(1, 7, 'professor', '2026-01-01', 'active'),
(1, 8, 'lecturer', '2026-01-01', 'active'),
(1, 9, 'lecturer', '2026-01-01', 'active'),
(1, 10, 'teacher', '2026-01-01', 'active'),
(1, 11, 'teacher', '2026-01-01', 'active'),
(1, 12, 'ta', '2026-01-01', 'active'),
(1, 13, 'ta', '2026-01-01', 'active'),
(2, 7, 'professor', '2026-01-01', 'active'),
(2, 8, 'lecturer', '2026-01-01', 'active'),
(2, 10, 'teacher', '2026-01-01', 'active');

-- =============================================================================
-- 4. CHƯƠNG TRÌNH ĐÀO TẠO (Curriculum)
-- =============================================================================

-- Chương trình khung
INSERT INTO `curriculum_frameworks` (`university_id`, `faculty_id`, `framework_name`, `framework_code`, `total_credits`, `duration_years`, `description`, `status`, `created_by`, `created_at`) VALUES
(1, 1, 'Chương trình đào tạo Công nghệ CAx 2026', 'CAX-2026', 120, 4, 'Chương trình đào tạo Cao đẳng/Cao học Công nghệ CAx', 'active', 4, '2026-01-01 13:00:00');

-- Cấu trúc chương trình
INSERT INTO `curriculum_structures` (`framework_id`, `group_name`, `group_code`, `min_credits`, `max_credits`, `is_required`, `description`) VALUES
(1, 'Môn lý thuyết', 'THEORY', 60, 60, 1, 'Nhóm môn lý thuyết cơ bản'),
(1, 'Môn thực hành', 'PRACTICE', 30, 30, 1, 'Nhóm môn thực hành phòng lab'),
(1, 'Thực tập thực địa', 'INTERNSHIP', 12, 12, 1, 'Thực tập tại doanh nghiệp'),
(1, 'Đồ án môn học', 'PROJECT', 10, 10, 1, 'Đồ án kết thúc môn học'),
(1, 'Hội thảo chuyên đề', 'SEMINAR', 4, 4, 1, 'Hội thảo với chuyên gia khách mời'),
(1, 'Nghiên cứu khoa học', 'RESEARCH', 4, 8, 0, 'Dự án nghiên cứu khoa học (tùy chọn)');

-- Mục tiêu đào tạo
INSERT INTO `program_objectives` (`university_id`, `faculty_id`, `objective_code`, `objective_name`, `objective_description`, `created_by`, `created_at`) VALUES
(1, 1, 'PO1', 'Áp dụng công nghệ CAx', 'Sinh viên có khả năng áp dụng phần mềm CAx vào thiết kế và sản xuất nha khoa', 4, '2026-01-01 13:30:00'),
(1, 1, 'PO2', 'Nghiên cứu khoa học', 'Sinh viên có khả năng thực hiện nghiên cứu khoa học cơ bản', 4, '2026-01-01 13:35:00');

-- Chuẩn năng lực đầu ra
INSERT INTO `learning_outcomes` (`university_id`, `faculty_id`, `outcome_code`, `outcome_name`, `outcome_description`, `outcome_type`, `bloom_level`, `created_by`, `created_at`) VALUES
(1, 1, 'LO1', 'Thiết kế CAx cơ bản', 'Có thể thiết kế mô hình 3D cơ bản bằng phần mềm CAx', 'specific', 'apply', 4, '2026-01-01 13:40:00'),
(1, 1, 'LO2', 'Thiết kế CAx nâng cao', 'Có thể thiết kế mô hình 3D phức tạp cho nha khoa số', 'specific', 'create', 4, '2026-01-01 13:45:00'),
(1, 1, 'LO3', 'Nghiên cứu', 'Có thể thực hiện nghiên cứu khoa học cơ bản', 'specific', 'analyze', 4, '2026-01-01 13:50:00');

-- Áp dung năng lực ↔ Mục tiêu
INSERT INTO `objective_outcome_mapping` (`objective_id`, `outcome_id`) VALUES
(1, 1),
(1, 2),
(2, 3);

-- =============================================================================
-- 5. MÔN HỌC & HỌC PHẦN (Courses & Course Components)
-- =============================================================================

-- Môn học
INSERT INTO `courses` (`subject_group_id`, `course_code`, `course_name`, `description`, `credits`, `course_level`, `status`, `created_by`, `created_at`) VALUES
(1, 'CAx101', 'CAx Cơ bản', 'Môn học giới thiệu phần mềm CAx cơ bản, thiết kế 2D/3D đơn giản', 3, 'foundation', 'active', 8, '2026-01-01 14:00:00'),
(1, 'CAx201', 'CAx Thiết kế Nha khoa', 'Thiết kế sản phẩm nha khoa bằng CAx, crown, bridge, implant', 4, 'core', 'active', 8, '2026-01-01 14:05:00'),
(1, 'CAx301', 'CAx Nâng cao', 'Thiết kế CAx phức tạp, giả tạo, mô phỏng', 4, 'advanced', 'active', 9, '2026-01-01 14:10:00'),
(3, 'DN101', 'Nha khoa Số', 'Ứng dụng công nghệ số trong nha khoa, CAD/CAM', 3, 'core', 'active', 8, '2026-01-01 14:15:00');

-- Loại học phần (đã có trong setup.sql, thêm dữ liệu nếu cần)
-- component_types đã có: theory, practice, internship, project, seminar, research

-- Học phần cho CAx101
INSERT INTO `course_components` (`course_id`, `component_type_id`, `component_code`, `component_name`, `credits`, `lecture_hours`, `practice_hours`, `self_study_hours`, `semester`, `is_mandatory`, `prerequisite_component_ids`, `status`, `created_by`, `created_at`) VALUES
(1, 1, 'CAx101-TH', 'Lý thuyết CAx Cơ bản', 2, 30, 0, 30, 1, 1, NULL, 'active', 8, '2026-01-01 15:00:00'),
(1, 2, 'CAx101-PH', 'Thực hành CAx Cơ bản', 1, 0, 30, 15, 1, 1, NULL, 'active', 8, '2026-01-01 15:05:00'),
(1, 4, 'CAx101-DA', 'Đồ án CAx Cơ bản', 1, 0, 0, 30, 1, 1, NULL, 'active', 8, '2026-01-01 15:10:00');

-- Học phần cho CAx201
INSERT INTO `course_components` (`course_id`, `component_type_id`, `component_code`, `component_name`, `credits`, `lecture_hours`, `practice_hours`, `self_study_hours`, `semester`, `is_mandatory`, `prerequisite_component_ids`, `status`, `created_by`, `created_at`) VALUES
(2, 1, 'CAx201-TH', 'Lý thuyết CAx Thiết kế Nha khoa', 2, 30, 0, 30, 2, 1, NULL, 'active', 8, '2026-01-01 15:15:00'),
(2, 2, 'CAx201-PH', 'Thực hành CAx Thiết kế Nha khoa', 1, 0, 30, 15, 2, 1, NULL, 'active', 8, '2026-01-01 15:20:00'),
(2, 4, 'CAx201-DA', 'Đồ án Thiết kế Nha khoa', 1, 0, 0, 30, 2, 1, NULL, 'active', 8, '2026-01-01 15:25:00'),
(2, 5, 'CAx201-SM', 'Hội thảo CAx Nha khoa', 0, 10, 0, 5, 2, 1, NULL, 'active', 8, '2026-01-01 15:30:00');

-- Môn tiên quyết
INSERT INTO `course_prerequisites` (`course_id`, `prerequisite_course_id`, `prerequisite_type`, `min_grade`, `is_mandatory`) VALUES
(2, 1, 'and', 5.0, 1), -- CAx201 yêu cầu CAx101, điểm >= 5.0
(3, 2, 'and', 5.0, 1), -- CAx301 yêu cầu CAx201, điểm >= 5.0
(4, 1, 'or', 5.0, 1); -- DN101 yêu cầu CAx101 hoặc tương đương

-- Phân bổ thời lượng
INSERT INTO `course_time_allocation` (`course_id`, `lecture_hours`, `practice_hours`, `self_study_hours`, `updated_by`, `updated_at`) VALUES
(1, 30, 30, 45, 8, '2026-01-01 15:35:00'),
(2, 30, 30, 45, 8, '2026-01-01 15:40:00'),
(3, 45, 45, 60, 9, '2026-01-01 15:45:00'),
(4, 30, 30, 30, 8, '2026-01-01 15:50:00');

-- =============================================================================
-- 6. LỚP HỌC & ĐĂNG KÝ (Classes & Enrollments)
-- =============================================================================

-- Lớp học
INSERT INTO `classes` (`course_id`, `course_component_id`, `class_code`, `class_name`, `lecturer_id`, `teacher_id`, `ta_id`, `start_date`, `end_date`, `enrollment_key`, `max_students`, `group_type`, `status`, `created_at`) VALUES
(1, 1, 'CAx101-A', 'Lớp CAx Cơ bản A', 8, 10, 12, '2026-02-01', '2026-05-31', 'CAX101A2026', 40, 'theory', 'open', '2026-01-15 08:00:00'),
(1, 2, 'CAx101-LAB-A', 'Lớp Thực hành CAx Cơ bản A', 8, 10, 12, '2026-02-01', '2026-05-31', 'CAX101LA2026', 20, 'practice', 'open', '2026-01-15 08:05:00'),
(2, 1, 'CAx201-A', 'Lớp CAx Thiết kế Nha khoa A', 8, 11, 13, '2026-02-01', '2026-05-31', 'CAX201A2026', 30, 'theory', 'open', '2026-01-15 08:10:00'),
(2, 4, 'CAx201-PROJ-A', 'Lớp Đồ án CAx Nha khoa A', 8, NULL, 13, '2026-03-01', '2026-05-31', 'CAX201P2026', 25, 'project', 'open', '2026-01-15 08:15:00'),
(2, 5, 'CAx201-SEM-A', 'Lớp Hội thảo CAx Nha khoa A', 7, NULL, NULL, '2026-04-01', '2026-04-30', 'CAX201S2026', 50, 'seminar', 'open', '2026-01-15 08:20:00'),
(3, 1, 'CAx301-A', 'Lớp CAx Nâng cao A', 9, 11, 12, '2026-02-01', '2026-05-31', 'CAX301A2026', 25, 'theory', 'open', '2026-01-15 08:25:00');

-- Đăng ký học
INSERT INTO `enrollments` (`class_id`, `user_id`, `role_in_class`, `group_type`, `enrolled_at`, `status`) VALUES
(1, 14, 'student', 'theory', '2026-01-16 08:00:00', 'active'),
(1, 15, 'student', 'theory', '2026-01-16 08:01:00', 'active'),
(1, 16, 'student', 'theory', '2026-01-16 08:02:00', 'active'),
(1, 17, 'student', 'theory', '2026-01-16 08:03:00', 'active'),
(1, 18, 'student', 'theory', '2026-01-16 08:04:00', 'active'),
(2, 14, 'student', 'practice', '2026-01-16 08:05:00', 'active'),
(2, 15, 'student', 'practice', '2026-01-16 08:06:00', 'active'),
(2, 16, 'student', 'practice', '2026-01-16 08:07:00', 'active'),
(3, 14, 'student', 'theory', '2026-01-16 08:08:00', 'active'),
(3, 15, 'student', 'theory', '2026-01-16 08:09:00', 'active'),
(3, 16, 'student', 'theory', '2026-01-16 08:10:00', 'active'),
(3, 17, 'student', 'theory', '2026-01-16 08:11:00', 'active'),
(4, 14, 'student', 'project', '2026-03-05 08:00:00', 'active'),
(4, 15, 'student', 'project', '2026-03-05 08:01:00', 'active'),
(5, 14, 'student', 'seminar', '2026-04-05 08:00:00', 'active'),
(5, 15, 'student', 'seminar', '2026-04-05 08:01:00', 'active'),
(5, 16, 'student', 'seminar', '2026-04-05 08:02:00', 'active'),
(5, 17, 'student', 'seminar', '2026-04-05 08:03:00', 'active'),
(5, 18, 'student', 'seminar', '2026-04-05 08:04:00', 'active'),
(6, 14, 'student', 'theory', '2026-01-16 08:12:00', 'active'),
(6, 15, 'student', 'theory', '2026-01-16 08:13:00', 'active'),
(6, 16, 'student', 'theory', '2026-01-16 08:14:00', 'active');

-- =============================================================================
-- 7. MODULE & BÀI GIẢNG (Course Modules & Lessons)
-- =============================================================================

-- Modules
INSERT INTO `course_modules` (`class_id`, `title`, `description`, `module_order`, `start_date`, `end_date`, `status`, `created_at`) VALUES
(1, 'Tuần 1: Giới thiệu CAx', 'Giới thiệu phần mềm CAx, cài đặt, giao diện cơ bản', 1, '2026-02-01', '2026-02-07', 'published', '2026-01-20 08:00:00'),
(1, 'Tuần 2: Thiết kế 2D cơ bản', 'Vẽ phẳng, các công cụ vẽ 2D trong CAx', 2, '2026-02-08', '2026-02-14', 'published', '2026-01-20 08:05:00'),
(1, 'Tuần 3: Thiết kế 3D cơ bản', 'Mô hình hóa 3D, các công cụ tạo hình 3D', 3, '2026-02-15', '2026-02-21', 'published', '2026-01-20 08:10:00'),
(2, 'Tuần 1: Thiết kế Crown', 'Thiết kế corona răng bằng CAx', 1, '2026-02-01', '2026-02-07', 'published', '2026-01-20 08:15:00'),
(2, 'Tuần 2: Thiết kế Bridge', 'Thiết kế cầuמחבר răng', 2, '2026-02-08', '2026-02-14', 'published', '2026-01-20 08:20:00');

-- Bài giảng
INSERT INTO `lessons` (`module_id`, `title`, `content_type`, `content`, `file_url`, `video_url`, `lesson_order`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Bài 1.1: Giới thiệu CAx', 'text', '<p>CAx (Computer-Aided x) là công nghệ hỗ trợ thiết kế và sản xuất bằng máy tính. Trong môn học này, sinh viên sẽ học cách sử dụng phần mềm CAx để thiết kế sản phẩm nha khoa.</p>', NULL, NULL, 1, 'published', 8, '2026-01-20 08:30:00', '2026-01-20 08:30:00'),
(1, 'Bài 1.2: Cài đặt phần mềm CAx', 'video_url', NULL, NULL, 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 2, 'published', 8, '2026-01-20 08:35:00', '2026-01-20 08:35:00'),
(2, 'Bài 2.1: Các công cụ vẽ 2D', 'text', '<p>Học sinh học các công cụ vẽ: Line, Circle, Arc, Rectangle, Trim, Extend, Mirror, Offset...</p>', NULL, NULL, 1, 'published', 8, '2026-01-20 08:40:00', '2026-01-20 08:40:00'),
(2, 'Bài 2.2: Bài tập vẽ 2D', 'file', NULL, 'https://example.com/files/ca101-week2-exercise.pdf', NULL, 2, 'published', 8, '2026-01-20 08:45:00', '2026-01-20 08:45:00'),
(4, 'Bài 4.1: Thiết kế Crown số', 'text', '<p>Thiết kế corona răng toàn ceram bằng phần mềm CAx nha khoa số.</p>', NULL, NULL, 1, 'published', 8, '2026-01-20 08:50:00', '2026-01-20 08:50:00');

-- =============================================================================
-- 8. THÔNG BÁO (Announcements)
-- =============================================================================

INSERT INTO `course_announcements` (`class_id`, `user_id`, `title`, `content`, `is_pinned`, `created_at`) VALUES
(1, 8, 'Chào mừng sinh viên khóa CAx101-A', 'Chào mừng các bạn đến với khóa học CAx Cơ bản. Vui lòng kiểm tra lịch học và chuẩn bị máy tính cài đặt phần mềm CAx trước tuần đầu tiên.', 1, '2026-01-25 08:00:00'),
(1, 8, 'Nhắc nhớ nộp bài tập tuần 1', 'Các bạn vui lòng nộp bài tập vẽ 2D vào ngày 15/02/2026. Hạn nộp là 23:59.', 0, '2026-02-10 08:00:00'),
(3, 8, 'Lịch thi giữa kỳ CAx201', 'Thi giữa kỳ sẽ diễn ra vào ngày 20/03/2026, phòng máy 301.', 0, '2026-03-05 08:00:00'),
(5, 7, 'Hội thảo CAx Nha khoa - Kế hoạch', 'Hội thảo sẽ có ông GS. Nguyễn Văn A từ Nhật Bản giảng về CAD/CAM nha khoa số.', 1, '2026-03-20 08:00:00');

-- =============================================================================
-- 9. BÀI TẬP & ĐIỂM (Assignments, Submissions, Grades)
-- =============================================================================

-- Loại bài tập đã có trong setup.sql

-- Bài tập
INSERT INTO `assignments` (`class_id`, `module_id`, `assignment_type_id`, `title`, `description`, `max_points`, `due_date`, `allow_late_submission`, `late_penalty`, `status`, `created_by`, `created_at`) VALUES
(1, 1, 1, 'Bài tập Giới thiệu CAx', 'Viết tóm tắt về CAx và ứng dụng trong nha khoa (tối thiểu 500 từ)', 20, '2026-02-07 23:59:00', 1, 2, 'published', 8, '2026-02-01 08:00:00'),
(1, 2, 1, 'Bài tập vẽ 2D', 'Vẽ образec răng đơn giản bằng công cụ 2D của CAx', 30, '2026-02-14 23:59:00', 1, 2, 'published', 8, '2026-02-08 08:00:00'),
(2, 1, 1, 'Bài tập thiết kế Crown', 'Thiết kế corona răng toàn ceram', 50, '2026-02-07 23:59:00', 1, 5, 'published', 8, '2026-02-01 08:00:00'),
(4, 4, 4, 'Đồ án Thiết kế Nha khoa', 'Thiết kế bộ sản phẩm nha khoa hoàn chỉnh (crown + bridge + implant)', 100, '2026-05-15 23:59:00', 1, 10, 'published', 8, '2026-03-01 08:00:00'),
(5, 5, 5, 'Bài tham gia Hội thảo', 'Viết bài phản hồi sau hội thảo CAx Nha khoa', 10, '2026-04-15 23:59:00', 0, 0, 'published', 7, '2026-04-01 08:00:00');

-- Nộp bài
INSERT INTO `assignment_submissions` (`assignment_id`, `student_id`, `submission_text`, `file_url`, `submitted_at`, `is_late`, `attempt_number`) VALUES
(1, 14, 'CAx là công nghệ hỗ trợ thiết kế... (tóm tắt 600 từ)', NULL, '2026-02-06 14:30:00', 0, 1),
(1, 15, 'Tóm tắt CAx...', NULL, '2026-02-07 22:15:00', 0, 1),
(1, 16, NULL, 'https://example.com/submissions/sv003-ca101-week1.pdf', '2026-02-08 00:10:00', 1, 1),
(2, 14, NULL, 'https://example.com/submissions/sv001-ca101-week2.dxf', '2026-02-13 20:45:00', 0, 1),
(2, 15, NULL, 'https://example.com/submissions/sv002-ca101-week2.dxf', '2026-02-14 23:30:00', 0, 1),
(3, 14, NULL, 'https://example.com/submissions/sv001-crown.stl', '2026-02-06 18:20:00', 0, 1),
(4, 14, NULL, 'https://example.com/submissions/sv001-dental-project.zip', '2026-05-14 22:00:00', 0, 1),
(4, 15, NULL, 'https://example.com/submissions/sv002-dental-project.zip', '2026-05-15 00:30:00', 1, 1);

-- Điểm
INSERT INTO `grades` (`submission_id`, `points_earned`, `points_max`, `feedback`, `graded_by`, `graded_at`, `status`) VALUES
(1, 18, 20, 'Nội dung tốt, hiểu rõ cơ bản CAx. Có thể mở rộng thêm về ứng dụng nha khoa.', 8, '2026-02-08 09:00:00', 'published'),
(2, 25, 30, 'Vẽ 2D chính xác, nhưng chưa chú ý tỷ lệ.', 8, '2026-02-08 10:00:00', 'published'),
(3, 20, 30, 'Nộp trễ hạn, bị phạt 2 điểm theo quy định.', 8, '2026-02-09 08:30:00', 'published'),
(4, 28, 30, 'File DXF chính xác, tỷ lệ đẹp.', 8, '2026-02-14 21:00:00', 'published'),
(5, 28, 30, 'Tốt, đã nộp đúng hạn.', 8, '2026-02-14 21:05:00', 'published'),
(6, 45, 50, 'Thiết kế Crown đạt yêu cầu, chi tiết tốt.', 8, '2026-02-08 11:00:00', 'published'),
(7, 90, 100, 'Đồ án tốt, thiết kế hoàn chỉnh. Có thể cải thiện phần implant.', 8, '2026-05-16 09:00:00', 'published'),
(8, 85, 100, 'Nộp trễ, bị phạt 10 điểm. Nội dung tốt.', 8, '2026-05-16 09:30:00', 'published');

-- =============================================================================
-- 10. HỌC LIỆU NGOÀI (External Resources)
-- =============================================================================

-- Loại học liệu ngoài đã có trong setup.sql

INSERT INTO `external_resources` (`resource_type_id`, `title`, `description`, `url`, `embed_code`, `thumbnail_url`, `author_name`, `credibility_score`, `status`, `created_by`, `created_at`) VALUES
(1, 'CAx Tutorial cho người mới', 'Video hướng dẫn sử dụng CAx từ cơ bản đến nâng cao', 'https://www.youtube.com/watch?v=CAxTutorial2026', '<iframe width="560" height="315" src="https://www.youtube.com/embed/CAxTutorial2026" frameborder="0"></iframe>', 'https://img.youtube.com/vi/CAxTutorial2026/hqdefault.jpg', 'CAx Official Channel', 5, 'active', 8, '2026-01-20 09:00:00'),
(1, 'Thiết kế Nha khoa Số 2026', 'Kênh YouTube chuyên về CAD/CAM nha khoa', 'https://www.youtube.com/c/DigitalDentistry2026', NULL, NULL, 'Digital Dentistry VN', 4, 'active', 8, '2026-01-21 09:00:00'),
(2, 'Blog CAx Thiết kế', 'Bài viết chia sẻ kinh nghiệm thiết kế CAx', 'https://blog.caxdesign.vn/', NULL, NULL, 'CAx Design Blog', 4, 'active', 8, '2026-01-22 09:00:00'),
(3, 'Mastodon CAx Community', 'Cộng đồng CAx trên Mastodon', 'https://mastodon.social/@caxcommunity', NULL, NULL, 'CAx Community', 3, 'active', 8, '2026-01-23 09:00:00'),
(4, 'GitHub CAx Templates', 'Mẫu mã và template thiết kế CAx mở nguồn', 'https://github.com/cax-templates/dental', NULL, NULL, 'CAx Templates Org', 4, 'active', 8, '2026-01-24 09:00:00');

-- Liên kết học liệu ngoài với bài giảng
INSERT INTO `lesson_external_resources` (`lesson_id`, `external_resource_id`, `resource_order`, `is_required`) VALUES
(1, 1, 1, 1),
(1, 2, 2, 0),
(2, 3, 1, 0),
(4, 4, 1, 0),
(4, 5, 1, 0);

-- =============================================================================
-- 11. TÍCH HỢP NOTEBOOKLM
-- =============================================================================

INSERT INTO `notebooklm_integrations` (`class_id`, `notebooklm_notebook_id`, `notebooklm_notebook_name`, `api_endpoint`, `api_key_encrypted`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'nb-ca101-2026-001', 'Notebook CAx101-A 2026', 'https://notebooklm.google.com/api/v1', 'encrypted_key_ca101', 1, 8, '2026-01-25 08:00:00', '2026-01-25 08:00:00'),
(3, 'nb-ca201-2026-001', 'Notebook CAx201-A 2026', 'https://notebooklm.google.com/api/v1', 'encrypted_key_ca201', 1, 8, '2026-01-25 08:00:00', '2026-01-25 08:00:00');

INSERT INTO `notebooklm_notes` (`integration_id`, `lesson_id`, `title`, `content`, `summary`, `source_type`, `source_id`, `created_by`, `created_at`) VALUES
(1, 1, 'Tóm tắt Bài 1.1 - Giới thiệu CAx', 'Nội dung tóm tắt về CAx từ NotebookLM...', 'CAx là công nghệ hỗ trợ thiết kế...', 'lesson', 1, 8, '2026-01-26 08:00:00'),
(1, 2, 'Tóm tắt Bài 2.1 - Các công cụ vẽ 2D', 'Nội dung tóm tắt các công cụ vẽ 2D...', 'Line, Circle, Arc, Rectangle, Trim...', 'lesson', 3, 8, '2026-01-27 08:00:00');

INSERT INTO `notebooklm_sources` (`integration_id`, `source_title`, `source_url`, `source_type`, `imported_at`) VALUES
(1, 'CAx User Manual PDF', 'https://example.com/cax-manual.pdf', 'pdf', '2026-01-25 09:00:00'),
(1, 'CAx YouTube Channel', 'https://www.youtube.com/c/CAxOfficial', 'youtube', '2026-01-25 09:05:00'),
(2, 'CAx201 Design Guide', 'https://example.com/cax201-guide.pdf', 'pdf', '2026-01-26 09:00:00');

-- =============================================================================
-- 12. DIỄN ĐÀN (Forums & Posts)
-- =============================================================================

INSERT INTO `course_forums` (`class_id`, `title`, `description`, `is_pinned`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Thảo luận chung CAx101-A', 'Nơi sinh viên thảo luận về bài giảng, bài tập và nội dung khóa học', 1, 8, '2026-02-01 08:00:00', '2026-02-01 08:00:00'),
(1, 'Hỏi đáp về bài tập vẽ 2D', 'Hỏi đáp cụ thể về bài tập vẽ 2D tuần 2', 0, 8, '2026-02-08 08:00:00', '2026-02-08 08:00:00'),
(3, 'Thảo luận Thiết kế Nha khoa', 'Thảo luận về thiết kế crown, bridge, implant', 0, 8, '2026-02-01 08:00:00', '2026-02-01 08:00:00');

INSERT INTO `forum_posts` (`forum_id`, `parent_id`, `user_id`, `content`, `created_at`, `updated_at`) VALUES
(1, NULL, 14, 'Chào mọi người, em mới bắt đầu học CAx. Có ai có tài liệu thêm không ạ?', '2026-02-02 09:00:00', '2026-02-02 09:00:00'),
(1, 1, 15, 'Chào em, có thể xem kênh YouTube CAx Official trong phần tài liệu tham khảo ạ.', '2026-02-02 10:00:00', '2026-02-02 10:00:00'),
(1, NULL, 16, 'Ai biết cách xuất file STL từ CAx không? Em bị lỗi ở bước cuối.', '2026-02-03 14:00:00', '2026-02-03 14:00:00'),
(2, NULL, 17, 'Bài tập vẽ 2D nộp ở đomain ạ?', '2026-02-10 09:00:00', '2026-02-10 09:00:00'),
(2, 4, 8, 'Nộp qua hệ thống bài tập trên trang khóa học ạ. Hạn nộp 15/02/2026.', '2026-02-10 10:00:00', '2026-02-10 10:00:00');

-- =============================================================================
-- 13. LỊCH TRÌNH & NGUỒN LỰC (Timetables, Rooms, Resources)
-- =============================================================================

-- Tòa nhà
INSERT INTO `buildings` (`campus_id`, `building_name`, `address`, `status`, `created_at`) VALUES
(1, 'Tòa A - Công nghệ Thông tin', '268 Lý Thường Kiệt, Quận 10, TP.HCM', 'active', '2026-01-01 10:00:00'),
(1, 'Tòa B - Nha khoa', '268 Lý Thường Kiệt, Quận 10, TP.HCM', 'active', '2026-01-01 10:05:00');

-- Phòng học
INSERT INTO `rooms` (`building_id`, `room_name`, `room_type`, `capacity`, `equipment_list`, `status`, `created_at`) VALUES
(1, 'Phòng máy 301', 'computer_lab', 40, '["Máy tính 40台", "Máy chiếu", "Bảng trắng"]', 'active', '2026-01-01 10:10:00'),
(1, 'Phòng Lab CAx 01', 'lab', 20, '["Máy tính CAx 20台", "Máy in 3D", "Bộ Scanner"]', 'active', '2026-01-01 10:15:00'),
(2, 'Phòng học Nha khoa 201', 'theory_room', 50, '["Máy chiếu", "Bảng trắng", "Mô hình răng"]', 'active', '2026-01-01 10:20:00');

-- Lịch trình
INSERT INTO `timetables` (`name`, `organization_type`, `organization_id`, `semester`, `academic_year`, `status`, `created_by`, `created_at`) VALUES
('Lịch giảng HK1 2026', 'faculty', 1, 1, '2026-2027', 'published', 4, '2026-01-20 08:00:00');

-- Ca học
INSERT INTO `timetable_slots` (`timetable_id`, `day_of_week`, `time_slot`, `room_id`, `building_id`, `class_id`, `component_type`, `lecturer_id`, `is_active`, `created_at`) VALUES
(1, 2, '07:30-09:00', 1, 1, 1, 'theory', 8, 1, '2026-01-20 09:00:00'),
(1, 3, '09:00-10:30', 2, 1, 2, 'practice', 8, 1, '2026-01-20 09:05:00'),
(1, 4, '13:30-15:00', 3, 2, 3, 'theory', 8, 1, '2026-01-20 09:10:00'),
(1, 5, '15:00-17:00', 2, 1, 4, 'project', 8, 1, '2026-01-20 09:15:00');

-- Nguồn lực
INSERT INTO `resources` (`resource_name`, `resource_type`, `total_quantity`, `available_quantity`, `unit`, `cost_per_unit`, `status`, `created_at`) VALUES
('Máy tính CAx', 'equipment', 40, 40, 'máy', 15000000, 'active', '2026-01-01 11:00:00'),
('Máy in 3D', 'equipment', 2, 2, 'máy', 200000000, 'active', '2026-01-01 11:05:00'),
('Phòng máy 301', 'facility', 1, 1, 'phòng', 0, 'active', '2026-01-01 11:10:00'),
('Giảng viên CAx', 'human', 5, 5, 'người', 500000, 'active', '2026-01-01 11:15:00');

-- Phân bổ nguồn lực
INSERT INTO `resource_allocations` (`resource_id`, `timetable_slot_id`, `allocated_quantity`, `allocated_by`, `allocated_at`) VALUES
(1, 1, 40, 5, '2026-01-20 09:20:00'),
(1, 2, 20, 5, '2026-01-20 09:25:00'),
(3, 1, 1, 5, '2026-01-20 09:30:00');

-- =============================================================================
-- 14. RACI & WBS (Dự án nghiên cứu nội bộ)
-- =============================================================================

-- Dự án nghiên cứu mẫu
INSERT INTO `research_projects` (`project_code`, `project_name`, `project_level`, `field_id`, `interdisciplinary`, `inter_university`, `international`, `lead_university_id`, `partner_universities`, `total_budget`, `currency`, `start_date`, `end_date`, `actual_end_date`, `principal_investigator_user_id`, `status`, `created_at`, `updated_at`) VALUES
('NK-CAx-2026-01', 'Nghiên cứu áp dụng CAx vào thiết kế nha khẩu số', 'national', 1, 1, 0, 0, 1, NULL, 200000000, 'VND', '2026-01-01', '2026-12-31', NULL, 7, 'in_progress', '2026-01-01 14:00:00', '2026-01-01 14:00:00'),
('NK-CAx-2026-02', 'Hợp tác CAx Nha khoa Việt Nam - Nhật Bản', 'international', 3, 0, 0, 1, 1, '[2]', 500000000, 'VND', '2026-03-01', '2027-02-28', NULL, 7, 'approved', '2026-02-01 14:00:00', '2026-02-01 14:00:00');

-- Đối tác dự án
INSERT INTO `research_project_partners` (`project_id`, `partner_name`, `partner_type`, `country`, `contribution`, `contact_person`, `contact_email`, `status`) VALUES
(1, 'Doanh nghiệp XYZ CAD/CAM', 'enterprise', 'Vietnam', 'Cung cấp phần mềm CAx và huấn luyện', 'Nguyễn Văn XYZ', 'xyz@cadcam.vn', 'active'),
(2, 'Universiti Teknologi Malaysia', 'university', 'Malaysia', 'Đào tạo và nghiên cứu chung', 'Prof. Ahmad Rahman', 'ahmad@utm.edu.my', 'active');

-- Kinh phí
INSERT INTO `project_budgets` (`project_id`, `budget_category`, `amount`, `description`, `approved_at`, `status`) VALUES
(1, 'personnel', 80000000, 'Lương nghiên cứu cho équipe', '2026-01-15 08:00:00', 'approved'),
(1, 'equipment', 50000000, 'Mua thiết bị CAx', '2026-01-15 08:00:00', 'approved'),
(1, 'consumables', 20000000, 'Vật tư tiêu hao', '2026-01-15 08:00:00', 'approved'),
(1, 'publication', 10000000, 'Xuất bản bài báo', NULL, 'planned');

-- Thành viên dự án
INSERT INTO `research_project_members` (`project_id`, `user_id`, `role_in_project`, `joined_at`, `contribution_pct`, `status`) VALUES
(1, 7, 'principal_investigator', '2026-01-01 08:00:00', 30, 'active'),
(1, 8, 'co_investigator', '2026-01-01 08:00:00', 25, 'active'),
(1, 9, 'researcher', '2026-01-01 08:00:00', 20, 'active'),
(1, 14, 'student_researcher', '2026-02-01 08:00:00', 15, 'active'),
(1, 15, 'student_researcher', '2026-02-01 08:00:00', 10, 'active');

-- WBS tasks
INSERT INTO `wbs_tasks` (`project_id`, `parent_id`, `task_code`, `task_name`, `description`, `duration_days`, `start_date`, `end_date`, `actual_start_date`, `actual_end_date`, `percent_complete`, `responsible_user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, '1', 'Chuẩn bị đề án', 'Nghiên cứu tài liệu, xây dựng nội dung đề án', 30, '2026-01-01', '2026-01-30', '2026-01-01', '2026-01-30', 100, 7, 'completed', '2026-01-01 08:00:00', '2026-01-30 17:00:00'),
(1, 1, '1.1', 'Nghiên cứu tài liệu tham khảo', 'Tìm kiếm và tổng hợp tài liệu CAx nha khoa', 15, '2026-01-01', '2026-01-15', '2026-01-01', '2026-01-15', 100, 8, 'completed', '2026-01-01 08:00:00', '2026-01-15 17:00:00'),
(1, 1, '1.2', 'Xây dựng nội dung đề án', 'Viết nội dung chi tiết của đề án nghiên cứu', 15, '2026-01-16', '2026-01-30', '2026-01-16', '2026-01-30', 100, 7, 'completed', '2026-01-16 08:00:00', '2026-01-30 17:00:00'),
(1, NULL, '2', 'Thực hiện nghiên cứu', 'Thu thập dữ liệu, phát triển mô hình, thử nghiệm', 200, '2026-02-01', '2026-08-30', '2026-02-01', NULL, 40, 8, 'in_progress', '2026-02-01 08:00:00', '2026-02-01 08:00:00'),
(1, 4, '2.1', 'Thu thập dữ liệu CAx', 'Thu thập dữ liệu thiết kế nha khoa từ các cơ sở', 30, '2026-02-01', '2026-03-01', '2026-02-01', NULL, 60, 9, 'in_progress', '2026-02-01 08:00:00', '2026-02-01 08:00:00'),
(1, 4, '2.2', 'Phát triển mô hình CAx', 'Phát triển mô hình thiết kế nha khoa số', 100, '2026-03-02', '2026-06-10', NULL, NULL, 20, 8, 'not_started', '2026-03-02 08:00:00', '2026-03-02 08:00:00'),
(1, NULL, '3', 'Hoàn thành báo cáo', 'Viết báo cáo, công bố kết quả', 90, '2026-09-01', '2026-11-30', NULL, NULL, 0, 7, 'not_started', '2026-09-01 08:00:00', '2026-09-01 08:00:00');

-- RACI matrix
INSERT INTO `raci_matrix` (`project_id`, `task_id`, `user_id`, `raci_role`, `description`, `created_at`) VALUES
(1, 1, 7, 'A', 'Trưởng dự án chịu trách nhiệm cuối cùng', '2026-01-01 08:00:00'),
(1, 1, 8, 'R', 'Giảng viên thực hiện nghiên cứu tài liệu', '2026-01-01 08:00:00'),
(1, 1, 9, 'C', 'Giáo viên tham vấn kỹ thuật', '2026-01-01 08:00:00'),
(1, 1, 14, 'I', 'Sinh viên nghiên cứu được thông báo', '2026-01-01 08:00:00'),
(1, 4, 7, 'A', 'Trưởng dự án phê duyệt kế hoạch', '2026-01-01 08:00:00'),
(1, 4, 8, 'R', 'Giảng viên thực hiện', '2026-01-01 08:00:00'),
(1, 4, 9, 'C', 'Giáo viên tham vấn', '2026-01-01 08:00:00'),
(1, 4, 12, 'I', 'Trợ giảng được thông báo tiến độ', '2026-01-01 08:00:00');

-- =============================================================================
-- 15. DỰ ÁN NGHIÊN CỨU NHÓM (Research Project Groups)
-- =============================================================================

INSERT INTO `research_project_groups` (`research_project_id`, `group_name`, `lead_researcher_user_id`, `description`, `status`, `created_at`) VALUES
(1, 'Nhóm nghiên cứu CAx Nha khoa 1', 7, 'Nhóm sinh viên nghiên cứu CAx thiết kế nha khoa', 'active', '2026-02-01 08:00:00'),
(1, 'Nhóm nghiên cứu CAx Sản xuất 1', 8, 'Nhóm sinh viên nghiên cứu CAx sản xuất gia công', 'active', '2026-02-01 08:00:00');

-- =============================================================================
-- 16. KHÓA ĐÀO TẠO (Course Cohorts)
-- =============================================================================

INSERT INTO `course_cohorts` (`cohort_name`, `university_id`, `faculty_id`, `start_year`, `end_year`, `description`, `status`, `created_at`) VALUES
('Khóa 2023', 1, 1, 2023, 2027, 'Khóa sinh viên CNTT 2023-2027', 'active', '2026-01-01 08:00:00'),
('Khóa 2024', 1, 1, 2024, 2028, 'Khóa sinh viên CNTT 2024-2028', 'active', '2026-01-01 08:05:00');

-- =============================================================================
-- 17. NHẬT KÝ HOẠT ĐỘNG (Activity Logs)
-- =============================================================================

INSERT INTO `activity_logs` (`user_id`, `action`, `entity_type`, `entity_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 'LOGIN', 'users', 1, 'Đăng nhập thành công vào dashboard', '127.0.0.1', 'Mozilla/5.0', '2026-02-01 08:00:00'),
(8, 'CREATE_COURSE', 'courses', 1, 'Tạo khóa học CAx101', '127.0.0.1', 'Mozilla/5.0', '2026-01-01 14:00:00'),
(8, 'CREATE_CLASS', 'classes', 1, 'Tạo lớp CAx101-A', '127.0.0.1', 'Mozilla/5.0', '2026-01-15 08:00:00'),
(14, 'ENROLL', 'classes', 1, 'Sinh viên đăng ký lớp CAx101-A', '127.0.0.1', 'Mozilla/5.0', '2026-01-16 08:00:00'),
(8, 'CREATE_ASSIGNMENT', 'assignments', 1, 'Tạo bài tập Giới thiệu CAx', '127.0.0.1', 'Mozilla/5.0', '2026-02-01 08:00:00'),
(14, 'SUBMIT_ASSIGNMENT', 'assignment_submissions', 1, 'Nộp bài tập Giới thiệu CAx', '127.0.0.1', 'Mozilla/5.0', '2026-02-06 14:30:00'),
(8, 'GRADE_SUBMISSION', 'grades', 1, 'Chấm điểm bài tập Giới thiệu CAx: 18/20', '127.0.0.1', 'Mozilla/5.0', '2026-02-08 09:00:00'),
(8, 'CREATE_ANNOUNCEMENT', 'course_announcements', 1, 'Đăng thông báo chào mừng sinh viên', '127.0.0.1', 'Mozilla/5.0', '2026-01-25 08:00:00'),
(7, 'APPROVE_RESEARCH_PROJECT', 'research_projects', 1, 'Duyệt đề án nghiên cứu NK-CAx-2026-01', '127.0.0.1', 'Mozilla/5.0', '2026-01-05 08:00:00'),
(4, 'CREATE_CURRICULUM', 'curriculum_frameworks', 1, 'Tạo chương trình đào tạo CAx 2026', '127.0.0.1', 'Mozilla/5.0', '2026-01-01 13:00:00');

-- =============================================================================
-- KẾT THÚC SEED DATA
-- =============================================================================

SET FOREIGN_KEY_CHECKS = 1;
