<?php
// Souini Hosting CMS - Database Connection

// --- IMPORTANT ---
// Please update the following details with your actual database credentials.
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'souini_cms');

// Attempt to connect to the database
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // This message is intentionally generic for security reasons.
    // Detailed errors should be logged, not displayed.
    die("Error: Could not connect to the database. Please check your configuration.");
}
?>
