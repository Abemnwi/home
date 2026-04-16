<?php
require_once 'includes/db.php';
if (isLoggedIn()) { header("Location: dashboard.php"); exit; }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email is already registered.';
        } else {
            // Insert user
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $hash])) {
                $success = 'Account created successfully! You can now log in.';
            } else {
                $error = 'Failed to create account.';
            }
        }
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="auth-wrapper animate-fade-in">
    <div class="glass-card auth-card">
        <h2 style="text-align: center; color: var(--primary); margin-bottom: 2rem;">Create Account</h2>
        
        <?php if($error): ?>
            <div style="background: var(--accent); color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
                <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <?php if($success): ?>
            <div style="background: var(--secondary); color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
                <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="AJ Blanco" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign Up</button>
        </form>
        
        <p style="text-align: center; margin-top: 2rem; font-size: 0.9rem; color: var(--text-muted);">
            Already have an account? <a href="login.php">Log In</a>
        </p>
    </div>

    <!-- Benefits of Registering Section -->
    <div class="glass-card" style="margin-top: 3rem; padding: 2rem; text-align: center;">
        <h3 style="color: var(--primary); margin-bottom: 1rem;">Benefits of Joining</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1.5rem;">
            <div>
                <i class="fa-solid fa-clock-rotate-left" style="color: var(--secondary); font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Keep detailed logs of your medication history.</p>
            </div>
            <div>
                <i class="fa-solid fa-calendar-check" style="color: var(--accent); font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Schedule doses and receive timely reminders.</p>
            </div>
            <div>
                <i class="fa-solid fa-user-shield" style="color: var(--warning); font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Secure profile with customizable settings.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
