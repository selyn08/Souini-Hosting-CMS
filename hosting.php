<?php
// Souini Hosting - Hosting Offers Page
$page_title = "Our Hosting Plans";
require_once 'includes/db.php';

// Fetch all hosting offers from the database
$hosting_plans = [];
try {
    $stmt = $pdo->query("SELECT * FROM hosting_offers ORDER BY price ASC");
    $hosting_plans = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Could not retrieve hosting plans at this time.";
}

include 'templates/header.php';
?>

<div class="page-header">
    <h1><?php echo $page_title; ?></h1>
    <p>Affordable, powerful, and reliable hosting solutions for every need.</p>
</div>

<?php if (isset($error_message)): ?>
    <p><?php echo $error_message; ?></p>
<?php elseif (empty($hosting_plans)): ?>
    <p>No hosting plans are available at the moment. Please check back later.</p>
<?php else: ?>
    <div class="pricing-grid">
        <?php foreach ($hosting_plans as $plan): ?>
            <div class="pricing-card fade-in-element">
                <div class="pricing-header">
                    <h3><?php echo htmlspecialchars($plan['title']); ?></h3>
                    <p class="description"><?php echo htmlspecialchars($plan['description']); ?></p>
                </div>
                <div class="pricing-price">
                    <span class="currency">$</span>
                    <span class="amount"><?php echo htmlspecialchars(floor($plan['price'])); ?></span>
                    <span class="cents">.<?php echo htmlspecialchars(substr(strrchr($plan['price'], "."), 1)); ?></span>
                    <span class="period">/mo</span>
                </div>
                <div class="pricing-features">
                    <ul>
                        <?php
                        // Split the features string by newline and display as a list
                        $features = explode("\n", trim($plan['features']));
                        foreach ($features as $feature) {
                            if (!empty($feature)) {
                                echo '<li>' . htmlspecialchars(trim($feature)) . '</li>';
                            }
                        }
                        ?>
                    </ul>
                </div>
                <div class="pricing-footer">
                    <a href="#" class="btn-main">Order Now</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<style>
.page-header {
    text-align: center;
    padding-bottom: 40px;
}
.page-header h1 {
    font-size: 36px;
}
.pricing-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    align-items: stretch;
}
.pricing-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.pricing-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
.pricing-header {
    padding: 30px;
    border-bottom: 1px solid #ddd;
}
.pricing-header h3 {
    font-size: 24px;
    margin-bottom: 10px;
    color: var(--primary-color);
}
.pricing-price {
    padding: 30px;
    font-weight: 700;
}
.pricing-price .currency {
    font-size: 24px;
    vertical-align: top;
}
.pricing-price .amount {
    font-size: 60px;
    line-height: 1;
}
.pricing-price .cents {
    font-size: 24px;
}
.pricing-price .period {
    font-size: 16px;
    color: #666;
}
.pricing-features {
    padding: 30px;
    flex-grow: 1;
}
.pricing-features ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
.pricing-features li {
    margin-bottom: 15px;
}
.pricing-footer {
    padding: 30px;
    border-top: 1px solid #ddd;
}
</style>

<?php
include 'templates/footer.php';
?>
