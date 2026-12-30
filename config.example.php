<?php
/**
 * Sample Configuration Template for Krishna Education Foundation
 * Copy this file to config.php and fill in your environment-specific database credentials.
 * Never commit config.php with production passwords to version control.
 */

define('DEV_MODE', false);

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'sajilo_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATION', 'utf8mb4_unicode_ci');
