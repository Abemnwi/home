<?php require_once 'includes/header.php'; ?>

<!-- Hero Section -->
<div class="glass-card" style="text-align: center; padding: 5rem 2rem; margin-top: 2rem;">
    <h1 style="font-size: 3.5rem; color: var(--primary); margin-bottom: 1rem;">
        Never Miss a <span style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Dose</span> Again.
    </h1>
    <p style="font-size: 1.25rem; color: var(--text-muted); max-width: 600px; margin: 0 auto 2.5rem;">
        A smart, premium Medicine Reminder System that keeps you on track. Log your history, schedule your days, and get alerted when it matters most.
    </p>
    
    <div style="display: flex; gap: 1rem; justify-content: center;">
        <?php if(!isLoggedIn()): ?>
            <a href="register.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">Get Started</a>
            <a href="login.php" class="btn btn-outline" style="font-size: 1.1rem; padding: 1rem 2rem;">Log In</a>
        <?php else: ?>
            <a href="dashboard.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">Go to Dashboard</a>
        <?php endif; ?>
    </div>
</div>

<!-- Features Section -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-top: 4rem;">
    <!-- Feature 1 -->
    <div class="glass-card metric-card">
        <i class="fa-solid fa-clock-rotate-left" style="color: var(--secondary);"></i>
        <h3>Track History</h3>
        <p style="color: var(--text-muted); margin-top: 0.5rem; font-size: 0.9rem;">Maintain a reliable log of taken and missed doses that you can export for your doctor.</p>
    </div>
    
    <!-- Feature 2 -->
    <div class="glass-card metric-card">
        <i class="fa-solid fa-bell" style="color: var(--warning);"></i>
        <h3>Smart Alerts</h3>
        <p style="color: var(--text-muted); margin-top: 0.5rem; font-size: 0.9rem;">Intelligent notifications with customizable snoozes and dismissal tracking.</p>
    </div>
    
    <!-- Feature 3 -->
    <div class="glass-card metric-card">
        <i class="fa-solid fa-shield-heart" style="color: var(--accent);"></i>
        <h3>Secure Profile</h3>
        <p style="color: var(--text-muted); margin-top: 0.5rem; font-size: 0.9rem;">Your data stays yours. Configure settings, sound preferences and more.</p>
    </div>
</div>

<!-- How It Works Section -->
<div class="glass-card" style="margin-top: 4rem; padding: 3rem 2rem;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 2rem;">How It Works</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
        <!-- Step 1 -->
        <div style="text-align: center;">
            <div style="font-size: 3rem; color: var(--accent); margin-bottom: 1rem;">1</div>
            <h4>Register & Set Up</h4>
            <p style="color: var(--text-muted);">Create your account and input your medication schedule.</p>
        </div>
        <!-- Step 2 -->
        <div style="text-align: center;">
            <div style="font-size: 3rem; color: var(--accent); margin-bottom: 1rem;">2</div>
            <h4>Receive Alerts</h4>
            <p style="color: var(--text-muted);">Get timely notifications for your doses.</p>
        </div>
        <!-- Step 3 -->
        <div style="text-align: center;">
            <div style="font-size: 3rem; color: var(--accent); margin-bottom: 1rem;">3</div>
            <h4>Track & Review</h4>
            <p style="color: var(--text-muted);">Monitor your adherence and export reports.</p>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<div style="margin-top: 4rem;">
    <h2 style="text-align: center; color: var(--primary); margin-bottom: 2rem;">What Our Users Say</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        <!-- Testimonial 1 -->
        <div class="glass-card" style="padding: 2rem;">
            <p style="font-style: italic; color: var(--text-muted);">"This app has been a lifesaver. I never forget my medications anymore!"</p>
            <p style="font-weight: bold; margin-top: 1rem;">- Aj Blanco</p>
        </div>
        <!-- Testimonial 2 -->
        <div class="glass-card" style="padding: 2rem;">
            <p style="font-style: italic; color: var(--text-muted);">"Easy to use and very reliable. Highly recommend."</p>
            <p style="font-weight: bold; margin-top: 1rem;">- Jane Smith</p>
        </div>
    </div>
</div>



<?php require_once 'includes/footer.php'; ?>
