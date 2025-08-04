<?php
// Souini Hosting - Home Page
$page_title = "Welcome to Souini Hosting";
require_once 'includes/db.php'; // Use require_once to connect to the database

// --- Fetch Homepage Data ---
$sections = [];
$banners = [];
$hosting_plans = [];

try {
    // Fetch all sections and map them by name for easy access
    $stmt_sections = $pdo->query("SELECT * FROM sections");
    $all_sections = $stmt_sections->fetchAll();
    foreach ($all_sections as $section) {
        $sections[$section['name']] = $section;
    }

    // Fetch banners
    $stmt_banners = $pdo->query("SELECT * FROM banners ORDER BY sort_order ASC");
    $banners = $stmt_banners->fetchAll();

    // Fetch a few hosting plans (e.g., the first 3)
    $stmt_hosting = $pdo->query("SELECT * FROM hosting_offers ORDER BY price ASC LIMIT 3");
    $hosting_plans = $stmt_hosting->fetchAll();

} catch (PDOException $e) {
    // In a real site, you'd log this error. For now, we can show a message.
    $error_message = "Could not load page content. Please try again later.";
}

include 'templates/header.php';
?>

<?php if (isset($error_message)): ?>
    <div class="container"><p><?php echo $error_message; ?></p></div>
<?php else: ?>

    <!-- Hero Section -->
    <?php if (isset($sections['hero'])): $hero = $sections['hero']; ?>
    <section class="hero-section" style="background-image: url('<?php echo htmlspecialchars($hero['background_image'] ?? ''); ?>');">
        <div class="container">
            <h1><?php echo htmlspecialchars($hero['title']); ?></h1>
            <p><?php echo htmlspecialchars($hero['text']); ?></p>
            <?php if (!empty($hero['button_text'])): ?>
                <a href="<?php echo htmlspecialchars($hero['button_link']); ?>" class="btn-main"><?php echo htmlspecialchars($hero['button_text']); ?></a>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Banner Slider -->
    <?php if (!empty($banners)): ?>
    <section class="banner-slider">
        <?php foreach ($banners as $index => $banner): ?>
        <div class="banner-item <?php echo $index === 0 ? 'active' : ''; ?>" style="background-image: url('<?php echo htmlspecialchars($banner['image_path']); ?>');">
            <div class="container">
                <div class="banner-caption">
                    <h2><?php echo htmlspecialchars($banner['title']); ?></h2>
                    <p><?php echo htmlspecialchars($banner['subtitle']); ?></p>
                    <?php if (!empty($banner['link'])): ?>
                        <a href="<?php echo htmlspecialchars($banner['link']); ?>" class="btn-secondary">Learn More</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>

    <!-- Featured Hosting Plans -->
    <section class="featured-plans fade-in-element">
        <div class="container">
            <h2>Our Hosting Plans</h2>
            <div class="plans-grid">
                <?php foreach ($hosting_plans as $plan): ?>
                <div class="plan-card">
                    <h3><?php echo htmlspecialchars($plan['title']); ?></h3>
                    <p class="price">$<?php echo htmlspecialchars($plan['price']); ?><span>/mo</span></p>
                    <p class="description"><?php echo htmlspecialchars($plan['description']); ?></p>
                    <a href="hosting.php" class="btn-main">View Details</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA Banner Section -->
    <?php if (isset($sections['cta_banner'])): $cta = $sections['cta_banner']; ?>
    <section class="cta-banner-section fade-in-element" style="background-image: url('<?php echo htmlspecialchars($cta['background_image'] ?? ''); ?>');">
        <div class="container">
            <h2><?php echo htmlspecialchars($cta['title']); ?></h2>
            <p><?php echo htmlspecialchars($cta['text']); ?></p>
            <?php if (!empty($cta['button_text'])): ?>
                <a href="<?php echo htmlspecialchars($cta['button_link']); ?>" class="btn-main"><?php echo htmlspecialchars($cta['button_text']); ?></a>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

<?php endif; // End of main content conditional ?>

<!-- Add some specific styles for the homepage sections -->
<style>
.hero-section { background-color: #f0f6ff; padding: 100px 0; text-align: center; background-size: cover; background-position: center; }
.hero-section h1 { font-size: 48px; color: var(--primary-color); margin: 0 0 20px; }
.hero-section p { font-size: 18px; max-width: 600px; margin: 0 auto 30px; }
.btn-main { background-color: var(--primary-color); color: #fff; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: 600; display: inline-block; transition: background-color 0.3s ease; }
.btn-main:hover { background-color: var(--primary-color-dark); }

.banner-slider .banner-item { padding: 80px 0; color: #fff; background-size: cover; background-position: center; }
.banner-caption h2 { font-size: 36px; margin: 0 0 10px; }
.banner-caption p { font-size: 16px; margin: 0 0 20px; }
.btn-secondary { background-color: transparent; border: 2px solid #fff; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: 600; }

.featured-plans { padding: 60px 0; text-align: center; }
.featured-plans h2 { font-size: 32px; margin-bottom: 40px; }
.plans-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
.plan-card { border: 1px solid #ddd; padding: 30px; border-radius: 8px; text-align: center; }
.plan-card h3 { font-size: 24px; margin-bottom: 15px; }
.plan-card .price { font-size: 36px; font-weight: 700; color: var(--primary-color); margin-bottom: 15px; }
.plan-card .price span { font-size: 16px; font-weight: 400; }
.plan-card .description { margin-bottom: 25px; }

.cta-banner-section { background-color: var(--primary-color); color: #fff; padding: 60px 0; text-align: center; background-size: cover; background-position: center; }
.cta-banner-section h2 { font-size: 32px; margin-bottom: 15px; }
.cta-banner-section p { margin-bottom: 25px; }
</style>

<?php
include 'templates/footer.php';
?>
