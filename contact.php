<?php $pageTitle = 'Contact | MARANGA BARBERSHOP'; include 'includes/header.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $phone = trim($_POST['phone'] ?? '');
    $messageText = trim($_POST['message'] ?? '');
    if (!$name || !$email || !$phone || !$messageText) {
        $message = 'Please fill in all fields before sending your message.';
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param('ssss', $name, $email, $phone, $messageText);
        if ($stmt->execute()) {
            $message = 'Thank you. Your message has been sent and we will respond shortly.';
        } else {
            $message = 'Unable to submit your message at the moment. Please try again later.';
        }
        $stmt->close();
    }
}
?>

<section class="page-hero contact-hero">
    <div class="container">
        
        <h1>Get in touch with MARANGA BARBERSHOP</h1>
        <p>Questions, bookings or special requests? Reach out and we will reply quickly.</p>
    </div>
</section>

<section class="container contact-grid">
    <div class="contact-card">
        <h2>Contact details</h2>
        <p>Location: Limuru, Kiambu County, Kenya</p>
        <p>Phone: +254 700 123 456</p>
        <p>Email: info@marangabarbershop.co.ke</p>
        <h3>Working hours</h3>
        <ul>
            <li>Monday � Friday: 8:00 AM � 9:00 PM</li>
            <li>Saturday: 7:00 AM � 10:00 PM</li>
            <li>Sunday: 9:00 AM � 6:00 PM</li>
        </ul>
        <a class="btn btn-secondary" href="https://wa.me/254700123456" target="_blank" rel="noreferrer">WhatsApp Us</a>
    </div>
    <div class="contact-card form-card">
        <?php if ($message): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
        <form method="POST" class="contact-form">
            <div class="field-group"><label for="name">Name</label><input type="text" id="name" name="name" required></div>
            <div class="field-group"><label for="email">Email</label><input type="email" id="email" name="email" required></div>
            <div class="field-group"><label for="phone">Phone</label><input type="tel" id="phone" name="phone" required></div>
            <div class="field-group"><label for="message">Message</label><textarea id="message" name="message" rows="5" required></textarea></div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>
</section>

<section class="map-frame container">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d19961.555134812524!2d36.60095042331378!3d-1.180079561207526!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f97dff7db39ab%3A0x4076c6c0aee547af!2sLimuru%2C%20Kenya!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>

<?php include 'includes/footer.php'; ?>
