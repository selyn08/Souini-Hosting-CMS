<?php
$page_title = "Manage Hosting Offers";
include 'templates/header.php';

// Fetch all hosting offers from the database
try {
    $stmt = $pdo->query("SELECT * FROM hosting_offers ORDER BY price ASC");
    $offers = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error: Could not fetch hosting offers.</div>";
    // For debugging: echo $e->getMessage();
    $offers = []; // Ensure $offers is an array
}
?>

<div class="card">
    <div class="card-header">
        <h3>All Hosting Offers</h3>
        <a href="hosting_offer_form.php" class="btn btn-primary">Add New Offer</a>
    </div>
    <div class="card-body">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php
                if ($_GET['success'] == '1') echo "Offer created successfully!";
                if ($_GET['success'] == '2') echo "Offer updated successfully!";
                if ($_GET['success'] == '3') echo "Offer deleted successfully!";
                ?>
            </div>
        <?php endif; ?>

        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($offers)): ?>
                    <tr>
                        <td colspan="4">No hosting offers found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($offers as $offer): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($offer['title']); ?></td>
                            <td>$<?php echo htmlspecialchars($offer['price']); ?> / mo</td>
                            <td><?php echo htmlspecialchars(substr($offer['description'], 0, 100)); ?>...</td>
                            <td>
                                <a href="hosting_offer_form.php?id=<?php echo $offer['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <a href="delete_offer.php?id=<?php echo $offer['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this offer?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Some basic styling for the table and buttons -->
<style>
.card {
    background-color: #fff;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    margin-bottom: 20px;
}
.card-header {
    padding: 20px;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.card-header h3 {
    margin: 0;
}
.card-body {
    padding: 20px;
}
.table {
    width: 100%;
    border-collapse: collapse;
}
.table th, .table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid var(--border-color);
}
.table thead th {
    font-weight: 600;
}
.btn {
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 5px;
    color: #fff;
    font-weight: 500;
    display: inline-block;
}
.btn-primary { background-color: var(--primary-color); }
.btn-secondary { background-color: #6c757d; }
.btn-danger { background-color: #dc3545; }
.btn-sm { padding: 5px 10px; font-size: 14px; }
.alert { padding: 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px; }
.alert-success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; }
.alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; }
</style>

<?php include 'templates/footer.php'; ?>
