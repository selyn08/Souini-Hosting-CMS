<?php
// This header should be included at the top of all admin pages.
session_start();
require_once '../includes/db.php'; // The path is relative to the files in the 'admin' folder.

// If the user is not logged in, redirect to the login page.
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Souini Hosting Admin' : 'Admin Panel - Souini Hosting'; ?></title>
    <link rel="stylesheet" href="assets/css/admin_style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="dashboard.php" class="sidebar-logo">Souini Hosting</a>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><a href="dashboard.php">Dashboard</a></li>
                    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'hosting_offers.php' ? 'active' : ''; ?>"><a href="hosting_offers.php">Hosting Offers</a></li>
                    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'domain_offers.php' ? 'active' : ''; ?>"><a href="domain_offers.php">Domain Offers</a></li>
                    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'announcements.php' ? 'active' : ''; ?>"><a href="announcements.php">Announcements</a></li>
                    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'banners.php' ? 'active' : ''; ?>"><a href="banners.php">Banners</a></li>
                    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'sections.php' ? 'active' : ''; ?>"><a href="sections.php">Homepage Sections</a></li>
                    <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>"><a href="settings.php">Settings</a></li>
                </ul>
            </nav>
        </aside>
        <div class="main-panel">
            <header class="topbar">
                <div class="topbar-left">
                    <h2><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h2>
                </div>
                <div class="topbar-right">
                    <span class="username">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </header>
            <main class="content-area">
                <div class="content-inner">
