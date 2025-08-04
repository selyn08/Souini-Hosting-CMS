<?php
// This file needs the DB connection to fetch settings.
// Using require_once ensures it's included only once.
require_once 'includes/db.php';

// Fetch settings from the database
try {
    $stmt = $pdo->query("SELECT * FROM settings");
    $settings_array = $stmt->fetchAll();
    $site_settings = [];
    foreach ($settings_array as $setting) {
        $site_settings[$setting['setting_name']] = $setting['setting_value'];
    }
} catch (PDOException $e) {
    // Default values in case the database connection fails
    $site_settings = [
        'site_title' => 'Souini Hosting',
        'site_description' => 'Reliable Web Hosting Services.'
    ];
}

// Construct the page title
$final_title = isset($site_settings['site_title']) ? $site_settings['site_title'] : 'Souini Hosting';
if (isset($page_title) && !empty($page_title)) {
    $final_title = htmlspecialchars($page_title) . ' - ' . htmlspecialchars($final_title);
} else {
    $final_title = htmlspecialchars($final_title);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $final_title; ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($site_settings['site_description'] ?? ''); ?>">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <a href="index.php" class="logo"><?php echo htmlspecialchars($site_settings['site_title'] ?? 'Souini Hosting'); ?></a>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="hosting.php">Hosting</a></li>
                    <li><a href="domains.php">Domains</a></li>
                    <li><a href="announcements.php">Announcements</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="main-content">
        <div class="container">
