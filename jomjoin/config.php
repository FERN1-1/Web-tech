<?php
/**
 * Global Configuration File - JomJoin
 * - Defines URLs and filesystem paths
 * - Establishes database connection
 * Shared file: every member includes this first.
 */

// --- URL and Path Settings ---
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
            || (($_SERVER['SERVER_PORT'] ?? 80) == 443)) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Folder name inside C:\xampp\htdocs\  (change if you rename the folder)
$projectFolder = '/jomjoin';

define('BASE_URL', $protocol . $host . $projectFolder);
define('ROOT_PATH', __DIR__);                       // filesystem path of project
define('ROOT_PATH_ADMIN', ROOT_PATH . '/admin/');

// --- Common Subpaths (URL-based) ---
define('BASE_PATH_ASSETS', BASE_URL . '/assets');
define('BASE_PATH_CSS', BASE_PATH_ASSETS . '/css/');
define('BASE_PATH_IMG', BASE_PATH_ASSETS . '/img/');
define('BASE_PATH_UPLOADS', BASE_URL . '/uploads/');
define('BASE_PATH_INCLUDE', BASE_URL . '/include/');
define('BASE_PATH_AUTH', BASE_URL . '/auth/');               // Module 1
define('BASE_PATH_ADMIN', BASE_URL . '/admin/');
define('BASE_PATH_ADMIN_USERS', BASE_URL . '/admin/users/'); // Module 2

// --- Debug Mode (set to false before final submission) ---
define('DEBUG_MODE', true);
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Forgot-password demo: XAMPP cannot send email, so the reset link is shown on screen.
define('DEMO_SHOW_RESET_LINK', true);

// --- Database Connection ---
$databaseHost     = 'localhost';
$databaseUsername = 'root';
$databasePassword = '';
$databaseName     = 'jomjoin';

mysqli_report(MYSQLI_REPORT_OFF);   // queries return false on error (same style as the labs)
$conn = new mysqli($databaseHost, $databaseUsername, $databasePassword, $databaseName);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error .
        " (Did you import schema.sql in phpMyAdmin?)");
}
$conn->set_charset("utf8mb4");
