<?php
// Souini Hosting - Contact Page
$page_title = "Contact Us";

// The header now includes the database connection and fetches settings
include 'templates/header.php';
?>

<div class="page-header">
    <h1><?php echo $page_title; ?></h1>
    <p>We'd love to hear from you. Reach out with any questions or comments.</p>
</div>

<div class="contact-container">
    <div class="contact-info">
        <h3>Contact Information</h3>
        <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($site_settings['contact_email'] ?? ''); ?>"><?php echo htmlspecialchars($site_settings['contact_email'] ?? 'Not available'); ?></a></p>
        <p><strong>Phone:</strong> +1 (555) 123-4567</p>
        <p><strong>Address:</strong> 123 Hosting Lane, Webville, ST 54321</p>
    </div>
    <div class="contact-form">
        <h3>Send us a Message</h3>
        <form action="#" method="POST">
            <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6" required></textarea>
            </div>
            <button type="submit" class="btn-main">Send Message</button>
        </form>
    </div>
</div>

<style>
.contact-container {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 40px;
    max-width: 1000px;
    margin: 0 auto;
}
.contact-info p {
    line-height: 1.8;
}
.contact-form .form-group {
    margin-bottom: 20px;
}
.contact-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}
.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-sizing: border-box;
}
</style>

<?php
include 'templates/footer.php';
?>
