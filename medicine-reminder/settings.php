<?php
require_once 'includes/db.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $sound = isset($_POST['sound_pref']) ? 1 : 0;
    $vib = isset($_POST['vib_pref']) ? 1 : 0;
    
    if (!empty($name)) {
        $update = $pdo->prepare("UPDATE users SET name=?, sound_pref=?, vib_pref=? WHERE id=?");
        $update->execute([$name, $sound, $vib, $user_id]);
        
        // Update session name if changed
        $_SESSION['user_name'] = $name;
        $success = "Settings saved successfully.";
        
        // Refresh local array
        $user['name'] = $name;
        $user['sound_pref'] = $sound;
        $user['vib_pref'] = $vib;
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="animate-fade-in" style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 2rem;">
    <div>
        <h2 style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-sliders" style="color: var(--primary);"></i> System Settings</h2>
        <p style="color: var(--text-muted);">Manage your profile, alerts, and system preferences.</p>
    </div>
    
    <?php if($success): ?>
        <div style="background: rgba(16, 185, 129, 0.1); color: var(--secondary); padding: 1rem 1.5rem; border-left: 4px solid var(--secondary); border-radius: 8px; font-weight: 500; display: flex; align-items: center; gap: 0.75rem;"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="settings.php" style="display: flex; flex-direction: column; gap: 2rem;">
        <div class="glass-card">
            <h3 style="margin-bottom: 1.5rem; color: var(--primary); display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-user-circle"></i> Profile Management</h3>
            
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Email Address (Read Only)</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly style="background: #F3F4F6; cursor: not-allowed; opacity: 0.7;">
            </div>
        </div>

        <div class="glass-card">
            <h3 style="margin-bottom: 1.5rem; color: var(--primary); display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-mobile-screen-button"></i> App Preferences</h3>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem; border: 1px solid #E5E7EB; border-radius: var(--border-radius); background: #FAFBFB;">
                    <div>
                        <h4 style="margin: 0; color: var(--text);"><i class="fa-solid fa-volume-high" style="color: var(--secondary); margin-right: 0.5rem;"></i> Push Notifications & Sounds</h4>
                        <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0; margin-top: 0.25rem; margin-left: 1.5rem;">Play an alert sound when a reminder triggers.</p>
                    </div>
                    <label style="position: relative; display: inline-block; width: 50px; height: 28px;">
                        <input type="checkbox" name="sound_pref" style="opacity: 0; width: 0; height: 0;" <?= $user['sound_pref'] ? 'checked' : '' ?>>
                        <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: <?= $user['sound_pref'] ? 'var(--primary)' : '#D1D5DB' ?>; transition: .4s; border-radius: 34px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);">
                            <span style="position: absolute; content: ''; height: 20px; width: 20px; left: <?= $user['sound_pref'] ? '26px' : '4px' ?>; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; box-shadow: 0 2px 5px rgba(0,0,0,0.2);"></span>
                        </span>
                    </label>
                </div>
                
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem; border: 1px solid #E5E7EB; border-radius: var(--border-radius); background: #FAFBFB;">
                    <div>
                        <h4 style="margin: 0; color: var(--text);"><i class="fa-solid fa-mobile-button" style="color: var(--accent); margin-right: 0.5rem;"></i> Vibrations</h4>
                        <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0; margin-top: 0.25rem; margin-left: 1.5rem;">Enable phone vibrations for alerts (Mobile only).</p>
                    </div>
                    <label style="position: relative; display: inline-block; width: 50px; height: 28px;">
                        <input type="checkbox" name="vib_pref" style="opacity: 0; width: 0; height: 0;" <?= $user['vib_pref'] ? 'checked' : '' ?>>
                        <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: <?= $user['vib_pref'] ? 'var(--primary)' : '#D1D5DB' ?>; transition: .4s; border-radius: 34px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);">
                            <span style="position: absolute; content: ''; height: 20px; width: 20px; left: <?= $user['vib_pref'] ? '26px' : '4px' ?>; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; box-shadow: 0 2px 5px rgba(0,0,0,0.2);"></span>
                        </span>
                    </label>
                </div>
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem; width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Save Preferences</button>
        </div>
    </form>

    <!-- Settings Tips Section -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 1rem;">
        <!-- Documentation Card -->
        <div class="glass-card">
            <h3 style="margin-bottom: 1.5rem; color: var(--text-muted); font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-server"></i> System Logic</h3>
            <ul style="color: var(--text-muted); font-size: 0.9rem; margin-left: 1.25rem; line-height: 1.8;">
                <li><strong>Local Time:</strong> Dates are recorded accurately using your device timezone via PHP backend processing.</li>
                <li><strong>Storage:</strong> Database is automatically managed via a secure localized `database.sqlite` file.</li>
                <li><strong>Data Export:</strong> History export uses pure client-side JS for performance.</li>
            </ul>
        </div>

        <div class="glass-card">
            <h3 style="margin-bottom: 1.5rem; color: var(--text-muted); font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-lightbulb"></i> Pro Tips</h3>
            <ul style="color: var(--text-muted); font-size: 0.9rem; margin-left: 1.25rem; line-height: 1.8;">
                <li>Keep your name current for personalized dashboard greetings.</li>
                <li>Enable sounds to ensure you do not miss background notifications on your active browser tab.</li>
                <li>Review the <strong>Alerts</strong> tab to manage snoozed or missed actions dynamically.</li>
            </ul>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
