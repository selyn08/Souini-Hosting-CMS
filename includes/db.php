<?php
// Souini Hosting CMS - Database Connection

// --- IMPORTANT ---
// When using Docker, credentials are read from environment variables.
// When not using Docker, please update the fallback values here.

$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_name = getenv('DB_NAME') ?: 'souini_cms';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';

// Attempt to connect to the database
try {
    $dsn = "mysql:host=" . $db_host . ";dbname=" . $db_name . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // This message is intentionally generic for security reasons.
    // Detailed errors should be logged, not displayed.
    http_response_code(500);
    die("Error: Could not connect to the database. Please check your configuration in includes/db.php or your environment variables.");
}
?>
