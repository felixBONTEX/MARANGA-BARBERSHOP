<?php
$pageTitle = 'Login | MARANGA BARBERSHOP';
include 'includes/header.php';
$message = flash() ?: '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $message = 'Enter both your email and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, first_name, password, role FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->bind_result($id, $first_name, $hash, $role);
        if ($stmt->fetch() && password_verify($password, $hash)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['first_name'] = $first_name;
            $_SESSION['role'] = $role;
            $_SESSION['flash'] = 'Welcome back, ' . htmlspecialchars($first_name) . '!';
            header('Location: dashboard.php');
            exit;
        } else {
            $message = 'Incorrect login details. Please try again.';
        }
        $stmt->close();
    }
}
?>

<section class="page-hero auth-hero">
    <div class="container">
        
        <h1>Access your dashboard</h1>
        <p>Secure login for managing appointments, bookings and profile details.</p>
    </div>
</section>

<section class="container auth-card">
    <?php if ($message): ?><div class="alert alert-warning"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <form method="POST" class="auth-form">
        <div class="field-group"><label for="email">Email</label><input type="email" id="email" name="email" required></div>
        <div class="field-group"><label for="password">Password</label><input type="password" id="password" name="password" required></div>
        <button type="submit" class="btn btn-primary">Login</button>
        <p class="auth-note">New user? <a href="register.php">Register here</a>.</p>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
