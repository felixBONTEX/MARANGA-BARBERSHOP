<?php
$pageTitle = 'Admin Dashboard | MARANGA BARBERSHOP';
include 'includes/header.php';
requireAdmin();
$userCount = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$bookingCount = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
$pendingBookings = $conn->query("SELECT COUNT(*) AS total FROM bookings WHERE status = 'Confirmed'")->fetch_assoc()['total'];
$serviceCount = $conn->query("SELECT COUNT(*) AS total FROM services")->fetch_assoc()['total'];
$latest = $conn->query("SELECT b.id, b.appointment_date, b.appointment_time, b.payment_status, u.first_name, u.last_name, br.name AS barber FROM bookings b JOIN users u ON u.id = b.user_id JOIN barbers br ON br.id = b.barber_id ORDER BY b.created_at DESC LIMIT 5");
?>

<section class="page-hero admin-hero">
    <div class="container">
        <span>Admin</span>
        <h1>Analytics for MARANGA BARBERSHOP</h1>
        <p>Monitor bookings, customer growth and service demand from one dashboard.</p>
    </div>
</section>

<section class="container admin-grid">
    <div class="admin-card"><h3><?php echo $userCount; ?></h3><p>Registered users</p></div>
    <div class="admin-card"><h3><?php echo $bookingCount; ?></h3><p>Total bookings</p></div>
    <div class="admin-card"><h3><?php echo $pendingBookings; ?></h3><p>Confirmed bookings</p></div>
    <div class="admin-card"><h3><?php echo $serviceCount; ?></h3><p>Services available</p></div>
</section>

<section class="container admin-table">
    <h2>Recent bookings</h2>
    <table>
        <thead><tr><th>ID</th><th>Client</th><th>Barber</th><th>Date</th><th>Time</th><th>Payment</th></tr></thead>
        <tbody>
            <?php while ($row = $latest->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['barber']); ?></td>
                    <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['appointment_time']); ?></td>
                    <td><?php echo htmlspecialchars($row['payment_status']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</section>

<?php include 'includes/footer.php'; ?>
