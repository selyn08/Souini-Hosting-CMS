<?php
// Form for creating and editing banners.

// Default values
$banner_id = null;
$banner = [
    'title' => '',
    'subtitle' => '',
    'link' => '',
    'sort_order' => 0,
    'image_path' => ''
];
$page_title = "Add New Banner";
$form_action = "banner_process.php";

// Check if an ID is provided for editing
if (isset($_GET['id'])) {
    $banner_id = $_GET['id'];
    $page_title = "Edit Banner";

    // Fetch existing data
    try {
        $stmt = $pdo->prepare("SELECT * FROM banners WHERE id = ?");
        $stmt->execute([$banner_id]);
        $banner = $stmt->fetch();
        if (!$banner) {
            die("<div class='alert alert-danger'>Banner not found.</div>");
        }
    } catch (PDOException $e) {
        die("<div class='alert alert-danger'>Error fetching banner details.</div>");
    }
}

include 'templates/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3><?php echo $page_title; ?></h3>
        <a href="banners.php" class="btn btn-secondary">Back to List</a>
    </div>
    <div class="card-body">
        <form action="<?php echo $form_action; ?>" method="POST" class="form-horizontal" enctype="multipart/form-data">
            <?php if ($banner_id): ?>
                <input type="hidden" name="id" value="<?php echo $banner_id; ?>">
                <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($banner['image_path']); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="title">Banner Title (optional)</label>
                <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($banner['title']); ?>">
            </div>

            <div class="form-group">
                <label for="subtitle">Banner Subtitle (optional)</label>
                <input type="text" id="subtitle" name="subtitle" class="form-control" value="<?php echo htmlspecialchars($banner['subtitle']); ?>">
            </div>

            <div class="form-group">
                <label for="link">Link URL (optional)</label>
                <input type="url" id="link" name="link" class="form-control" value="<?php echo htmlspecialchars($banner['link']); ?>" placeholder="https://example.com">
            </div>

            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?php echo htmlspecialchars($banner['sort_order']); ?>">
            </div>

            <div class="form-group">
                <label for="banner_image">Banner Image</label>
                <?php if ($banner_id && !empty($banner['image_path'])): ?>
                    <p>Current Image:</p>
                    <img src="../<?php echo htmlspecialchars($banner['image_path']); ?>" alt="Current Banner" style="max-width: 300px; margin-bottom: 10px;">
                    <p>Upload a new image to replace the current one (optional):</p>
                <?php endif; ?>
                <input type="file" id="banner_image" name="banner_image" class="form-control" <?php echo !$banner_id ? 'required' : ''; ?>>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary"><?php echo $banner_id ? 'Update Banner' : 'Create Banner'; ?></button>
            </div>
        </form>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
