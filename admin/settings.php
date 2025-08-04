<?php
$page_title = "Site Settings";
include 'templates/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        $sql = "UPDATE settings SET setting_value = ? WHERE setting_name = ?";
        $stmt = $pdo->prepare($sql);

        // Loop through POST data and update each setting
        foreach ($_POST as $name => $value) {
            $stmt->execute([trim($value), $name]);
        }

        $pdo->commit();
        $success_message = "Settings updated successfully!";

    } catch (PDOException $e) {
        $pdo->rollBack();
        $error_message = "Error updating settings: " . $e->getMessage();
    }
}

// Fetch all settings from the database
try {
    $stmt = $pdo->query("SELECT * FROM settings");
    $settings_array = $stmt->fetchAll();
    // Convert to an associative array for easier access
    $settings = [];
    foreach ($settings_array as $setting) {
        $settings[$setting['setting_name']] = $setting['setting_value'];
    }
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: Could not fetch settings.</div>";
    $settings = [];
}
?>

<div class="card">
    <div class="card-header">
        <h3><?php echo $page_title; ?></h3>
    </div>
    <div class="card-body">
        <p>Manage global settings for your website here. These values are used for SEO and contact information.</p>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form action="settings.php" method="POST" class="form-horizontal">
            <div class="form-group">
                <label for="site_title">Site Title</label>
                <input type="text" id="site_title" name="site_title" class="form-control" value="<?php echo htmlspecialchars($settings['site_title'] ?? ''); ?>">
                <small>The main title of your website, used in the browser tab and search results.</small>
            </div>

            <div class="form-group">
                <label for="site_description">Site Meta Description</label>
                <textarea id="site_description" name="site_description" class="form-control" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                <small>A short summary of your website for search engines (around 160 characters).</small>
            </div>

            <div class="form-group">
                <label for="contact_email">Public Contact Email</label>
                <input type="email" id="contact_email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
                <small>The email address displayed on your contact page.</small>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
        </form>
    </div>
</div>

<style>
.form-horizontal small {
    display: block;
    margin-top: 5px;
    color: #666;
}
</style>

<?php include 'templates/footer.php'; ?>
