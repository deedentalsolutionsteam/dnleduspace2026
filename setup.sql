-- =============================================================================
-- UMP | Dental CAx Technology - Course Portal
-- Database Schema (MySQL / MariaDB)
-- UTF-8 (utf8mb4) - Tương thích InfinityFree
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------
-- 1. NGƯỜI DÙNG & PHÂN QUYỀN
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `avatar_url` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('active','suspended','deleted') DEFAULT 'active',
    `email_verified` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `last_login_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `roles` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `role_name` VARCHAR(50) NOT NULL,
    `role_code` VARCHAR(50) UNIQUE NOT NULL,
    `level` INT DEFAULT 0,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_roles` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `role_id` INT NOT NULL,
    `organization_type` ENUM('university_group','university','faculty','department','group','course') DEFAULT 'university',
    `organization_id` INT DEFAULT NULL,
    `granted_by` INT DEFAULT NULL,
    `granted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `expired_at` TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`granted_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `permissions` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `permission_code` VARCHAR(100) UNIQUE NOT NULL,
    `permission_name` VARCHAR(100) NOT NULL,
    `module` VARCHAR(50) DEFAULT NULL,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `role_permissions` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `role_id` INT NOT NULL,
    `permission_id` INT NOT NULL,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_role_perm` (`role_id`,`permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 2. CẤU TRÚC TỔ CHỨC ĐA CẤP
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `university_groups` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(200) NOT NULL,
    `code` VARCHAR(50) UNIQUE NOT NULL,
    `type` ENUM('domestic','international','mixed') DEFAULT 'mixed',
    `description` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `joint_training_programs` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(200) NOT NULL,
    `code` VARCHAR(50) UNIQUE NOT NULL,
    `partner_universities` JSON DEFAULT NULL,
    `degree_type` ENUM('single','dual','exchange') DEFAULT 'single',
    `description` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `universities` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `university_group_id` INT DEFAULT NULL,
    `name` VARCHAR(200) NOT NULL,
    `code` VARCHAR(50) NOT NULL,
    `country` VARCHAR(100) DEFAULT 'Vietnam',
    `is_member` TINYINT(1) DEFAULT 1,
    `joint_training_program_id` INT DEFAULT NULL,
    `address` TEXT,
    `phone` VARCHAR(20) DEFAULT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `website` VARCHAR(200) DEFAULT NULL,
    `logo_url` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`university_group_id`) REFERENCES `university_groups`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`joint_training_program_id`) REFERENCES `joint_training_programs`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `faculties` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `university_id` INT NOT NULL,
    `name` VARCHAR(200) NOT NULL,
    `code` VARCHAR(50) NOT NULL,
    `dean_user_id` INT DEFAULT NULL,
    `description` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`university_id`) REFERENCES `universities`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`dean_user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `departments` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `faculty_id` INT NOT NULL,
    `name` VARCHAR(200) NOT NULL,
    `code` VARCHAR(50) NOT NULL,
    `head_user_id` INT DEFAULT NULL,
    `description` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`faculty_id`) REFERENCES `faculties`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`head_user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `subject_groups` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `department_id` INT NOT NULL,
    `name` VARCHAR(200) NOT NULL,
    `code` VARCHAR(50) NOT NULL,
    `lead_user_id` INT DEFAULT NULL,
    `description` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`lead_user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `teaching_boards` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `organization_type` ENUM('university_group','university','faculty','department','subject_group') NOT NULL,
    `organization_id` INT NOT NULL,
    `board_name` VARCHAR(200) NOT NULL,
    `head_user_id` INT NOT NULL,
    `description` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`head_user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `teaching_board_members` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `board_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `role_in_board` ENUM('professor','lecturer','teacher','ta') NOT NULL,
    `assigned_from` DATE DEFAULT NULL,
    `assigned_to` DATE DEFAULT NULL,
    `status` ENUM('active','inactive') DEFAULT 'active',
    FOREIGN KEY (`board_id`) REFERENCES `teaching_boards`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 3. CHƯƠNG TRÌNH ĐÀO TẠO & HỌC PHẦN
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `program_objectives` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `university_id` INT NOT NULL,
    `faculty_id` INT DEFAULT NULL,
    `objective_code` VARCHAR(20) NOT NULL,
    `objective_name` VARCHAR(200) NOT NULL,
    `objective_description` TEXT,
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`university_id`) REFERENCES `universities`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`faculty_id`) REFERENCES `faculties`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `learning_outcomes` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `university_id` INT NOT NULL,
    `faculty_id` INT DEFAULT NULL,
    `outcome_code` VARCHAR(20) NOT NULL,
    `outcome_name` VARCHAR(200) NOT NULL,
    `outcome_description` TEXT,
    `outcome_type` ENUM('generic','specific') DEFAULT 'specific',
    `bloom_level` ENUM('remember','understand','apply','analyze','evaluate','create') DEFAULT 'understand',
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`university_id`) REFERENCES `universities`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`faculty_id`) REFERENCES `faculties`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `objective_outcome_mapping` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `objective_id` INT NOT NULL,
    `outcome_id` INT NOT NULL,
    FOREIGN KEY (`objective_id`) REFERENCES `program_objectives`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`outcome_id`) REFERENCES `learning_outcomes`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_obj_outcome` (`objective_id`,`outcome_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `curriculum_frameworks` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `university_id` INT NOT NULL,
    `faculty_id` INT NOT NULL,
    `framework_name` VARCHAR(200) NOT NULL,
    `framework_code` VARCHAR(50) UNIQUE NOT NULL,
    `total_credits` INT NOT NULL,
    `duration_years` INT NOT NULL,
    `description` TEXT,
    `status` ENUM('draft','active','archived') DEFAULT 'draft',
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`university_id`) REFERENCES `universities`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`faculty_id`) REFERENCES `faculties`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `curriculum_structures` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `framework_id` INT NOT NULL,
    `group_name` VARCHAR(100) NOT NULL,
    `group_code` VARCHAR(20) NOT NULL,
    `min_credits` INT DEFAULT 0,
    `max_credits` INT DEFAULT 0,
    `is_required` TINYINT(1) DEFAULT 1,
    `description` TEXT,
    FOREIGN KEY (`framework_id`) REFERENCES `curriculum_frameworks`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `component_types` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `type_code` VARCHAR(50) UNIQUE NOT NULL,
    `type_name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `courses` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `subject_group_id` INT DEFAULT NULL,
    `course_code` VARCHAR(20) UNIQUE NOT NULL,
    `course_name` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `credits` INT DEFAULT 3,
    `course_level` ENUM('foundation','core','advanced','capstone') DEFAULT 'core',
    `status` ENUM('active','archived','deleted') DEFAULT 'active',
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`subject_group_id`) REFERENCES `subject_groups`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `course_components` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `course_id` INT NOT NULL,
    `component_type_id` INT NOT NULL,
    `component_code` VARCHAR(50) NOT NULL,
    `component_name` VARCHAR(200) NOT NULL,
    `credits` INT DEFAULT 0,
    `lecture_hours` INT DEFAULT 0,
    `practice_hours` INT DEFAULT 0,
    `self_study_hours` INT DEFAULT 0,
    `total_hours` INT GENERATED ALWAYS AS (`lecture_hours` + `practice_hours` + `self_study_hours`) VIRTUAL,
    `semester` INT DEFAULT 1,
    `is_mandatory` TINYINT(1) DEFAULT 1,
    `prerequisite_component_ids` JSON DEFAULT NULL,
    `status` ENUM('active','draft','archived') DEFAULT 'active',
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`component_type_id`) REFERENCES `component_types`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `curriculum_courses` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `framework_id` INT NOT NULL,
    `component_id` INT NOT NULL,
    `structure_id` INT NOT NULL,
    `semester` INT NOT NULL,
    `credits_recognized` INT DEFAULT 0,
    FOREIGN KEY (`framework_id`) REFERENCES `curriculum_frameworks`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`component_id`) REFERENCES `course_components`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`structure_id`) REFERENCES `curriculum_structures`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_framework_component` (`framework_id`,`component_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `course_time_allocation` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `course_id` INT NOT NULL,
    `lecture_hours` INT DEFAULT 0,
    `practice_hours` INT DEFAULT 0,
    `self_study_hours` INT DEFAULT 0,
    `total_hours` INT GENERATED ALWAYS AS (`lecture_hours` + `practice_hours` + `self_study_hours`) VIRTUAL,
    `updated_by` INT NOT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`updated_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `course_prerequisites` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `course_id` INT NOT NULL,
    `prerequisite_course_id` INT NOT NULL,
    `prerequisite_type` ENUM('and','or') DEFAULT 'and',
    `min_grade` DECIMAL(5,2) DEFAULT 0,
    `is_mandatory` TINYINT(1) DEFAULT 1,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`prerequisite_course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_prereq` (`course_id`,`prerequisite_course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 4. LỚP HỌC & SINH VIÊN
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `classes` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `course_id` INT NOT NULL,
    `course_component_id` INT DEFAULT NULL,
    `class_code` VARCHAR(20) NOT NULL,
    `class_name` VARCHAR(200) DEFAULT NULL,
    `lecturer_id` INT NOT NULL,
    `teacher_id` INT DEFAULT NULL,
    `ta_id` INT DEFAULT NULL,
    `start_date` DATE DEFAULT NULL,
    `end_date` DATE DEFAULT NULL,
    `enrollment_key` VARCHAR(50) DEFAULT NULL,
    `max_students` INT DEFAULT NULL,
    `group_type` ENUM('theory','practice','internship','project','research','seminar') DEFAULT 'theory',
    `status` ENUM('open','closed','archived') DEFAULT 'open',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`course_component_id`) REFERENCES `course_components`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`lecturer_id`) REFERENCES `users`(`id`),
    FOREIGN KEY (`teacher_id`) REFERENCES `users`(`id`),
    FOREIGN KEY (`ta_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `course_cohorts` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `cohort_name` VARCHAR(100) NOT NULL,
    `university_id` INT NOT NULL,
    `faculty_id` INT DEFAULT NULL,
    `start_year` INT DEFAULT NULL,
    `end_year` INT DEFAULT NULL,
    `description` TEXT,
    `status` ENUM('active','completed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`university_id`) REFERENCES `universities`(`id`),
    FOREIGN KEY (`faculty_id`) REFERENCES `faculties`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `enrollments` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `class_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `role_in_class` ENUM('student','lecturer','teacher','ta') DEFAULT 'student',
    `group_type` ENUM('theory','project','research','practice','internship','exchange') DEFAULT 'theory',
    `group_id` INT DEFAULT NULL,
    `enrolled_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('active','dropped','completed') DEFAULT 'active',
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_enrollment` (`class_id`,`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `student_groups` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `class_id` INT NOT NULL,
    `group_name` VARCHAR(100) NOT NULL,
    `group_type` ENUM('theory','project','research') DEFAULT 'theory',
    `leader_user_id` INT DEFAULT NULL,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`leader_user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `student_group_members` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `group_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `role_in_group` ENUM('member','leader') DEFAULT 'member',
    `joined_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`group_id`) REFERENCES `student_groups`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_group_member` (`group_id`,`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `practice_groups` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `class_id` INT NOT NULL,
    `group_name` VARCHAR(100) NOT NULL,
    `group_type` ENUM('practice','internship','exchange') DEFAULT 'practice',
    `supervisor_user_id` INT DEFAULT NULL,
    `external_supervisor_name` VARCHAR(200) DEFAULT NULL,
    `external_supervisor_contact` VARCHAR(200) DEFAULT NULL,
    `internship_location` VARCHAR(255) DEFAULT NULL,
    `start_date` DATE DEFAULT NULL,
    `end_date` DATE DEFAULT NULL,
    `status` ENUM('active','completed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`supervisor_user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `practice_group_members` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `group_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `role_in_group` ENUM('member','leader') DEFAULT 'member',
    `joined_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`group_id`) REFERENCES `practice_groups`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_practice_group_member` (`group_id`,`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 5. NỘI DUNG GIẢNG DẠY (LMS/CMS)
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `course_modules` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `class_id` INT NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `module_order` INT DEFAULT 0,
    `start_date` DATE DEFAULT NULL,
    `end_date` DATE DEFAULT NULL,
    `status` ENUM('published','draft') DEFAULT 'draft',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lessons` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `module_id` INT NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `content_type` ENUM('text','file','video_url','embed') DEFAULT 'text',
    `content` TEXT,
    `file_url` VARCHAR(255) DEFAULT NULL,
    `video_url` VARCHAR(255) DEFAULT NULL,
    `lesson_order` INT DEFAULT 0,
    `status` ENUM('published','draft') DEFAULT 'draft',
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`module_id`) REFERENCES `course_modules`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `course_announcements` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `class_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `content` TEXT NOT NULL,
    `is_pinned` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 6. BÀI TẬP & ĐIỂM SỐ
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `assignment_types` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `type_code` VARCHAR(50) UNIQUE NOT NULL,
    `type_name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `assignments` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `class_id` INT NOT NULL,
    `module_id` INT DEFAULT NULL,
    `assignment_type_id` INT NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `max_points` DECIMAL(5,2) DEFAULT 100,
    `due_date` DATETIME DEFAULT NULL,
    `allow_late_submission` TINYINT(1) DEFAULT 1,
    `late_penalty` DECIMAL(5,2) DEFAULT 0,
    `status` ENUM('published','draft','closed') DEFAULT 'published',
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`module_id`) REFERENCES `course_modules`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`assignment_type_id`) REFERENCES `assignment_types`(`id`),
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `assignment_submissions` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `assignment_id` INT NOT NULL,
    `student_id` INT NOT NULL,
    `submission_text` TEXT DEFAULT NULL,
    `file_url` VARCHAR(255) DEFAULT NULL,
    `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `is_late` TINYINT(1) DEFAULT 0,
    `attempt_number` INT DEFAULT 1,
    FOREIGN KEY (`assignment_id`) REFERENCES `assignments`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_submission` (`assignment_id`,`student_id`,`attempt_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `grades` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `submission_id` INT NOT NULL,
    `points_earned` DECIMAL(5,2) DEFAULT 0,
    `points_max` DECIMAL(5,2) DEFAULT 100,
    `feedback` TEXT DEFAULT NULL,
    `graded_by` INT NOT NULL,
    `graded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('draft','published') DEFAULT 'draft',
    FOREIGN KEY (`submission_id`) REFERENCES `assignment_submissions`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`graded_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `quizzes` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `assignment_id` INT NOT NULL,
    `time_limit_minutes` INT DEFAULT NULL,
    `attempts_allowed` INT DEFAULT 1,
    `show_correct_answers` TINYINT(1) DEFAULT 1,
    FOREIGN KEY (`assignment_id`) REFERENCES `assignments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `quiz_questions` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `quiz_id` INT NOT NULL,
    `question_text` TEXT NOT NULL,
    `question_type` ENUM('multiple_choice','true_false','short_answer') DEFAULT 'multiple_choice',
    `points` DECIMAL(5,2) DEFAULT 1,
    `question_order` INT DEFAULT 0,
    `source` ENUM('manual','notebooklm') DEFAULT 'manual',
    `notebooklm_source_id` INT DEFAULT NULL,
    FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `quiz_options` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `question_id` INT NOT NULL,
    `option_text` VARCHAR(500) NOT NULL,
    `is_correct` TINYINT(1) DEFAULT 0,
    FOREIGN KEY (`question_id`) REFERENCES `quiz_questions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 7. HỌC LIỆU NGOÀI
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `external_resource_types` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `type_code` VARCHAR(50) UNIQUE NOT NULL,
    `type_name` VARCHAR(100) NOT NULL,
    `icon_css` VARCHAR(100) DEFAULT NULL,
    `is_embed_support` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `external_resources` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `resource_type_id` INT NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `url` VARCHAR(500) NOT NULL,
    `embed_code` TEXT DEFAULT NULL,
    `thumbnail_url` VARCHAR(255) DEFAULT NULL,
    `author_name` VARCHAR(200) DEFAULT NULL,
    `published_at` DATETIME DEFAULT NULL,
    `credibility_score` INT DEFAULT 3,
    `status` ENUM('active','broken','inactive') DEFAULT 'active',
    `last_checked_at` DATETIME DEFAULT NULL,
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`resource_type_id`) REFERENCES `external_resource_types`(`id`),
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `lesson_external_resources` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `lesson_id` INT NOT NULL,
    `external_resource_id` INT NOT NULL,
    `resource_order` INT DEFAULT 0,
    `is_required` TINYINT(1) DEFAULT 0,
    FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`external_resource_id`) REFERENCES `external_resources`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_lesson_resource` (`lesson_id`,`external_resource_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `module_external_resources` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `module_id` INT NOT NULL,
    `external_resource_id` INT NOT NULL,
    `resource_order` INT DEFAULT 0,
    `is_required` TINYINT(1) DEFAULT 0,
    FOREIGN KEY (`module_id`) REFERENCES `course_modules`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`external_resource_id`) REFERENCES `external_resources`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_module_resource` (`module_id`,`external_resource_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 8. TÍCH HỢP NOTEBOOKLM
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `notebooklm_integrations` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `class_id` INT NOT NULL,
    `notebooklm_notebook_id` VARCHAR(255) DEFAULT NULL,
    `notebooklm_notebook_name` VARCHAR(255) DEFAULT NULL,
    `api_endpoint` VARCHAR(500) DEFAULT NULL,
    `api_key_encrypted` TEXT DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 0,
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notebooklm_notes` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `integration_id` INT NOT NULL,
    `lesson_id` INT DEFAULT NULL,
    `title` VARCHAR(200) NOT NULL,
    `content` TEXT NOT NULL,
    `summary` TEXT DEFAULT NULL,
    `source_type` ENUM('lesson','external_resource','manual') DEFAULT 'manual',
    `source_id` INT DEFAULT NULL,
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`integration_id`) REFERENCES `notebooklm_integrations`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`lesson_id`) REFERENCES `lessons`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notebooklm_sources` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `integration_id` INT NOT NULL,
    `source_title` VARCHAR(200) NOT NULL,
    `source_url` VARCHAR(500) DEFAULT NULL,
    `source_type` ENUM('pdf','google_doc','website','youtube','text') DEFAULT 'text',
    `imported_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`integration_id`) REFERENCES `notebooklm_integrations`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 9. TƯƠNG TÁC (DIỄN ĐÀN, TIN NHẮN, LỊCH)
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `course_forums` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `class_id` INT NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `is_pinned` TINYINT(1) DEFAULT 0,
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `forum_posts` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `forum_id` INT NOT NULL,
    `parent_id` INT DEFAULT NULL,
    `user_id` INT NOT NULL,
    `content` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`forum_id`) REFERENCES `course_forums`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`parent_id`) REFERENCES `forum_posts`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `sender_id` INT NOT NULL,
    `receiver_id` INT NOT NULL,
    `content` TEXT NOT NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`sender_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`receiver_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 10. LỊCH TRÌNH & NGUỒN LỰC
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `timetables` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(200) NOT NULL,
    `organization_type` ENUM('university_group','university','faculty','department') NOT NULL,
    `organization_id` INT NOT NULL,
    `semester` INT DEFAULT 1,
    `academic_year` VARCHAR(20) DEFAULT NULL,
    `status` ENUM('draft','published','archived') DEFAULT 'draft',
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `timetable_slots` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `timetable_id` INT NOT NULL,
    `day_of_week` TINYINT NOT NULL,
    `time_slot` VARCHAR(50) NOT NULL,
    `room_id` INT DEFAULT NULL,
    `building_id` INT DEFAULT NULL,
    `class_id` INT DEFAULT NULL,
    `component_type` ENUM('theory','practice','internship','seminar','research') DEFAULT 'theory',
    `lecturer_id` INT DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`timetable_id`) REFERENCES `timetables`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`building_id`) REFERENCES `buildings`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`lecturer_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `buildings` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `campus_id` INT DEFAULT NULL,
    `building_name` VARCHAR(100) NOT NULL,
    `address` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rooms` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `building_id` INT DEFAULT NULL,
    `room_name` VARCHAR(100) NOT NULL,
    `room_type` ENUM('theory_room','lab','workshop','seminar_room','computer_lab') DEFAULT 'theory_room',
    `capacity` INT DEFAULT 0,
    `equipment_list` JSON DEFAULT NULL,
    `status` ENUM('active','maintenance','inactive') DEFAULT 'active',
    FOREIGN KEY (`building_id`) REFERENCES `buildings`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `internship_locations` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `location_name` VARCHAR(200) NOT NULL,
    `type` ENUM('enterprise','hospital','research_center','university_abroad') DEFAULT 'enterprise',
    `contact_person` VARCHAR(200) DEFAULT NULL,
    `contact_phone` VARCHAR(20) DEFAULT NULL,
    `contact_email` VARCHAR(100) DEFAULT NULL,
    `address` TEXT,
    `capacity` INT DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `resources` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `resource_name` VARCHAR(200) NOT NULL,
    `resource_type` ENUM('equipment','human','facility','location','budget','time_slot') NOT NULL,
    `total_quantity` INT DEFAULT 0,
    `available_quantity` INT DEFAULT 0,
    `unit` VARCHAR(50) DEFAULT 'name',
    `cost_per_unit` DECIMAL(15,2) DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `resource_allocations` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `resource_id` INT NOT NULL,
    `timetable_slot_id` INT NOT NULL,
    `allocated_quantity` INT DEFAULT 0,
    `allocated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `allocated_by` INT NOT NULL,
    FOREIGN KEY (`resource_id`) REFERENCES `resources`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`timetable_slot_id`) REFERENCES `timetable_slots`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`allocated_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 11. RACI & WBS (DỰ ÁN NGHIÊN CỨU NỘI BỘ)
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `raci_matrix` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `project_id` INT NOT NULL,
    `task_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `raci_role` ENUM('R','A','C','I') NOT NULL,
    `description` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `wbs_tasks` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `project_id` INT NOT NULL,
    `parent_id` INT DEFAULT NULL,
    `task_code` VARCHAR(50) NOT NULL,
    `task_name` VARCHAR(200) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `duration_days` INT DEFAULT 0,
    `start_date` DATE DEFAULT NULL,
    `end_date` DATE DEFAULT NULL,
    `actual_start_date` DATE DEFAULT NULL,
    `actual_end_date` DATE DEFAULT NULL,
    `percent_complete` DECIMAL(5,2) DEFAULT 0,
    `responsible_user_id` INT DEFAULT NULL,
    `status` ENUM('not_started','in_progress','completed','blocked','cancelled') DEFAULT 'not_started',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`parent_id`) REFERENCES `wbs_tasks`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`responsible_user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 12. DỰ ÁN NGHIÊN CỨU KHOA HỌC
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `research_projects` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `project_code` VARCHAR(50) UNIQUE NOT NULL,
    `project_name` VARCHAR(200) NOT NULL,
    `project_level` ENUM('grassroots','national','regional','inter_university','international') NOT NULL,
    `field_id` INT DEFAULT NULL,
    `interdisciplinary` TINYINT(1) DEFAULT 0,
    `inter_university` TINYINT(1) DEFAULT 0,
    `international` TINYINT(1) DEFAULT 0,
    `lead_university_id` INT DEFAULT NULL,
    `partner_universities` JSON DEFAULT NULL,
    `total_budget` DECIMAL(15,2) DEFAULT 0,
    `currency` VARCHAR(10) DEFAULT 'VND',
    `start_date` DATE DEFAULT NULL,
    `end_date` DATE DEFAULT NULL,
    `actual_end_date` DATE DEFAULT NULL,
    `principal_investigator_user_id` INT NOT NULL,
    `status` ENUM('proposal','approved','in_progress','completed','cancelled') DEFAULT 'proposal',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`lead_university_id`) REFERENCES `universities`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`principal_investigator_user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `research_project_partners` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `project_id` INT NOT NULL,
    `partner_name` VARCHAR(200) NOT NULL,
    `partner_type` ENUM('university','enterprise','research_institute','government','ngo') DEFAULT 'university',
    `country` VARCHAR(100) DEFAULT NULL,
    `contribution` TEXT DEFAULT NULL,
    `contact_person` VARCHAR(200) DEFAULT NULL,
    `contact_email` VARCHAR(100) DEFAULT NULL,
    `status` ENUM('active','inactive') DEFAULT 'active',
    FOREIGN KEY (`project_id`) REFERENCES `research_projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `project_budgets` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `project_id` INT NOT NULL,
    `budget_category` ENUM('personnel','equipment','travel','consumables','publication','other') NOT NULL,
    `amount` DECIMAL(15,2) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `approved_at` TIMESTAMP NULL DEFAULT NULL,
    `status` ENUM('planned','approved','spent') DEFAULT 'planned',
    FOREIGN KEY (`project_id`) REFERENCES `research_projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `research_outputs` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `project_id` INT NOT NULL,
    `output_type` ENUM('report','paper','patent','prototype','software','dataset','seminar') NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `publication_name` VARCHAR(200) DEFAULT NULL,
    `publication_date` DATE DEFAULT NULL,
    `doi` VARCHAR(100) DEFAULT NULL,
    `file_url` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('draft','submitted','published') DEFAULT 'draft',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`project_id`) REFERENCES `research_projects`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `research_project_members` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `project_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `role_in_project` ENUM('principal_investigator','co_investigator','researcher','student_researcher','ta') NOT NULL,
    `joined_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `contribution_pct` DECIMAL(5,2) DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    FOREIGN KEY (`project_id`) REFERENCES `research_projects`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `research_project_groups` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `research_project_id` INT NOT NULL,
    `group_name` VARCHAR(100) NOT NULL,
    `lead_researcher_user_id` INT NOT NULL,
    `description` TEXT,
    `status` ENUM('active','completed') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`research_project_id`) REFERENCES `research_projects`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`lead_researcher_user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 13. CMS (QUẢN TRỊ NỘI DUNG TRANG WEB)
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `cms_pages` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `title` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(200) UNIQUE NOT NULL,
    `content` TEXT,
    `status` ENUM('published','draft') DEFAULT 'published',
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cms_menus` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `menu_name` VARCHAR(100) NOT NULL,
    `location` ENUM('header','footer','sidebar') DEFAULT 'header',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cms_menu_items` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `menu_id` INT NOT NULL,
    `label` VARCHAR(100) NOT NULL,
    `url` VARCHAR(255) NOT NULL,
    `parent_id` INT DEFAULT NULL,
    `item_order` INT DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    FOREIGN KEY (`menu_id`) REFERENCES `cms_menus`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`parent_id`) REFERENCES `cms_menu_items`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cms_media` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `file_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `file_type` VARCHAR(50) DEFAULT NULL,
    `file_size` INT DEFAULT NULL,
    `uploaded_by` INT NOT NULL,
    `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 14. CÀI ĐẶT HỆ THỐNG & TÍCH HỢP BÊN THỨ BA
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `system_settings` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `setting_key` VARCHAR(100) UNIQUE NOT NULL,
    `setting_value` TEXT,
    `setting_type` ENUM('string','integer','boolean','json') DEFAULT 'string',
    `description` TEXT,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `integrations` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `integration_type` ENUM('google_classroom','gemini','notebooklm','nodejs_backend','youtube','mastodon','github') NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `config_json` TEXT,
    `is_active` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- 15. NHẬT KÝ HOẠT ĐỘNG
-- -----------------------------------------------------

CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT DEFAULT NULL,
    `action` VARCHAR(100) NOT NULL,
    `entity_type` VARCHAR(50) DEFAULT NULL,
    `entity_id` INT DEFAULT NULL,
    `details` TEXT DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `error_logs` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `error_message` TEXT NOT NULL,
    `error_file` VARCHAR(255) DEFAULT NULL,
    `error_line` INT DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- CHỈ MỤC (INDEXES)
-- -----------------------------------------------------

CREATE INDEX IF NOT EXISTS `idx_user_roles_user` ON `user_roles`(`user_id`);
CREATE INDEX IF NOT EXISTS `idx_user_roles_role` ON `user_roles`(`role_id`);
CREATE INDEX IF NOT EXISTS `idx_classes_course` ON `classes`(`course_id`);
CREATE INDEX IF NOT EXISTS `idx_classes_lecturer` ON `classes`(`lecturer_id`);
CREATE INDEX IF NOT EXISTS `idx_enrollments_class` ON `enrollments`(`class_id`);
CREATE INDEX IF NOT EXISTS `idx_enrollments_user` ON `enrollments`(`user_id`);
CREATE INDEX IF NOT EXISTS `idx_assignments_class` ON `assignments`(`class_id`);
CREATE INDEX IF NOT EXISTS `idx_submissions_assignment` ON `assignment_submissions`(`assignment_id`);
CREATE INDEX IF NOT EXISTS `idx_submissions_student` ON `assignment_submissions`(`student_id`);
CREATE INDEX IF NOT EXISTS `idx_grades_submission` ON `grades`(`submission_id`);
CREATE INDEX IF NOT EXISTS `idx_lessons_module` ON `lessons`(`module_id`);
CREATE INDEX IF NOT EXISTS `idx_announcements_class` ON `course_announcements`(`class_id`);
CREATE INDEX IF NOT EXISTS `idx_activity_logs_user` ON `activity_logs`(`user_id`);
CREATE INDEX IF NOT EXISTS `idx_activity_logs_created` ON `activity_logs`(`created_at`);
CREATE INDEX IF NOT EXISTS `idx_curriculum_courses_framework` ON `curriculum_courses`(`framework_id`);
CREATE INDEX IF NOT EXISTS `idx_course_prerequisites_course` ON `course_prerequisites`(`course_id`);
CREATE INDEX IF NOT EXISTS `idx_external_resources_type` ON `external_resources`(`resource_type_id`);
CREATE INDEX IF NOT EXISTS `idx_notebooklm_integrations_class` ON `notebooklm_integrations`(`class_id`);
CREATE INDEX IF NOT EXISTS `idx_wbs_tasks_project` ON `wbs_tasks`(`project_id`);
CREATE INDEX IF NOT EXISTS `idx_research_projects_level` ON `research_projects`(`project_level`);

-- -----------------------------------------------------
-- DỮ LIỆU MẪU (SEED)
-- -----------------------------------------------------

-- Vai trò (12 vai trò)
INSERT INTO `roles` (`role_name`, `role_code`, `level`, `description`) VALUES
('Trưởng nhóm đại học', 'ROLE_UNIVERSITY_GROUP_LEAD', 110, 'Quản trị toàn bộ nhóm đại học, các trường thành viên'),
('Super Admin', 'ROLE_SUPER_ADMIN', 100, 'Quản trị toàn hệ thống'),
('Re trường', 'ROLE_UNIVERSITY_RECTOR', 95, 'Quản trị toàn trường'),
('Trưởng khoa', 'ROLE_FACULTY_DEAN', 80, 'Quản trị khoa'),
('Trưởng bộ môn', 'ROLE_DEPT_HEAD', 60, 'Quản trị bộ môn'),
('Trưởng nhóm chuyên môn', 'ROLE_SUBJECT_GROUP_LEAD', 50, 'Quản trị nhóm chuyên môn'),
('Giáo sư / Trưởng ban giảng huấn', 'ROLE_PROFESSOR', 45, 'Trưởng ban giảng huấn, hướng dẫn nghiên cứu'),
('Giảng viên', 'ROLE_LECTURER', 40, 'Dạy học phần lý thuyết'),
('Giáo viên', 'ROLE_TEACHER', 38, 'Dạy học phần thực hành'),
('Trợ giảng', 'ROLE_TA', 35, 'Hỗ trợ giảng viên'),
('Sinh viên', 'ROLE_STUDENT', 10, 'Học tập'),
('Khách', 'ROLE_GUEST', 1, 'Xem công khai');

-- Loại bài tập
INSERT INTO `assignment_types` (`type_code`, `type_name`, `description`) VALUES
('file', 'Nộp file', 'Sinh viên tải lên file tài liệu'),
('text', 'Viết bài trực tuyến', 'Sinh viên viết nội dung văn bản trực tiếp'),
('quiz', 'Trắc nghiệm', 'Câu hỏi trắc nghiệm tự động chấm điểm'),
('project', 'Dự án', 'Dự án dài hạn, nhiều lần nộp'),
('discussion', 'Thảo luận', 'Bài đăng + bình luận trên diễn đàn'),
('peer_review', 'Đánh giá bạn đồng lớp', 'Sinh viên đánh giá bài của bạn cùng lớp'),
('notebooklm', 'Dựa trên NotebookLM', 'Bài tập sinh từ nội dung NotebookLM');

-- Loại học phần
INSERT INTO `component_types` (`type_code`, `type_name`, `description`) VALUES
('theory', 'Lý thuyết', 'Học phần giảng dạy lý thuyết trong lớp'),
('practice', 'Thực hành', 'Học phần thực hành phòng lab, workshop'),
('internship', 'Thực tập thực địa', 'Thực tập tại doanh nghiệp, cơ sở y tế'),
('project', 'Đồ án môn học / Bài tập lớn', 'Dự án kết thúc môn học'),
('seminar', 'Hội thảo chuyên đề', 'Buổi hội thảo với speaker/KOL/chuyên gia khách mời'),
('research', 'Dự án nghiên cứu khoa học', 'Nghiên cứu khoa học cấp cơ sở đến nhà nước');

-- Loại học liệu ngoài
INSERT INTO `external_resource_types` (`type_code`, `type_name`, `icon_css`, `is_embed_support`) VALUES
('youtube', 'YouTube Video/Channel', 'fab fa-youtube', 1),
('blog', 'Blog / Website URL', 'fas fa-link', 0),
('mastodon', 'Mastodon Post', 'fas fa-hashtag', 0),
('github', 'GitHub Repository', 'fab fa-github', 0),
('website', 'Trang web tham khảo', 'fas fa-external-link-alt', 0),
('other', 'Khác', 'fas fa-file', 0);

-- Super Admin mặc định (mật khẩu: admin123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `status`) VALUES
('admin', 'admin@dentalcax.edu.vn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Quản trị Hệ thống', 'active');

INSERT INTO `user_roles` (`user_id`, `role_id`, `organization_type`, `organization_id`) VALUES
(1, 2, 'university', NULL);

SET FOREIGN_KEY_CHECKS = 1;
