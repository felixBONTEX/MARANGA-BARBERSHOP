<?php
$pageTitle = 'Register | MARANGA BARBERSHOP';
include 'includes/header.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm = trim($_POST['confirm'] ?? '');

    if (!$first_name || !$last_name || !$email || !$phone || !$password || !$confirm) {
        $message = 'All fields are required to create an account.';
    } elseif ($password !== $confirm) {
        $message = 'Passwords do not match.';
    } elseif (strlen($password) < 8) {
        $message = 'Password must be at least 8 characters long.';
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param('s', $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $message = 'An account with that email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password, role, created_at) VALUES (?, ?, ?, ?, ?, 'customer', NOW())");
            $insert->bind_param('sssss', $first_name, $last_name, $email, $phone, $hash);
            if ($insert->execute()) {
                $_SESSION['flash'] = 'Registration successful. Please log in to continue. We have simulated an email confirmation for your account.';
                header('Location: login.php');
                exit;
            } else {
                $message = 'Unable to create your account at this time. Please try again.';
            }
            $insert->close();
        }
        $check->close();
    }
}
?>

<section class="page-hero auth-hero">
    <div class="container">
    
        <h1>Join MARANGA BARBERSHOP today</h1>
        <p>Register quickly to manage bookings, follow your schedule, and get style updates.</p>
    </div>
</section>

<section class="container auth-card">
    <?php if ($message): ?><div class="alert alert-warning"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <form method="POST" class="auth-form">
        <div class="field-row">
            <div class="field-group"><label for="first_name">First Name</label><input type="text" id="first_name" name="first_name" required></div>
            <div class="field-group"><label for="last_name">Last Name</label><input type="text" id="last_name" name="last_name" required></div>
        </div>
        <div class="field-group"><label for="email">Email</label><input type="email" id="email" name="email" required></div>
        <div class="field-group"><label for="phone">Phone</label><input type="tel" id="phone" name="phone" required></div>
        <div class="field-row">
            <div class="field-group"><label for="password">Password</label><input type="password" id="password" name="password" required></div>
            <div class="field-group"><label for="confirm">Confirm Password</label><input type="password" id="confirm" name="confirm" required></div>
        </div>
        <button type="submit" class="btn btn-primary">Create Account</button>
        <p class="auth-note">Already registered? <a href="login.php">Login here</a>.</p>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
