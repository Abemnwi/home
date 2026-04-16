<?php
require_once 'includes/db.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$current_time = date('H:i:s');
$now_unix = time();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'], $_POST['schedule_id'])) {
    $action = $_POST['action']; // 'Taken', 'Missed', 'Snooze'
    $sched_id = (int)$_POST['schedule_id'];
    
    if ($action == 'Snooze') {
        $action = 'Snoozed';
    }
    
    // Get medicine name
    $stmt = $pdo->prepare("SELECT m.name FROM schedules s JOIN medicines m ON s.medicine_id = m.id WHERE s.id = ? AND s.user_id = ?");
    $stmt->execute([$sched_id, $user_id]);
    $med = $stmt->fetch();
    if ($med) {
        $insert = $pdo->prepare("INSERT INTO logs (schedule_id, user_id, medicine_name, status, log_time) VALUES (?, ?, ?, ?, ?)");
        // Store explicit UTC/Local string from PHP to override the potentially conflicting DB default
        $insert->execute([$sched_id, $user_id, $med['name'], $action, date('Y-m-d H:i:s')]);
        header("Location: alerts.php");
        exit;
    }
}

// Fetch all schedules
$sched_stmt = $pdo->prepare("
    SELECT s.id, s.time, m.name as med_name, m.dosage
    FROM schedules s
    JOIN medicines m ON s.medicine_id = m.id
    WHERE s.user_id = ? AND s.time > '00:00:00'
");
$sched_stmt->execute([$user_id]);
$schedules = $sched_stmt->fetchAll();

// Fetch recent logs to filter out handled schedules
// We grab logs from the last 24 hours to accommodate potential timezone shifts safely
$logs_stmt = $pdo->prepare("
    SELECT schedule_id, status, log_time 
    FROM logs 
    WHERE user_id = ? 
    ORDER BY id DESC
");
$logs_stmt->execute([$user_id]);
$all_logs = $logs_stmt->fetchAll();

$latest_logs = [];
$todays_date = date('Y-m-d');
foreach ($all_logs as $log) {
    $sid = $log['schedule_id'];
    if (!isset($latest_logs[$sid])) {
        // If the log was created within the last 20 hours, consider it "today's" session
        if (strtotime($log['log_time']) > ($now_unix - (20 * 3600))) {
            $latest_logs[$sid] = $log;
        } else {
            $latest_logs[$sid] = null;
        }
    }
}

$overdue_alerts = [];
$upcoming_alerts = [];
$upcoming_threshold_time = date('H:i:s', strtotime('+30 minutes'));

foreach ($schedules as $sched) {
    $sid = $sched['id'];
    $sched_time = $sched['time']; // e.g. "14:30:00"
    
    // Evaluate log restrictions
    if (isset($latest_logs[$sid]) && $latest_logs[$sid] !== null) {
        $log = $latest_logs[$sid];
        // Hide if already Taken or explicitly Missed today
        if (in_array($log['status'], ['Taken', 'Missed'])) {
            continue;
        }
        
        // Hide if Snoozed in the last 15 minutes
        if ($log['status'] === 'Snoozed') {
            $log_unix = strtotime($log['log_time']);
            if (($now_unix - $log_unix) < (15 * 60)) {
                // Snooze is still active, do not display alert
                continue;
            }
        }
    }
    
    // Categorize remaining active schedules
    if ($sched_time <= $current_time) {
        $overdue_alerts[] = $sched;
    } else if ($sched_time <= $upcoming_threshold_time) {
        $upcoming_alerts[] = $sched;
    }
}

$total_alerts = count($overdue_alerts) + count($upcoming_alerts);
?>
<?php require_once 'includes/header.php'; ?>

<div class="animate-fade-in" style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Active Alerts</h2>
        <span class="badge badge-warning" id="alert-badge"><i class="fa-solid fa-bell"></i> <?= $total_alerts ?> Pending</span>
    </div>

    <!-- Alert List Wrapper -->
    <div id="alerts-container" style="display: flex; flex-direction: column; gap: 1rem;">
        
        <?php if(empty($overdue_alerts) && empty($upcoming_alerts)): ?>
            <div class="glass-card" style="text-align: center; padding: 3rem 2rem;">
                <i class="fa-solid fa-check-circle" style="font-size: 3rem; margin-bottom: 1rem; color: var(--secondary);"></i>
                <h3 style="color: var(--text-muted);">You're all caught up!</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 0.5rem;">No active alerts at this time.</p>
            </div>
        <?php else: ?>
            
            <?php foreach($overdue_alerts as $alert): ?>
                <div class="glass-card alert-item" style="border-left: 4px solid var(--accent); padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.1);">
                    <div>
                        <h4 style="color: var(--accent); margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-circle-exclamation pulse"></i> Overdue Dose</h4>
                        <p style="font-weight: 600; margin-bottom: 0.25rem; font-size: 1.1rem;"><?= htmlspecialchars($alert['med_name']) ?> <span class="badge badge-primary"><?= htmlspecialchars($alert['dosage']) ?></span></p>
                        <p style="color: var(--text-muted); font-size: 0.85rem;"><i class="fa-regular fa-clock"></i> Scheduled for <?= htmlspecialchars($alert['time']) ?></p>
                    </div>
                    <div style="display: flex; gap: 0.5rem; flex-direction: column;">
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="schedule_id" value="<?= $alert['id'] ?>">
                            <button type="submit" name="action" value="Taken" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.85rem; width: 100%;"><i class="fa-solid fa-check"></i> Mark Taken</button>
                        </form>
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="schedule_id" value="<?= $alert['id'] ?>">
                            <button type="submit" name="action" value="Missed" class="btn btn-outline" style="padding: 0.6rem 1.2rem; font-size: 0.85rem; border-color: #D1D5DB; color: var(--text-muted); width: 100%;"><i class="fa-solid fa-xmark"></i> Ignore</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php foreach($upcoming_alerts as $alert): ?>
                <div class="glass-card alert-item" style="border-left: 4px solid var(--primary); padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="color: var(--primary); margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-clock"></i> Upcoming</h4>
                        <p style="font-weight: 600; margin-bottom: 0.25rem; font-size: 1.1rem;"><?= htmlspecialchars($alert['med_name']) ?> <span class="badge badge-primary"><?= htmlspecialchars($alert['dosage']) ?></span></p>
                        <p style="color: var(--text-muted); font-size: 0.85rem;"><i class="fa-regular fa-clock"></i> Scheduled for <?= htmlspecialchars($alert['time']) ?></p>
                    </div>
                    <div style="display: flex; gap: 0.5rem; flex-direction: column;">
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="schedule_id" value="<?= $alert['id'] ?>">
                            <button type="submit" name="action" value="Taken" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.85rem; width: 100%;"><i class="fa-solid fa-check"></i> Take Now</button>
                        </form>
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="schedule_id" value="<?= $alert['id'] ?>">
                            <button type="submit" name="action" value="Snooze" class="btn btn-secondary" style="padding: 0.6rem 1.2rem; font-size: 0.85rem; width: 100%;"><i class="fa-solid fa-z"></i> Snooze (15m)</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
    </div>

    <!-- Notification Rules -->
    <div class="glass-card" style="margin-top: 3rem;">
        <h3><i class="fa-solid fa-circle-info" style="color: var(--primary);"></i> How Alerts Work</h3>
        <p style="color: var(--text-muted); margin-top: 1rem; font-size: 0.95rem; line-height: 1.6;">
            If you do not log a scheduled medicine as "Taken" within 30 minutes of its scheduled time, it will appear here as Overdue.
            Snoozing an alert hides it for 15 minutes before reminding you again.
        </p>
    </div>

    <!-- Alert Management Tips Section -->
    <div class="glass-card" style="margin-top: 2rem; padding: 2.5rem 2rem;">
        <h3 style="color: var(--primary); margin-bottom: 1.5rem; text-align: center;"><i class="fa-regular fa-lightbulb"></i> Management Tips</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <div>
                <strong style="color: var(--text);"><i class="fa-solid fa-bolt" style="color: var(--accent);"></i> Act promptly</strong>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;">Mark doses as taken as soon as you take them to avoid overdue alerts piling up.</p>
            </div>
            <div>
                <strong style="color: var(--text);"><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary);"></i> Use snooze wisely</strong>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;">Snooze only if you need a short 15-minute delay, rather than skipping entirely.</p>
            </div>
        </div>
    </div>
</div>

<style>
/* Add a pulse animation for the overdue badge */
@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.7; }
    100% { transform: scale(1); opacity: 1; }
}
.pulse {
    animation: pulse 1.5s infinite;
}
</style>

<script>
    // Auto-refresh the page every 60 seconds so alerts stay up-to-date unattended
    setTimeout(function() {
        // Prevent refreshing if user is interacting with forms
        if (!document.activeElement.closest('form')) {
            window.location.reload();
        }
    }, 60000);
</script>

<?php require_once 'includes/footer.php'; ?>
