<?php
$pageTitle = 'Book Appointment | MARANGA BARBERSHOP';
include 'includes/header.php';
requireLogin();
$barbers = $conn->query("SELECT * FROM barbers WHERE available = 1 ORDER BY name");
$styles = $conn->query("SELECT * FROM hairstyles ORDER BY name");
$services = $conn->query("SELECT * FROM services ORDER BY name");
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barber_id = intval($_POST['barber_id'] ?? 0);
    $hairstyle_id = intval($_POST['hairstyle_id'] ?? 0);
    $service_id = intval($_POST['service_id'] ?? 0);
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? 'Cash');

    if (!$barber_id || !$hairstyle_id || !$service_id || !$date || !$time) {
        $message = 'Please complete every field to book your appointment.';
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, barber_id, hairstyle_id, service_id, appointment_date, appointment_time, payment_method, payment_status, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', 'Confirmed', NOW())");
        $stmt->bind_param('iiiisss', $_SESSION['user_id'], $barber_id, $hairstyle_id, $service_id, $date, $time, $payment_method);
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Booking confirmed. Check your dashboard for details and next steps.';
            header('Location: dashboard.php');
            exit;
        } else {
            $message = 'Unable to save the appointment. Please try again later.';
        }
        $stmt->close();
    }
}
?>

<section class="page-hero booking-hero">
    <div class="container">
        <span>Book Now</span>
        <h1>Secure your appointment in seconds</h1>
        <p>Choose your preferred barber, service, and time slot for a seamless grooming experience.</p>
    </div>
</section>

<section class="container booking-grid">
    <div class="booking-form-card">
        <?php if ($message): ?><div class="alert alert-warning"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
        <form method="POST" class="booking-form">
            <div class="field-group"><label for="barber_id">Choose Barber</label><select id="barber_id" name="barber_id" required><option value="">Select barber</option><?php while ($barber = $barbers->fetch_assoc()): ?><option value="<?php echo $barber['id']; ?>"><?php echo htmlspecialchars($barber['name']); ?> — <?php echo htmlspecialchars($barber['title']); ?></option><?php endwhile; ?></select></div>
            <div class="field-group"><label for="hairstyle_id">Hairstyle</label><select id="hairstyle_id" name="hairstyle_id" required><option value="">Select hairstyle</option><?php while ($style = $styles->fetch_assoc()): ?><option value="<?php echo $style['id']; ?>"><?php echo htmlspecialchars($style['name']); ?> (<?php echo htmlspecialchars($style['category']); ?>)</option><?php endwhile; ?></select></div>
            <div class="field-group"><label for="service_id">Service Package</label><select id="service_id" name="service_id" required><option value="">Select service</option><?php while ($service = $services->fetch_assoc()): ?><option value="<?php echo $service['id']; ?>"><?php echo htmlspecialchars($service['name']); ?> — KSH <?php echo number_format($service['price']); ?></option><?php endwhile; ?></select></div>
            <div class="field-row">
                <div class="field-group"><label for="date">Date</label><input type="date" id="date" name="date" required></div>
                <div class="field-group"><label for="time">Time</label><input type="time" id="time" name="time" required></div>
            </div>
            <div class="field-group"><label for="payment_method">Payment Method</label><select id="payment_method" name="payment_method" required><option value="M-Pesa">M-Pesa</option><option value="Airtel Money">Airtel Money</option><option value="Cash">Cash</option><option value="Card">Debit/Credit Card</option></select></div>
            <button type="submit" class="btn btn-primary">Confirm Booking</button>
        </form>
    </div>
    <div class="booking-info-card">
        <h2>Working Hours</h2>
        <ul class="hours-list">
            <li><strong>Monday – Friday</strong><span>8:00 AM – 9:00 PM</span></li>
            <li><strong>Saturday</strong><span>7:00 AM – 10:00 PM</span></li>
            <li><strong>Sunday</strong><span>9:00 AM – 6:00 PM</span></li>
        </ul>
        <h2>Available payments</h2>
        <div class="payment-icons">
            <span>M-Pesa</span><span>Airtel Money</span><span>Cash</span><span>Card</span>
        </div>
        <div class="booking-tip">
            <h3>Tip</h3>
            <p>For a fast checkout, reserve your slot early and confirm with a secure mobile payment.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
