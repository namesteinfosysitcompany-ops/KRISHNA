<?php
// CEE Portal — Auto-create database tables (included once per request via admin/public pages)
if (!isset($pdo) || !$pdo) return;

try {
    // CEE Programs master list
    $pdo->exec("CREATE TABLE IF NOT EXISTS `cee_programs` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `code` VARCHAR(50) NOT NULL,
        `name` VARCHAR(200) NOT NULL,
        `full_name` VARCHAR(300) DEFAULT NULL,
        `display_order` INT DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Result sessions (one per program+year upload)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `cee_result_sessions` (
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
        INDEX `idx_program_status` (`program_id`, `status`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Individual student results
    $pdo->exec("CREATE TABLE IF NOT EXISTS `cee_results` (
        `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
        `session_id` INT NOT NULL,
        `program_id` INT NOT NULL,
        `roll_no` VARCHAR(30) NOT NULL,
        `score` DECIMAL(6,2) DEFAULT NULL,
        `rank` INT DEFAULT NULL,
        `result_status` VARCHAR(50) DEFAULT 'Qualified',
        INDEX `idx_roll_session` (`roll_no`, `session_id`),
        INDEX `idx_program_roll` (`program_id`, `roll_no`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Student Inquiries (Lead Capture when checking results)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `cee_inquiries` (
        `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
        `student_name` VARCHAR(150) NOT NULL,
        `phone_number` VARCHAR(50) NOT NULL,
        `program_id` INT NOT NULL,
        `program_name` VARCHAR(100) NOT NULL,
        `roll_no` VARCHAR(30) NOT NULL,
        `score` DECIMAL(6,2) DEFAULT NULL,
        `rank` INT DEFAULT NULL,
        `result_status` VARCHAR(50) DEFAULT NULL,
        `ip_address` VARCHAR(45) DEFAULT NULL,
        `user_agent` VARCHAR(255) DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_phone` (`phone_number`),
        INDEX `idx_roll` (`roll_no`),
        INDEX `idx_created` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Seed 14 programs if table is empty
    $count = (int)$pdo->query("SELECT COUNT(*) FROM `cee_programs`")->fetchColumn();
    if ($count === 0) {
        $programs = [
            ['MBBS',       'MBBS',                        'Bachelor of Medicine and Bachelor of Surgery', 1],
            ['BDS',        'BDS',                         'Bachelor of Dental Surgery', 2],
            ['BSC_NURSING','BSc Nursing',                 'Bachelor of Science in Nursing', 3],
            ['BASLP',      'BASLP',                       'Bachelor in Audiology & Speech-Language Pathology', 4],
            ['BPERF',      'B Perfusion Technology',      'Bachelor of Perfusion Technology', 5],
            ['BAMS',       'BAMS',                        'Bachelor of Ayurvedic Medicine and Surgery', 6],
            ['BNS',        'BNS',                         'Bachelor of Nursing Science', 7],
            ['BSC_MLT',    'BSc MLT',                     'Bachelor of Science in Medical Laboratory Technology', 8],
            ['BSC_MIT',    'BSc MIT',                     'Bachelor of Science in Medical Imaging Technology', 9],
            ['BPHARM',     'BPharm',                      'Bachelor of Pharmacy', 10],
            ['BOPTOM',     'BOptom',                      'Bachelor of Optometry', 11],
            ['BPT',        'BPT',                         'Bachelor of Physiotherapy', 12],
            ['BPH',        'BPH',                         'Bachelor of Public Health', 13],
            ['BSC_RT',     'BSc Radiotherapy Technology', 'Bachelor of Science in Radiotherapy Technology', 14],
        ];
        $stmt = $pdo->prepare("INSERT INTO `cee_programs` (`code`,`name`,`full_name`,`display_order`) VALUES (?,?,?,?)");
        foreach ($programs as $p) {
            $stmt->execute($p);
        }
    }
} catch (PDOException $e) {
    error_log("CEE DB Init error: " . $e->getMessage());
}
