<?php
require_once 'includes/db.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle Delete Schedule
if (isset($_GET['delete'])) {
    $sched_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM schedules WHERE id = ? AND user_id = ?");
    $stmt->execute([$sched_id, $user_id]);
    $success = "Schedule removed successfully.";
}

// Handle Add Schedule
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'save') {
    $med_id = (int)($_POST['medicine_id'] ?? 0);
    $time = trim($_POST['time'] ?? '');
    $days = isset($_POST['days']) ? implode(',', $_POST['days']) : 'Daily';
    
    if ($med_id > 0 && !empty($time)) {
        $stmt = $pdo->prepare("INSERT INTO schedules (medicine_id, user_id, time, days) VALUES (?, ?, ?, ?)");
        $stmt->execute([$med_id, $user_id, $time, $days]);
        $success = "Schedule added successfully.";
    } else {
        $error = "Please select a medicine and time.";
    }
}

// Fetch Schedules
$stmt = $pdo->prepare("
    SELECT s.id, s.time, s.days, m.name as med_name, m.dosage, m.type 
    FROM schedules s
    JOIN medicines m ON s.medicine_id = m.id
    WHERE s.user_id = ?
    ORDER BY s.time ASC
");
$stmt->execute([$user_id]);
$schedules = $stmt->fetchAll();

// Fetch Medicines for Dropdown
$stmt_meds = $pdo->prepare("SELECT id, name FROM medicines WHERE user_id = ? ORDER BY name");
$stmt_meds->execute([$user_id]);
$medicines = $stmt_meds->fetchAll();

// Auto-select medicine if coming from medicine management
$preselect_med = isset($_GET['med_id']) ? (int)$_GET['med_id'] : 0;
?>
<?php require_once 'includes/header.php'; ?>

<div class="animate-fade-in" style="display: grid; grid-template-columns: 1fr 350px; gap: 2.5rem; align-items: start;">
    <!-- Left: Schedule List -->
    <div>
        <h2 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fa-regular fa-calendar-check" style="color: var(--primary);"></i> Daily Schedule</h2>
        
        <?php if($success): ?>
            <div style="background: rgba(16, 185, 129, 0.1); color: var(--secondary); padding: 1rem 1.5rem; border-left: 4px solid var(--secondary); border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.75rem;"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div style="background: rgba(239, 68, 68, 0.1); color: var(--accent); padding: 1rem 1.5rem; border-left: 4px solid var(--accent); border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.75rem;"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="glass-card" style="padding: 0;">
            <?php if(empty($schedules)): ?>
                <div style="text-align: center; padding: 4rem 2rem;">
                    <i class="fa-regular fa-clock" style="font-size: 3.5rem; margin-bottom: 1.5rem; color: var(--text-muted); opacity: 0.3;"></i>
                    <h3 style="color: var(--text-muted); margin-bottom: 0.5rem;">No Schedules Yet</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">You have not defined when you take your medicines. Use the form to add one.</p>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 0; padding: 1rem;">
                    <?php foreach($schedules as $sched): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.2rem; border-bottom: 1px solid #F3F4F6; transition: background-color 0.2s ease;">
                            <div style="display: flex; align-items: center; gap: 1.5rem;">
                                <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary); font-family: 'Outfit', sans-serif; display: flex; align-items: center; gap: 0.5rem;">
                                    <i class="fa-regular fa-clock" style="color: var(--text-muted); font-size: 1.2rem;"></i> <?= htmlspecialchars($sched['time']) ?>
                                </div>
                                <div style="border-left: 2px solid #E5E7EB; padding-left: 1.5rem;">
                                    <h4 style="margin: 0; font-size: 1.1rem; color: var(--text);"><?= htmlspecialchars($sched['med_name']) ?> <span class="badge badge-primary" style="font-size: 0.7rem; vertical-align: middle; margin-left: 0.5rem;"><?= htmlspecialchars($sched['dosage']) ?></span></h4>
                                    <span style="color: var(--text-muted); font-size: 0.85rem; display: inline-block; margin-top: 0.2rem;"><i class="fa-solid fa-rotate"></i> Repeating: <?= htmlspecialchars($sched['days']) ?></span>
                                </div>
                            </div>
                            <div>
                                <a href="?delete=<?= $sched['id'] ?>" onclick="return confirm('Remove schedule?');" class="btn btn-outline" style="padding: 0.5rem 0.8rem; border-color: #FCA5A5; color: #EF4444;" title="Delete Slot"><i class="fa-solid fa-trash-can"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Scheduling Tips Section -->
        <div class="glass-card" style="margin-top: 3rem; padding: 2.5rem 2rem;">
            <h3 style="color: var(--primary); margin-bottom: 1.5rem; text-align: center;"><i class="fa-solid fa-lightbulb"></i> Scheduling Tips</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; text-align: center;">
                <div>
                    <h4 style="margin-bottom: 0.5rem; color: var(--text);"><i class="fa-solid fa-check-to-slot" style="color: var(--secondary);"></i> Consistency</h4>
                    <p style="color: var(--text-muted); font-size: 0.85rem;">Try to take medications at the same time each day for better adherence.</p>
                </div>
                <div>
                    <h4 style="margin-bottom: 0.5rem; color: var(--text);"><i class="fa-solid fa-calendar-days" style="color: var(--primary);"></i> Customize Days</h4>
                    <p style="color: var(--text-muted); font-size: 0.85rem;">Select specific days if your medication schedule isn't daily.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Add Schedule Form -->
    <div>
        <div class="glass-card" style="position: sticky; top: 30px;">
            <h3 style="margin-bottom: 1.5rem; color: var(--primary); display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-plus-circle"></i> Add Time Slot</h3>
            
            <?php if(empty($medicines)): ?>
                <div style="text-align: center; padding: 1.5rem 0;">
                    <i class="fa-solid fa-box-open" style="font-size: 2rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                    <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem;">You need to add medicines to your inventory before scheduling them.</p>
                    <a href="medicine-management.php" class="btn btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Go to Medicines</a>
                </div>
            <?php else: ?>
                <form method="POST" action="schedule.php">
                    <input type="hidden" name="action" value="save">
                    
                    <div class="form-group">
                        <label class="form-label">Medicine</label>
                        <select name="medicine_id" class="form-control" required style="cursor: pointer;">
                            <option value="">-- Select Medicine --</option>
                            <?php foreach($medicines as $med): ?>
                                <option value="<?= $med['id'] ?>" <?= $preselect_med == $med['id'] ? 'selected' : '' ?>><?= htmlspecialchars($med['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Time of Day</label>
                        <input type="time" name="time" class="form-control" required style="cursor: pointer;">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Repeat Pattern</label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem; font-size: 0.95rem; background: #F9FAFB; padding: 1rem; border-radius: var(--border-radius); border: 1px solid #E5E7EB;">
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem;"><input type="checkbox" name="days[]" value="Mon"> Monday</label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem;"><input type="checkbox" name="days[]" value="Tue"> Tuesday</label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem;"><input type="checkbox" name="days[]" value="Wed"> Wednesday</label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem;"><input type="checkbox" name="days[]" value="Thu"> Thursday</label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem;"><input type="checkbox" name="days[]" value="Fri"> Friday</label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem;"><input type="checkbox" name="days[]" value="Sat"> Saturday</label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem;"><input type="checkbox" name="days[]" value="Sun"> Sunday</label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: var(--primary);"><input type="checkbox" name="days[]" value="Daily" checked> Daily</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem;"><i class="fa-regular fa-clock"></i> Save to Schedule</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
