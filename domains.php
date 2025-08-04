<?php
// Souini Hosting - Domain Offers Page
$page_title = "Register a Domain Name";
require_once 'includes/db.php';

// Fetch all domain offers from the database
$domain_plans = [];
try {
    $stmt = $pdo->query("SELECT * FROM domain_offers ORDER BY price ASC");
    $domain_plans = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Could not retrieve domain pricing at this time.";
}

include 'templates/header.php';
?>

<div class="page-header">
    <h1><?php echo $page_title; ?></h1>
    <p>Find the perfect domain name for your new website.</p>
</div>

<?php if (isset($error_message)): ?>
    <p><?php echo $error_message; ?></p>
<?php elseif (empty($domain_plans)): ?>
    <p>No domain extensions are available at the moment. Please check back later.</p>
<?php else: ?>
    <div class="domain-search-box">
        <input type="text" placeholder="Find your new domain name">
        <button class="btn-main">Search</button>
    </div>

    <table class="domain-pricing-table">
        <thead>
            <tr>
                <th>Domain Extension</th>
                <th>Price per Year</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($domain_plans as $plan): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($plan['tld']); ?></strong></td>
                    <td>$<?php echo htmlspecialchars($plan['price']); ?></td>
                    <td><a href="#" class="btn-main btn-sm">Register Now</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<style>
.page-header {
    text-align: center;
    padding-bottom: 40px;
}
.page-header h1 {
    font-size: 36px;
}
.domain-search-box {
    display: flex;
    max-width: 600px;
    margin: 0 auto 40px;
}
.domain-search-box input {
    flex-grow: 1;
    padding: 15px;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 5px 0 0 5px;
}
.domain-search-box button {
    border-radius: 0 5px 5px 0;
    border: none;
}
.domain-pricing-table {
    width: 100%;
    max-width: 800px;
    margin: 0 auto;
    border-collapse: collapse;
    text-align: center;
}
.domain-pricing-table th, .domain-pricing-table td {
    padding: 15px;
    border-bottom: 1px solid #ddd;
}
.domain-pricing-table th {
    font-weight: 600;
}
.btn-sm {
    padding: 8px 12px;
    font-size: 14px;
}
</style>

<?php
include 'templates/footer.php';
?>
