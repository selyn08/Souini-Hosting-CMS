<?php
$page_title = "Manage Domain Offers";
include 'templates/header.php';

// Fetch all domain offers from the database
try {
    $stmt = $pdo->query("SELECT * FROM domain_offers ORDER BY tld ASC");
    $domains = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: Could not fetch domain offers.</div>";
    $domains = [];
}
?>

<div class="card">
    <div class="card-header">
        <h3>All Domain Offers</h3>
        <a href="domain_offer_form.php" class="btn btn-primary">Add New TLD</a>
    </div>
    <div class="card-body">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                if ($_GET['success'] == '1') echo "Domain offer created successfully!";
                if ($_GET['success'] == '2') echo "Domain offer updated successfully!";
                if ($_GET['success'] == '3') echo "Domain offer deleted successfully!";
                ?>
            </div>
        <?php endif; ?>

        <table class="table">
            <thead>
                <tr>
                    <th>Top-Level Domain (TLD)</th>
                    <th>Price (per year)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($domains)): ?>
                    <tr>
                        <td colspan="3">No domain offers found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($domains as $domain): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($domain['tld']); ?></strong></td>
                            <td>$<?php echo htmlspecialchars($domain['price']); ?> / yr</td>
                            <td>
                                <a href="domain_offer_form.php?id=<?php echo $domain['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <a href="delete_domain.php?id=<?php echo $domain['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this TLD?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Re-using styles from the previous page, so no need for a new style block -->

<?php include 'templates/footer.php'; ?>
