<?php
$page_title = "Manage Banners";
include 'templates/header.php';

// Fetch all banners from the database
try {
    $stmt = $pdo->query("SELECT * FROM banners ORDER BY sort_order ASC");
    $banners = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: Could not fetch banners.</div>";
    $banners = [];
}
?>

<div class="card">
    <div class="card-header">
        <h3>Homepage Banners</h3>
        <a href="banner_form.php" class="btn btn-primary">Add New Banner</a>
    </div>
    <div class="card-body">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                if ($_GET['success'] == '1') echo "Banner created successfully!";
                if ($_GET['success'] == '2') echo "Banner updated successfully!";
                if ($_GET['success'] == '3') echo "Banner deleted successfully!";
                ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Link</th>
                    <th>Sort Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($banners)): ?>
                    <tr>
                        <td colspan="5">No banners found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($banners as $banner): ?>
                        <tr>
                            <td>
                                <img src="../<?php echo htmlspecialchars($banner['image_path']); ?>" alt="<?php echo htmlspecialchars($banner['title']); ?>" style="width: 150px; height: auto;">
                            </td>
                            <td><?php echo htmlspecialchars($banner['title']); ?></td>
                            <td><?php echo htmlspecialchars($banner['link']); ?></td>
                            <td><?php echo htmlspecialchars($banner['sort_order']); ?></td>
                            <td>
                                <a href="banner_form.php?id=<?php echo $banner['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <a href="delete_banner.php?id=<?php echo $banner['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this banner?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
