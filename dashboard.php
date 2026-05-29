<?php
$pageTitle = 'Dashboard | MARANGA BARBERSHOP';
include 'includes/header.php';
requireLogin();
$userId = $_SESSION['user_id'];
$message = flash() ?: '';

if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {
    $booking_id = intval($_GET['cancel']);
    $cancelStmt = $conn->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND user_id = ?");
    $cancelStmt->bind_param('ii', $booking_id, $userId);
    if ($cancelStmt->execute()) {
        $_SESSION['flash'] = 'Your booking was cancelled successfully.';
        header('Location: dashboard.php');
        exit;
    }
}

$upcoming = $conn->prepare("SELECT b.id, b.appointment_date, b.appointment_time, b.status, b.payment_status, h.name AS hairstyle, s.name AS service, br.name AS barber FROM bookings b JOIN hairstyles h ON h.id = b.hairstyle_id JOIN services s ON s.id = b.service_id JOIN barbers br ON br.id = b.barber_id WHERE b.user_id = ? AND b.status != 'Cancelled' ORDER BY b.appointment_date ASC LIMIT 5");
$upcoming->bind_param('i', $userId);
$upcoming->execute();
$upcoming->bind_result($bid, $adate, $atime, $status, $payment, $hname, $sname, $bname);

$history = $conn->prepare("SELECT b.id, b.appointment_date, b.appointment_time, b.status, b.payment_status, h.name AS hairstyle, s.name AS service, br.name AS barber FROM bookings b JOIN hairstyles h ON h.id = b.hairstyle_id JOIN services s ON s.id = b.service_id JOIN barbers br ON br.id = b.barber_id WHERE b.user_id = ? ORDER BY b.created_at DESC LIMIT 6");
$history->bind_param('i', $userId);
$history->execute();
$history->bind_result($hid, $hdate, $htime, $hstatus, $hpayment, $hstyle, $hservice, $hbarber);

$profile = $conn->prepare("SELECT first_name, last_name, email, phone FROM users WHERE id = ?");
$profile->bind_param('i', $userId);
$profile->execute();
$profile->bind_result($firstName, $lastName, $email, $phone);
$profile->fetch();
$profile->close();
?>

<section class="page-hero dashboard-hero">
    <div class="container">
        <h1>Welcome back, <?php echo htmlspecialchars($firstName); ?>.</h1>
        <p>Manage appointments, review booking history, and access premium services in one place.</p>
    </div>
</section>

<section class="container dashboard-grid">
    <?php if ($message): ?><div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <div class="dashboard-panel">
        <h2>Your profile</h2>
        <ul class="profile-list">
            <li><strong>Name:</strong> <?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></li>
            <li><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></li>
            <li><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></li>
            <li><strong>Role:</strong> <?php echo htmlspecialchars($_SESSION['role']); ?></li>
        </ul>
        <a href="booking.php" class="btn btn-secondary">New Appointment</a>
    </div>

    <div class="dashboard-panel">
        <h2>Upcoming appointments</h2>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Date</th><th>Time</th><th>Barber</th><th>Style</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    <?php while ($upcoming->fetch()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($adate); ?></td>
                            <td><?php echo htmlspecialchars($atime); ?></td>
                            <td><?php echo htmlspecialchars($bname); ?></td>
                            <td><?php echo htmlspecialchars($hname); ?></td>
                            <td><?php echo htmlspecialchars($status); ?> / <?php echo htmlspecialchars($payment); ?></td>
                            <td><a class="text-link" href="dashboard.php?cancel=<?php echo $bid; ?>">Cancel</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="container dashboard-history">
    <h2>Booking history</h2>
    <div class="history-cards">
        <?php while ($history->fetch()): ?>
            <article class="history-card">
                <h3><?php echo htmlspecialchars($hstyle); ?></h3>
                <p><strong>Date:</strong> <?php echo htmlspecialchars($hdate); ?> <strong>Time:</strong> <?php echo htmlspecialchars($htime); ?></p>
                <p><strong>Service:</strong> <?php echo htmlspecialchars($hservice); ?> • <strong>Barber:</strong> <?php echo htmlspecialchars($hbarber); ?></p>
                <span class="tag"><?php echo htmlspecialchars($hstatus); ?></span>
                <span class="tag thin"><?php echo htmlspecialchars($hpayment); ?></span>
            </article>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
