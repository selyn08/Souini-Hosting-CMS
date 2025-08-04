<?php
// Souini Hosting - Announcements Page
$page_title = "News & Announcements";
require_once 'includes/db.php';

// Fetch all announcements from the database
$announcements = [];
try {
    $stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC");
    $announcements = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Could not retrieve announcements at this time.";
}

include 'templates/header.php';
?>

<div class="page-header">
    <h1><?php echo $page_title; ?></h1>
    <p>The latest news and updates from the Souini Hosting team.</p>
</div>

<?php if (isset($error_message)): ?>
    <p><?php echo $error_message; ?></p>
<?php elseif (empty($announcements)): ?>
    <p>There are no announcements at this time. Please check back later.</p>
<?php else: ?>
    <div class="announcements-list">
        <?php foreach ($announcements as $announcement): ?>
            <article class="announcement-item">
                <h2><?php echo htmlspecialchars($announcement['title']); ?></h2>
                <p class="meta">
                    Posted on <?php echo date("F j, Y", strtotime($announcement['created_at'])); ?>
                </p>
                <div class="announcement-body">
                    <?php
                    // nl2br() converts newlines to <br> tags, making the display respect paragraphs
                    echo nl2br(htmlspecialchars($announcement['body']));
                    ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<style>
.page-header {
    text-align: center;
    padding-bottom: 40px;
}
.page-header h1 {
    font-size: 36px;
}
.announcements-list {
    max-width: 800px;
    margin: 0 auto;
}
.announcement-item {
    background-color: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 30px;
    margin-bottom: 30px;
}
.announcement-item h2 {
    margin-top: 0;
    margin-bottom: 10px;
    font-size: 24px;
}
.announcement-item .meta {
    font-size: 14px;
    color: #666;
    margin-bottom: 20px;
}
.announcement-item .announcement-body {
    line-height: 1.6;
}
</style>

<?php
include 'templates/footer.php';
?>
