<?php $pageTitle = 'Services & Pricing | MARANGA BARBERSHOP'; include 'includes/header.php';
$services = $conn->query("SELECT * FROM services ORDER BY category, price");
?>

<section class="page-hero services-hero">
    <div class="container">
        
        <h1>Grooming packages built for every client</h1>
        <p>From full barbering to premium braiding and kids haircuts, find pricing that fits your style.</p>
    </div>
</section>

<section class="container service-grid">
    <?php while ($service = $services->fetch_assoc()): ?>
        <article class="service-card">
            <h3><?php echo htmlspecialchars($service['name']); ?></h3>
            <p><?php echo htmlspecialchars($service['description']); ?></p>
            <span class="price">KSH <?php echo number_format($service['price']); ?></span>
            <small><?php echo htmlspecialchars($service['category']); ?></small>
        </article>
    <?php endwhile; ?>
</section>

<section class="payment-methods container">
    <div class="section-header"><span>Payments</span><h2>Flexible payment options</h2></div>
    <div class="payment-grid">
        <div class="payment-card"><strong>M-Pesa</strong><p>Fast mobile payment through Safaricom.</p></div>
        <div class="payment-card"><strong>Airtel Money</strong><p>Pay conveniently with Airtel balance.</p></div>
        <div class="payment-card"><strong>Cash</strong><p>Walk-in cash payment is accepted.</p></div>
        <div class="payment-card"><strong>Cards</strong><p>Debit and credit payments are supported.</p></div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
