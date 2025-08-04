<?php
// Form for creating and editing announcements.

// Default values
$announcement_id = null;
$announcement = ['title' => '', 'body' => ''];
$page_title = "Add New Announcement";
$form_action = "announcement_process.php";

// Check if an ID is provided for editing
if (isset($_GET['id'])) {
    $announcement_id = $_GET['id'];
    $page_title = "Edit Announcement";

    // Fetch the existing announcement data
    try {
        $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
        $stmt->execute([$announcement_id]);
        $announcement = $stmt->fetch();
        if (!$announcement) {
            die("<div class='alert alert-danger'>Announcement not found.</div>");
        }
    } catch (PDOException $e) {
        die("<div class='alert alert-danger'>Error fetching announcement details.</div>");
    }
}

include 'templates/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3><?php echo $page_title; ?></h3>
        <a href="announcements.php" class="btn btn-secondary">Back to List</a>
    </div>
    <div class="card-body">
        <form action="<?php echo $form_action; ?>" method="POST" class="form-horizontal">
            <?php if ($announcement_id): ?>
                <input type="hidden" name="id" value="<?php echo $announcement_id; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($announcement['title']); ?>" required>
            </div>

            <div class="form-group">
                <label for="body">Body</label>
                <textarea id="body" name="body" class="form-control" rows="10" required><?php echo htmlspecialchars($announcement['body']); ?></textarea>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary"><?php echo $announcement_id ? 'Update Announcement' : 'Create Announcement'; ?></button>
            </div>
        </form>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
