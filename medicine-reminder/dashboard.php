<?php
require_once 'includes/db.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$now_str = date('Y-m-d H:i:s');
$todaydate = date('Y-m-d');

// Fetch counts for dashboard stats
$stmt = $pdo->prepare("SELECT COUNT(*) FROM medicines WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_meds = $stmt->fetchColumn();

// Fetch "Doses Taken Today" properly
// Since logs use potentially various dates, we grab logs where log_time starts with today's date
$stmt_taken = $pdo->prepare("SELECT COUNT(*) FROM logs WHERE user_id = ? AND status = 'Taken' AND log_time LIKE ?");
$stmt_taken->execute([$user_id, $todaydate . '%']);
$doses_taken_today = $stmt_taken->fetchColumn();

// Fetch today's schedule
$stmt = $pdo->prepare("
    SELECT m.name as med_name, m.dosage, s.time, s.id as schedule_id 
    FROM schedules s
    JOIN medicines m ON s.medicine_id = m.id
    WHERE s.user_id = ?
    ORDER BY s.time ASC
    LIMIT 10
");
$stmt->execute([$user_id]);
$upcoming_doses = $stmt->fetchAll();
$doses_scheduled_today = count($upcoming_doses);

// Log dose action
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'], $_POST['schedule_id'], $_POST['med_name'])) {
    $action = $_POST['action']; // 'Taken' or 'Missed'
    $sched_id = $_POST['schedule_id'];
    $m_name = $_POST['med_name'];
    
    // Explicitly inserting PHP local time string instead of relying on default UTC timestamps
    $insert = $pdo->prepare("INSERT INTO logs (schedule_id, user_id, medicine_name, status, log_time) VALUES (?, ?, ?, ?, ?)");
    $insert->execute([$sched_id, $user_id, $m_name, $action, $now_str]);
    
    header("Location: dashboard.php");
    exit;
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="animate-fade-in">
    <h2 style="margin-bottom: 2rem;">Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h2>

    <div class="metrics-grid">
        <div class="glass-card metric-card">
            <i class="fa-solid fa-pills" style="color: var(--primary);"></i>
            <div class="metric-value"><?= $total_meds ?></div>
            <div style="color: var(--text-muted); font-weight: 500;">Active Medicines</div>
        </div>
        <div class="glass-card metric-card">
            <i class="fa-solid fa-calendar-day" style="color: var(--accent);"></i>
            <div class="metric-value"><?= $doses_scheduled_today ?></div>
            <div style="color: var(--text-muted); font-weight: 500;">Doses Scheduled Today</div>
        </div>
        <div class="glass-card metric-card">
            <i class="fa-solid fa-check-circle" style="color: var(--secondary);"></i>
            <div class="metric-value"><?= $doses_taken_today ?></div>
            <div style="color: var(--text-muted); font-weight: 500;">Doses Taken Today</div>
        </div>
    </div>

    <div class="glass-card" style="margin-top: 2rem;">
        <h3 style="margin-bottom: 1.5rem; color: var(--primary); display: flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-clock"></i> Upcoming Doses
        </h3>
        
        <?php if(empty($upcoming_doses)): ?>
            <div style="text-align: center; padding: 4rem 2rem;">
                <i class="fa-solid fa-calendar-xmark" style="font-size: 3rem; margin-bottom: 1rem; color: var(--text-muted); opacity: 0.5;"></i>
                <h3 style="color: var(--text-muted);">No Doses Scheduled</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 0.5rem;">You don't have any schedules recorded yet.</p>
                <a href="medicine-management.php" class="btn btn-primary" style="margin-top: 1.5rem; display: inline-block;"><i class="fa-solid fa-plus"></i> Add Medicine</a>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><i class="fa-regular fa-clock"></i> Time</th>
                            <th>Medicine</th>
                            <th>Dosage</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($upcoming_doses as $dose): ?>
                        <tr>
                            <td><strong style="color: var(--primary);"><?= htmlspecialchars($dose['time']) ?></strong></td>
                            <td style="font-weight: 600;"><?= htmlspecialchars($dose['med_name']) ?></td>
                            <td><span class="badge badge-primary"><?= htmlspecialchars($dose['dosage']) ?></span></td>
                            <td>
                                <form method="POST" style="display:inline-flex; gap: 0.5rem; margin: 0;">
                                    <input type="hidden" name="schedule_id" value="<?= $dose['schedule_id'] ?>">
                                    <input type="hidden" name="med_name" value="<?= htmlspecialchars($dose['med_name']) ?>">
                                    <button type="submit" name="action" value="Taken" class="btn btn-secondary" style="padding: 0.4rem 0.85rem; font-size: 0.8rem;">
                                        <i class="fa-solid fa-check"></i> Take
                                    </button>
                                    <button type="submit" name="action" value="Missed" class="btn btn-outline" style="padding: 0.4rem 0.85rem; font-size: 0.8rem; border-color: #D1D5DB; color: var(--text-muted);">
                                        Skip
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Quick Links Section -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 2.5rem 2rem;">
            <i class="fa-solid fa-chart-line" style="font-size: 2.5rem; color: var(--secondary); margin-bottom: 1rem;"></i>
            <h3 style="margin-bottom: 0.5rem;">Review History</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">Check your recent adhenrence log and export CSV reports.</p>
            <a href="history.php" class="btn btn-outline" style="width: 100%;">View Full History</a>
        </div>
        
        <div class="glass-card" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 2.5rem 2rem;">
            <i class="fa-solid fa-bell" style="font-size: 2.5rem; color: var(--accent); margin-bottom: 1rem;"></i>
            <h3 style="margin-bottom: 0.5rem;">Active Alerts</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">See medicines that are overdue or coming up in the next 30 minutes.</p>
            <a href="alerts.php" class="btn btn-outline" style="width: 100%;">Check Alerts</a>
        </div>
    </div>
</div>

<script>
    // Auto-refresh the dashboard every 60 seconds to keep metrics updated
    setTimeout(function() {
        if (!document.activeElement.closest('form')) {
            window.location.reload();
        }
    }, 60000);
</script>

<?php require_once 'includes/footer.php'; ?>
