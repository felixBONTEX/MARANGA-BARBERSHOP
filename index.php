<?php
$db_host = 'localhost';
$db_username = 'root';
$db_password ='';
$db_name ='maranga_db';

$pageTitle = 'Home | MARANGA BARBERSHOP';
include 'includes/header.php';

$styles = $conn->query("SELECT * FROM hairstyles ORDER BY id LIMIT 6");
$testimonials = $conn->query("SELECT * FROM testimonials ORDER BY id DESC LIMIT 3");
$barbers = $conn->query("SELECT * FROM barbers WHERE available = 1 ORDER BY id LIMIT 4");
$appointments = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
$serviceCount = $conn->query("SELECT COUNT(*) AS total FROM services")->fetch_assoc()['total'];
$barberCount = $conn->query("SELECT COUNT(*) AS total FROM barbers")->fetch_assoc()['total'];

?>

<section class="hero" id="home">
    <div class="hero-slides">
        <div class="hero-slide" style="background-image: url('https://images.pexels.com/photos/7447132/pexels-photo-7447132.jpeg?cs=srgb&dl=pexels-gustavo-fring-7447132.jpg&fm=jpg');"></div>
        <div class="hero-slide" style="background-image: url('https://images.pexels.com/photos/33350878/pexels-photo-33350878.jpeg?cs=srgb&dl=pexels-kold-shots-61080370-33350878.jpg&fm=jpg');"></div>
        <div class="hero-slide" style="background-image: url('https://images.pexels.com/photos/33350878/pexels-photo-33350878.jpeg?cs=srgb&dl=pexels-kold-shots-61080370-33350878.jpg&fm=jpg');"></div>
        <div class="hero-slide" style="background-image: url('https://images.pexels.com/photos/8422334/pexels-photo-8422334.jpeg?cs=srgb&dl=pexels-pavel-danilyuk-8422334.jpg&fm=jpg');"></div>
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content container">
        <span class="eyebrow">Maranga Barbershop</span>
        <h1>Premium Urban Haircuts in Limuru, Kiambu County</h1>
        <p>Modern style. Trusted barbers. Secure bookings. Your fresh look starts here.</p>
        <div class="hero-actions">
            <a href="booking.php" class="btn btn-primary">Book Appointment</a>
            <a href="#services" class="btn btn-secondary">View Services</a>
        </div>
    </div>
</section>

<section class="featured-styles container" id="styles">
    <div class="section-header">
        <span>Featured Styles</span>
        <h2>Popular Cuts & Modern Looks</h2>
    </div>
    <div class="grid columns-3">
        <?php while ($style = $styles->fetch_assoc()): ?>
            <article class="style-card">
                <img src="<?php echo htmlspecialchars($style['image']); ?>" alt="<?php echo htmlspecialchars($style['name']); ?>">
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($style['name']); ?></h3>
                    <span class="tag"><?php echo htmlspecialchars($style['category']); ?></span>
                    <p><?php echo htmlspecialchars($style['description']); ?></p>
                    <div class="price-tag">KSH <?php echo number_format($style['price']); ?></div>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<section class="statistics container">
    <div class="stats-grid">
        <div class="stat-card"><h3 class="counter" data-target="<?php echo $serviceCount ?: 12; ?>">0</h3><p>Services</p></div>
        <div class="stat-card"><h3 class="counter" data-target="<?php echo $barberCount ?: 6; ?>">0</h3><p>Expert Barbers</p></div>
        <div class="stat-card"><h3 class="counter" data-target="<?php echo $appointments ?: 420; ?>">0</h3><p>Appointments</p></div>
        <div class="stat-card"><h3 class="counter" data-target="15">0</h3><p>Years of Excellence</p></div>
    </div>
</section>

<section class="promo-banner">
    <div class="container promo-inner">
        <div>
            <h2>Walk in or book online for instant style refresh.</h2>
            <p>Enjoy early bird discounts on weekday bookings and premium grooming packages for hair, beard and braids.</p>
        </div>
        <a href="booking.php" class="btn btn-primary">Reserve Now</a>
    </div>
</section>

<section class="barber-team container" id="team">
    <div class="section-header">
        <span>Our Barbers</span>
        <h2>Skilled Barbers at Your Service</h2>
    </div>
    <div class="grid columns-4">
        <?php while ($barber = $barbers->fetch_assoc()): ?>
            <article class="team-card">
                <img src="<?php echo htmlspecialchars($barber['photo']); ?>" alt="<?php echo htmlspecialchars($barber['name']); ?>">
                <div class="team-content">
                    <h3><?php echo htmlspecialchars($barber['name']); ?></h3>
                    <p><?php echo htmlspecialchars($barber['title']); ?></p>
                    <span><?php echo htmlspecialchars($barber['experience']); ?> years experience</span>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<section class="testimonials container" id="reviews">
    <div class="section-header">
        <span>Testimonials</span>
        <h2>What our clients say</h2>
    </div>
    <div class="grid columns-3">
        <?php while ($review = $testimonials->fetch_assoc()): ?>
            <article class="testimonial-card">
                <p>�<?php echo htmlspecialchars($review['message']); ?>�</p>
                <div class="reviewer">
                    <strong><?php echo htmlspecialchars($review['name']); ?></strong>
                    <span><?php echo htmlspecialchars($review['role']); ?></span>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
