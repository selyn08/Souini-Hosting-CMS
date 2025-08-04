<?php
$page_title = "Manage Announcements";
include 'templates/header.php';

// Fetch all announcements from the database
try {
    $stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC");
    $announcements = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: Could not fetch announcements.</div>";
    $announcements = [];
}
?>

<div class="card">
    <div class="card-header">
        <h3>All Announcements</h3>
        <a href="announcement_form.php" class="btn btn-primary">Add New Announcement</a>
    </div>
    <div class="card-body">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                if ($_GET['success'] == '1') echo "Announcement created successfully!";
                if ($_GET['success'] == '2') echo "Announcement updated successfully!";
                if ($_GET['success'] == '3') echo "Announcement deleted successfully!";
                ?>
            </div>
        <?php endif; ?>

        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($announcements)): ?>
                    <tr>
                        <td colspan="3">No announcements found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($announcements as $announcement): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($announcement['title']); ?></td>
                            <td><?php echo date("F j, Y, g:i a", strtotime($announcement['created_at'])); ?></td>
                            <td>
                                <a href="announcement_form.php?id=<?php echo $announcement['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <a href="delete_announcement.php?id=<?php echo $announcement['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this announcement?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
