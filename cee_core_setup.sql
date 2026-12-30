-- ============================================================
-- KRISHNA EDUCATION FOUNDATION — CEE RESULT PORTAL DATABASE
-- Run this in your live cPanel phpMyAdmin (Takes < 1 second)
-- ============================================================

-- 1. Create cee_programs table (14 Medical Faculties)
CREATE TABLE IF NOT EXISTS `cee_programs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(50) NOT NULL UNIQUE,
    `name` VARCHAR(200) NOT NULL,
    `full_name` VARCHAR(300) DEFAULT NULL,
    `display_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed the 14 official MECEE-BL bachelor programs (if not already seeded)
INSERT IGNORE INTO `cee_programs` (`id`, `code`, `name`, `full_name`, `display_order`) VALUES
(1, 'MBBS', 'MBBS', 'Bachelor of Medicine and Bachelor of Surgery', 1),
(2, 'BDS', 'BDS', 'Bachelor of Dental Surgery', 2),
(3, 'BSC_NURSING', 'BSc Nursing', 'Bachelor of Science in Nursing', 3),
(4, 'BASLP', 'BASLP', 'Bachelor in Audiology & Speech-Language Pathology', 4),
(5, 'BPERF', 'B Perfusion Technology', 'Bachelor of Perfusion Technology', 5),
(6, 'BAMS', 'BAMS', 'Bachelor of Ayurvedic Medicine and Surgery', 6),
(7, 'BNS', 'BNS', 'Bachelor of Nursing Science', 7),
(8, 'BSC_MLT', 'BSc MLT', 'Bachelor of Science in Medical Laboratory Technology', 8),
(9, 'BSC_MIT', 'BSc MIT', 'Bachelor of Science in Medical Imaging Technology', 9),
(10, 'BPHARM', 'BPharm', 'Bachelor of Pharmacy', 10),
(11, 'BOPTOM', 'BOptom', 'Bachelor of Optometry', 11),
(12, 'BPT', 'BPT', 'Bachelor of Physiotherapy', 12),
(13, 'BPH', 'BPH', 'Bachelor of Public Health', 13),
(14, 'BSC_RT', 'BSc Radiotherapy Technology', 'Bachelor of Science in Radiotherapy Technology', 14);

-- 2. Create cee_result_sessions table (Batch & Cut-off Management)
CREATE TABLE IF NOT EXISTS `cee_result_sessions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `program_id` INT NOT NULL,
    `exam_year` VARCHAR(80) NOT NULL,
    `cutoff_score` DECIMAL(6,2) DEFAULT NULL,
    `status` ENUM('published','coming_soon','draft') DEFAULT 'draft',
    `total_candidates` INT DEFAULT 0,
    `official_pdf_path` VARCHAR(500) DEFAULT NULL,
    `cache_file` VARCHAR(500) DEFAULT NULL,
    `created_by` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_prog_status` (`program_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed BDS published session (MECEE-BL 2027) so portal shows BDS as Live
INSERT INTO `cee_result_sessions` 
(`id`, `program_id`, `exam_year`, `cutoff_score`, `status`, `total_candidates`, `official_pdf_path`)
VALUES 
(1, 2, 'MECEE-BL 2027', 62.25, 'published', 6256, 'uploads/cee-results/cee_BDS_MECEE_2026_1795269983.pdf')
ON DUPLICATE KEY UPDATE 
`status` = 'published',
`cutoff_score` = 62.25,
`total_candidates` = 6256,
`exam_year` = 'MECEE-BL 2027';

-- 3. Create cee_inquiries table (Student Leads & Follow-up)
CREATE TABLE IF NOT EXISTS `cee_inquiries` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `student_name` VARCHAR(150) NOT NULL DEFAULT 'Candidate',
    `phone_number` VARCHAR(50) NOT NULL,
    `program_id` INT NOT NULL,
    `program_name` VARCHAR(100) NOT NULL,
    `roll_no` VARCHAR(30) NOT NULL,
    `score` DECIMAL(6,2) DEFAULT NULL,
    `rank` INT DEFAULT NULL,
    `result_status` VARCHAR(50) DEFAULT 'Qualified',
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_inq_phone` (`phone_number`),
    INDEX `idx_inq_roll` (`roll_no`),
    INDEX `idx_inq_prog` (`program_id`),
    INDEX `idx_inq_date` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Create cee_results table structure (For future admin uploads)
CREATE TABLE IF NOT EXISTS `cee_results` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `session_id` INT NOT NULL,
    `program_id` INT NOT NULL,
    `roll_no` VARCHAR(30) NOT NULL,
    `score` DECIMAL(6,2) DEFAULT NULL,
    `rank` INT DEFAULT NULL,
    `result_status` VARCHAR(50) DEFAULT 'Qualified',
    INDEX `idx_roll_session` (`roll_no`, `session_id`),
    INDEX `idx_program_roll` (`program_id`, `roll_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
