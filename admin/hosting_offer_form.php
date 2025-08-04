<?php
// This form is used for both creating and editing hosting offers.

// Default values for the form
$offer_id = null;
$offer = [
    'title' => '',
    'price' => '',
    'description' => '',
    'features' => ''
];
$page_title = "Add New Hosting Offer";
$form_action = "hosting_offer_process.php";

// Check if an ID is provided for editing
if (isset($_GET['id'])) {
    $offer_id = $_GET['id'];
    $page_title = "Edit Hosting Offer";

    // Fetch the existing offer data
    try {
        $stmt = $pdo->prepare("SELECT * FROM hosting_offers WHERE id = ?");
        $stmt->execute([$offer_id]);
        $offer = $stmt->fetch();
        if (!$offer) {
            // Handle case where offer is not found
            echo "<div class='alert alert-danger'>Offer not found.</div>";
            exit;
        }
    } catch (PDOException $e) {
        die("<div class='alert alert-danger'>Error fetching offer details.</div>");
    }
}

include 'templates/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3><?php echo $page_title; ?></h3>
        <a href="hosting_offers.php" class="btn btn-secondary">Back to List</a>
    </div>
    <div class="card-body">
        <form action="<?php echo $form_action; ?>" method="POST" class="form-horizontal">
            <!-- Hidden input for the offer ID (for editing) -->
            <?php if ($offer_id): ?>
                <input type="hidden" name="id" value="<?php echo $offer_id; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="title">Offer Title</label>
                <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($offer['title']); ?>" required>
            </div>

            <div class="form-group">
                <label for="price">Price (e.g., 9.99)</label>
                <input type="number" id="price" name="price" class="form-control" step="0.01" value="<?php echo htmlspecialchars($offer['price']); ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Short Description</label>
                <textarea id="description" name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($offer['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="features">Features (one per line)</label>
                <textarea id="features" name="features" class="form-control" rows="6" required><?php echo htmlspecialchars($offer['features']); ?></textarea>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary"><?php echo $offer_id ? 'Update Offer' : 'Create Offer'; ?></button>
            </div>
        </form>
    </div>
</div>

<style>
.form-horizontal .form-group {
    margin-bottom: 20px;
}
.form-horizontal label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}
.form-horizontal .form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid var(--border-color);
    border-radius: 5px;
    box-sizing: border-box;
}
textarea.form-control {
    resize: vertical;
}
</style>

<?php include 'templates/footer.php'; ?>
