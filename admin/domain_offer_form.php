<?php
// This form is used for both creating and editing domain offers.

// Default values
$domain_id = null;
$domain = ['tld' => '', 'price' => ''];
$page_title = "Add New Domain Offer";
$form_action = "domain_offer_process.php";

// Check if an ID is provided for editing
if (isset($_GET['id'])) {
    $domain_id = $_GET['id'];
    $page_title = "Edit Domain Offer";

    // Fetch the existing domain data
    try {
        $stmt = $pdo->prepare("SELECT * FROM domain_offers WHERE id = ?");
        $stmt->execute([$domain_id]);
        $domain = $stmt->fetch();
        if (!$domain) {
            die("<div class='alert alert-danger'>Domain offer not found.</div>");
        }
    } catch (PDOException $e) {
        die("<div class='alert alert-danger'>Error fetching domain details.</div>");
    }
}

include 'templates/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3><?php echo $page_title; ?></h3>
        <a href="domain_offers.php" class="btn btn-secondary">Back to List</a>
    </div>
    <div class="card-body">
        <form action="<?php echo $form_action; ?>" method="POST" class="form-horizontal">
            <?php if ($domain_id): ?>
                <input type="hidden" name="id" value="<?php echo $domain_id; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="tld">Top-Level Domain (e.g., .com)</label>
                <input type="text" id="tld" name="tld" class="form-control" value="<?php echo htmlspecialchars($domain['tld']); ?>" placeholder="Include the dot, e.g., .com" required>
            </div>

            <div class="form-group">
                <label for="price">Price per Year (e.g., 12.99)</label>
                <input type="number" id="price" name="price" class="form-control" step="0.01" value="<?php echo htmlspecialchars($domain['price']); ?>" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary"><?php echo $domain_id ? 'Update Offer' : 'Create Offer'; ?></button>
            </div>
        </form>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
