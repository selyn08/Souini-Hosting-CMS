<?php
// Form for editing homepage sections.

$section_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$section_id) {
    die("No section ID specified.");
}

// Fetch the existing section data
try {
    $stmt = $pdo->prepare("SELECT * FROM sections WHERE id = ?");
    $stmt->execute([$section_id]);
    $section = $stmt->fetch();
    if (!$section) {
        die("<div class='alert alert-danger'>Section not found.</div>");
    }
} catch (PDOException $e) {
    die("<div class='alert alert-danger'>Error fetching section details.</div>");
}

$page_title = "Edit Section: " . ucwords(str_replace('_', ' ', htmlspecialchars($section['name'])));
$form_action = "section_process.php";

include 'templates/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3><?php echo $page_title; ?></h3>
        <a href="sections.php" class="btn btn-secondary">Back to Sections List</a>
    </div>
    <div class="card-body">
        <form action="<?php echo $form_action; ?>" method="POST" class="form-horizontal" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $section_id; ?>">
            <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($section['background_image']); ?>">

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($section['title']); ?>">
            </div>

            <div class="form-group">
                <label for="text">Text / Content</label>
                <textarea id="text" name="text" class="form-control" rows="5"><?php echo htmlspecialchars($section['text']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="button_text">Button Text</label>
                <input type="text" id="button_text" name="button_text" class="form-control" value="<?php echo htmlspecialchars($section['button_text']); ?>">
            </div>

            <div class="form-group">
                <label for="button_link">Button Link</label>
                <input type="url" id="button_link" name="button_link" class="form-control" value="<?php echo htmlspecialchars($section['button_link']); ?>">
            </div>

            <div class="form-group">
                <label for="background_image">Background Image (optional)</label>
                <?php if (!empty($section['background_image'])): ?>
                    <p>Current Image:</p>
                    <img src="../<?php echo htmlspecialchars($section['background_image']); ?>" alt="Current Background" style="max-width: 300px; margin-bottom: 10px; background-color: #eee;">
                    <p>Upload a new image to replace the current one:</p>
                <?php endif; ?>
                <input type="file" id="background_image" name="background_image" class="form-control">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update Section</button>
            </div>
        </form>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
