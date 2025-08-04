<?php
$page_title = "Manage Homepage Sections";
include 'templates/header.php';

// Fetch all sections from the database
try {
    $stmt = $pdo->query("SELECT * FROM sections ORDER BY id ASC");
    $sections = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: Could not fetch sections.</div>";
    $sections = [];
}
?>

<div class="card">
    <div class="card-header">
        <h3>Editable Homepage Sections</h3>
    </div>
    <div class="card-body">
        <p>These are the main content blocks on your homepage. You can edit their content by clicking the "Edit" button.</p>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                Section updated successfully!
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
                    <th>Section Name</th>
                    <th>Current Title</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sections)): ?>
                    <tr>
                        <td colspan="3">No sections found in the database. Please ensure the database is seeded correctly.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($sections as $section): ?>
                        <tr>
                            <td><strong><?php echo ucwords(str_replace('_', ' ', htmlspecialchars($section['name']))); ?></strong></td>
                            <td><?php echo htmlspecialchars($section['title']); ?></td>
                            <td>
                                <a href="section_form.php?id=<?php echo $section['id']; ?>" class="btn btn-secondary">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
