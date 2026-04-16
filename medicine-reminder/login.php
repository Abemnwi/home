<?php
require_once 'includes/db.php';
if (isLoggedIn()) { header("Location: dashboard.php"); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="auth-wrapper animate-fade-in">
    <div class="glass-card auth-card">
        <h2 style="text-align: center; color: var(--primary); margin-bottom: 2rem;">Welcome Back</h2>
        
        <?php if($error): ?>
            <div style="background: var(--accent); color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
                <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                <div style="text-align: right; margin-top: 0.5rem;">
                    <a href="forgot-password.php" style="font-size: 0.8rem;">Forgot Password?</a>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign In</button>
        </form>
        
        <p style="text-align: center; margin-top: 2rem; font-size: 0.9rem; color: var(--text-muted);">
            Don't have an account? <a href="register.php">Sign Up</a>
        </p>
    </div>

    <!-- Why Use Our App Section -->
    <div class="glass-card" style="margin-top: 3rem; padding: 2rem; text-align: center;">
        <h3 style="color: var(--primary); margin-bottom: 1rem;">Why Choose Our Medicine Reminder?</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1.5rem;">
            <div>
                <i class="fa-solid fa-bell" style="color: var(--warning); font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Smart notifications to never miss a dose.</p>
            </div>
            <div>
                <i class="fa-solid fa-shield-heart" style="color: var(--accent); font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Secure and private data management.</p>
            </div>
            <div>
                <i class="fa-solid fa-chart-line" style="color: var(--secondary); font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Track and review your medication history.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
