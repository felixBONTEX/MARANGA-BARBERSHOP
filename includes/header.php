<?php
require_once __DIR__ . '/../functions.php';
$pageTitle = $pageTitle ?? 'MARANGA BARBERSHOP';
$loggedIn = isLoggedIn();
$userName = $_SESSION['first_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">MARANGA BARBERSHOP</a>
        <button class="nav-toggle" aria-label="Toggle navigation">Menu</button>
        <nav class="site-nav">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="hairstyles.php">Hairstyles</a>
            <a href="services.php">Services</a>
            <a href="booking.php">Booking</a>
            <a href="contact.php">Contact</a>
            <?php if ($loggedIn): ?>
                <a href="dashboard.php">Dashboard</a>
                <?php if (isAdmin()): ?><a href="admin.php">Admin</a><?php endif; ?>
                <a href="logout.php" class="button-link">Logout</a>
            <?php else: ?>
                <a href="login.php" class="button-link">Login</a>
                <a href="register.php" class="button-link btn-secondary">Sign Up</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
