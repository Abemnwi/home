<?php
require_once 'includes/db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // In a real app, you would generate a token and send an email
    // For this demonstration, we just simulate success.
    $email = trim($_POST['email'] ?? '');
    if (!empty($email)) {
        $msg = 'If an account exists for ' . htmlspecialchars($email) . ', a password reset link has been sent.';
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="auth-wrapper animate-fade-in">
    <div class="glass-card auth-card">
        <h2 style="text-align: center; color: var(--primary); margin-bottom: 2rem;">Recover Password</h2>
        
        <?php if($msg): ?>
            <div style="background: var(--secondary); color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem; text-align: center;">
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <p style="text-align: center; margin-bottom: 1.5rem; color: var(--text-muted); font-size: 0.9rem;">
            Enter your email address and we'll send you a link to reset your password.
        </p>

        <form method="POST" action="forgot-password.php">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Send Reset Link</button>
        </form>
        
        <p style="text-align: center; margin-top: 2rem; font-size: 0.9rem; color: var(--text-muted);">
            Remembered your password? <a href="login.php">Log In</a>
        </p>
    </div>

    <!-- Password Security Tips Section -->
    <div class="glass-card" style="margin-top: 3rem; padding: 2rem; text-align: center;">
        <h3 style="color: var(--primary); margin-bottom: 1rem;">Password Security Tips</h3>
        <ul style="color: var(--text-muted); line-height: 1.6; text-align: left; display: inline-block;">
            <li>Use a strong, unique password for your account.</li>
            <li>Enable two-factor authentication if available.</li>
            <li>Never share your password with others.</li>
            <li>Change your password regularly for better security.</li>
        </ul>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
