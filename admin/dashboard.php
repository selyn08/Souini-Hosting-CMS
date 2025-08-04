<?php
$page_title = "Dashboard";
// The header file now handles session checks and database connection
include 'templates/header.php';

// --- Data Fetching ---
// An array to hold our counts
$stats = [];

try {
    // Count Hosting Offers
    $stmt_hosting = $pdo->query("SELECT COUNT(*) FROM hosting_offers");
    $stats['hosting_offers'] = $stmt_hosting->fetchColumn();

    // Count Domain Offers
    $stmt_domains = $pdo->query("SELECT COUNT(*) FROM domain_offers");
    $stats['domain_offers'] = $stmt_domains->fetchColumn();

    // Count Announcements
    $stmt_announcements = $pdo->query("SELECT COUNT(*) FROM announcements");
    $stats['announcements'] = $stmt_announcements->fetchColumn();

    // Count Banners
    $stmt_banners = $pdo->query("SELECT COUNT(*) FROM banners");
    $stats['banners'] = $stmt_banners->fetchColumn();

} catch (PDOException $e) {
    // If the tables don't exist yet, we can't get stats.
    // This is expected on first setup before running database.sql
    // We'll set them to 0 and maybe show a warning.
    $stats = [
        'hosting_offers' => 'N/A',
        'domain_offers' => 'N/A',
        'announcements' => 'N/A',
        'banners' => 'N/A'
    ];
    $db_error = "Could not retrieve statistics. Please ensure the database is set up correctly by importing <code>database.sql</code>.";
}

?>

<?php if (isset($db_error)): ?>
    <div class="alert alert-warning"><?php echo $db_error; ?></div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Hosting Offers</h3>
        <p class="stat-number"><?php echo $stats['hosting_offers']; ?></p>
        <a href="#" class="stat-link">Manage Offers &rarr;</a>
    </div>
    <div class="stat-card">
        <h3>Domain TLDs</h3>
        <p class="stat-number"><?php echo $stats['domain_offers']; ?></p>
        <a href="#" class="stat-link">Manage TLDs &rarr;</a>
    </div>
    <div class="stat-card">
        <h3>Announcements</h3>
        <p class="stat-number"><?php echo $stats['announcements']; ?></p>
        <a href="#" class="stat-link">Manage News &rarr;</a>
    </div>
    <div class="stat-card">
        <h3>Homepage Banners</h3>
        <p class="stat-number"><?php echo $stats['banners']; ?></p>
        <a href="#" class="stat-link">Manage Banners &rarr;</a>
    </div>
</div>

<!-- Add some specific styles for the dashboard cards -->
<style>
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
}
.alert-warning {
    color: #856404;
    background-color: #fff3cd;
    border-color: #ffeeba;
}
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
}
.stat-card {
    background-color: #fff;
    padding: 25px;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.07);
}
.stat-card h3 {
    margin: 0 0 10px 0;
    font-size: 18px;
    color: var(--text-color);
}
.stat-card .stat-number {
    font-size: 42px;
    font-weight: 700;
    color: var(--primary-color);
    margin: 0 0 15px 0;
}
.stat-card .stat-link {
    text-decoration: none;
    color: var(--primary-color-dark);
    font-weight: 600;
}
</style>

<?php
include 'templates/footer.php';
?>
